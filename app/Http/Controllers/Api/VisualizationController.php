<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Visualization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\GeminiService;

class VisualizationController extends Controller
{
    public function store(Request $request, GeminiService $gemini)
    {
        $data = $request->validate([
            'product_id'  => ['required', 'exists:products,id'],
            'room_image'  => ['required', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        // 1) Save input image
        $inputPath = $request->file('room_image')->store('inputs', 'public');

        // 2) Create visualization row
        $viz = Visualization::create([
            'product_id'  => $product->id,
            'input_image' => $inputPath,
            'status'      => 'pending',
        ]);

        // 3) Fallback image (par produit, sinon default)
        $fallbackPath = $product->mock_result_image ?: 'mock_results/default.png';

        // Si fallback n'existe pas => dernier fallback = input (au moins une image)
        if (!Storage::disk('public')->exists($fallbackPath)) {
            $fallbackPath = $inputPath;
        }

        try {
            // 4) Build prompt with product characteristics
            $chars = $product->characteristics;

            if (is_string($chars)) {
                $decoded = json_decode($chars, true);
                $chars = is_array($decoded) ? $decoded : [];
            }
            if (!is_array($chars)) $chars = [];

            $charsText = "";
            foreach ($chars as $k => $v) {
                $charsText .= "- {$k}: {$v}\n";
            }

            $prompt = "You are an interior design visualization expert.
Use both input images:
- Image 1 is the room photo.
- Image 2 is the exact product to place in the room.
Task:
- Insert the product from image 2 into image 1 as a realistic furniture placement.
- Keep object proportions realistic and anchored on the floor.
- Match perspective, room lighting, and contact shadows.
- Preserve the original room structure, walls, windows, and floor.
- Return one photorealistic edited image only, no text overlay.
Product name: {$product->name}
Product characteristics:
{$charsText}";

            // 5) Absolute paths
            $roomAbs = Storage::disk('public')->path($inputPath);

            $productSourcePath = $product->cutout_image ?: $product->image;
            if (!$productSourcePath || !Storage::disk('public')->exists($productSourcePath)) {
                throw new \RuntimeException('Product image not available for generation.');
            }
            $productAbs = Storage::disk('public')->path($productSourcePath);

            // 6) Call Gemini (room + product). If Gemini image output is unavailable,
            // service falls back to a local composited simulation.
            $generation = $gemini->generateModifiedRoomImage($roomAbs, $productAbs, $prompt, [
                'characteristics' => $chars,
                'category' => (string) ($product->category->name ?? ''),
            ]);

            if (!$generation['success'] || empty($generation['binary'])) {
                $geminiError = $generation['error'] ?? 'Image generation failed.';
                $geminiRaw = $generation['raw_response'] ?? null;
                Log::error('Gemini image generation failed', [
                    'visualization_id' => $viz->id,
                    'model' => $generation['model'] ?? config('services.gemini.model'),
                    'error' => $geminiError,
                    'raw_response' => $geminiRaw,
                ]);

                $simulated = $gemini->buildLocalSimulation($roomAbs, $productAbs, $geminiError, [
                    'characteristics' => $chars,
                    'category' => (string) ($product->category->name ?? ''),
                ]);
                $outputPath = $fallbackPath;
                $resultLabel = 'Simulation par overlay (produit sur la pièce)';

                if (!empty($simulated['success']) && !empty($simulated['binary'])) {
                    $outputPath = 'outputs/simulated_' . $viz->id . '_' . time() . '.png';
                    Storage::disk('public')->put($outputPath, $simulated['binary']);
                    $resultLabel = 'Simulation par overlay (produit sur la pièce)';
                }

                $viz->update([
                    'output_image' => $outputPath,
                    'status'       => 'failed',
                    'error'        => $geminiError,
                ]);

                return response()->json([
                    'id' => $viz->id,
                    'visualization_id' => $viz->id,
                    'message' => 'Mode overlay : le détourage du produit est superposé sur votre photo (pas de génération IA).',
                    'status' => $viz->status,
                    'output_image_url' => asset('storage/' . $viz->output_image),
                    'provider' => $outputPath === $fallbackPath ? 'mock_fallback' : 'simulated',
                    'result_label' => $resultLabel,
                    'gemini_error' => $geminiError,
                    'warning' => $geminiError,
                ], 200);
            }

            // 7) Save output image
            $outputPath = 'outputs/output_' . $viz->id . '_' . time() . '.png';
            Storage::disk('public')->put($outputPath, $generation['binary']);

            // 8) Update DB
            $viz->update([
                'output_image' => $outputPath,
                'status'       => 'completed',
                'error'        => null,
            ]);

            return response()->json([
                'id' => $viz->id,
                'visualization_id' => $viz->id,
                'message' => 'Visualization completed',
                'status' => $viz->status,
                'output_image_url' => asset('storage/' . $viz->output_image),
                'provider' => $generation['provider'] ?? 'gemini',
                'result_label' => 'Résultat IA réel',
                'simulated' => (bool) ($generation['simulated'] ?? false),
                'warning' => $generation['simulated'] ? ($generation['error'] ?? null) : null,
            ]);

        } catch (\Throwable $e) {
            $msg = $e->getMessage();
            $short = GeminiService::humanizeGeminiApiError($msg);

            // On error, keep a visible fallback but mark status failed.
            $viz->update([
                'output_image' => $fallbackPath,
                'status'       => 'failed',
                'error'        => $short,
            ]);

            Log::error('Visualization pipeline exception', [
                'visualization_id' => $viz->id,
                'error' => $msg,
            ]);

            return response()->json([
                'id' => $viz->id,
                'visualization_id' => $viz->id,

                'message' => 'Mode overlay : le détourage du produit est superposé sur votre photo (pas de génération IA).',
                'status' => $viz->status,
                'output_image_url' => asset('storage/' . $viz->output_image),
                'provider' => 'mock_fallback',
                'result_label' => 'Simulation par overlay (image de secours catalogue)',
                'gemini_error' => $short,
                'warning' => $short,
            ], 200);
        }
    }

    public function testGemini(Request $request, GeminiService $gemini)
    {
        $data = $request->validate([
            'room_image' => ['required', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
            'product_image' => ['required', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
        ]);

        $roomPath = $data['room_image']->store('tests', 'public');
        $productPath = $data['product_image']->store('tests', 'public');

        $roomAbs = Storage::disk('public')->path($roomPath);
        $productAbs = Storage::disk('public')->path($productPath);

        $prompt = "Insert the product from image 2 into image 1 as realistic furniture placement. Return image output only.";
        $generation = $gemini->generateModifiedRoomImage($roomAbs, $productAbs, $prompt, []);

        if (!empty($generation['success']) && !empty($generation['binary'])) {
            $out = 'outputs/test_gemini_' . time() . '.png';
            Storage::disk('public')->put($out, $generation['binary']);

            return response()->json([
                'ok' => true,
                'status' => 'completed',
                'result_label' => 'Résultat IA réel',
                'provider' => 'gemini',
                'model' => $generation['model'] ?? config('services.gemini.model'),
                'output_image_url' => asset('storage/' . $out),
            ]);
        }

        return response()->json([
            'ok' => false,
            'status' => 'failed',
            'result_label' => 'Simulation par overlay (IA indisponible)',
            'provider' => 'none',
            'model' => $generation['model'] ?? config('services.gemini.model'),
            'gemini_error' => $generation['error'] ?? 'Unknown Gemini error',
        ], 422);
    }

    public function listGeminiModels(GeminiService $gemini)
    {
        $result = $gemini->listModels();

        if (!$result['ok']) {
            return response()->json([
                'ok' => false,
                'message' => $result['error'] ?? 'Unable to list Gemini models.',
                'url' => $result['url'] ?? null,
                'models' => [],
                'raw_response' => $result['raw_response'] ?? null,
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'url' => $result['url'],
            'configured_model' => config('services.gemini.model'),
            'models_count' => count($result['models']),
            'models' => $result['models'],
        ]);
    }

    public function show($id)
    {
        $visualization = Visualization::findOrFail($id);

        return response()->json([
            'id' => $visualization->id,
            'status' => $visualization->status,

            'input_image_url' => $visualization->input_image
                ? asset('storage/' . $visualization->input_image)
                : null,

            'output_image_url' => $visualization->output_image
                ? asset('storage/' . $visualization->output_image)
                : null,

            'error' => $visualization->error ?? null,
        ]);
    }
}