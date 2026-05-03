<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Visualization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\GeminiImageService;

class VisualiserController extends Controller
{
    public function form(Product $product)
    {
        return view('visualiser.form', compact('product'));
    }

    public function upload(Request $request, Product $product, GeminiImageService $gemini)
    {
        $request->validate([
            'room_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        // 1) Save input (photo salon)
        $inputPath = $request->file('room_image')->store('inputs', 'public');

        // 2) Créer une ligne Visualization (اختياري لكن Pro)
        $viz = Visualization::create([
            'product_id'  => $product->id,
            'input_image' => $inputPath,
            'status'      => 'pending',
        ]);

        // 3) Définir fallback
        $fallbackPath = $product->mock_result_image ?: 'mock_results/default.png';
        if (!Storage::disk('public')->exists($fallbackPath)) {
            $fallbackPath = $inputPath; // آخر حل
        }

        try {
            // 4) Sofa image
            $sofaPath = $product->cutout_image ?: $product->image;
            if (!$sofaPath || !Storage::disk('public')->exists($sofaPath)) {
                throw new \RuntimeException("Image produit introuvable (cutout_image/image).");
            }

            // 5) Build prompt
            $chars = $product->characteristics;

            // characteristics يمكن تكون string JSON أو array
            if (is_string($chars)) {
                $decoded = json_decode($chars, true);
                $chars = is_array($decoded) ? $decoded : [];
            }
            if (!is_array($chars)) $chars = [];

            $charsText = "";
            foreach ($chars as $k => $v) {
                $charsText .= "- {$k}: {$v}\n";
            }

            $prompt = "Tu es un expert en décoration intérieure et compositing photo.
Intègre le canapé (image 2, PNG transparent) dans la photo du salon (image 1).
Règles:
- Place le canapé uniquement dans un espace vide réaliste sur le sol.
- Respecte la perspective et l’échelle réaliste (canapé 3 places).
- Match la lumière et ajoute une ombre de contact réaliste.
- Ne change rien au salon sauf l’ajout du canapé.
- Rends UNE image finale photoréaliste.

Canapé:
Nom: {$product->name}
Caractéristiques:
{$charsText}
";

            // 6) Absolute paths
            $roomAbs = Storage::disk('public')->path($inputPath);
            $sofaAbs = Storage::disk('public')->path($sofaPath);

            // 7) Call Gemini (يمكن يطيّح)
            $binary = $gemini->generateRoomWithSofa($roomAbs, $sofaAbs, $prompt);

            // 8) Save output
            $outputPath = 'outputs/output_' . $viz->id . '_' . time() . '.png';
            Storage::disk('public')->put($outputPath, $binary);

            // 9) Update DB
            $viz->update([
                'output_image' => $outputPath,
                'status'       => 'completed',
                'error'        => null,
            ]);

            // ✅ رجّع نفس الصفحة (Avant/Après)
            return view('visualiser.form', [
                'product' => $product,
                'roomImageUrl' => asset('storage/' . $viz->input_image),
                'resultImageUrl' => asset('storage/' . $viz->output_image),
                'provider' => 'gemini',
            ]);

        } catch (\Throwable $e) {

            // ✅ fallback
            $viz->update([
                'output_image' => $fallbackPath,
                'status'       => 'completed', // ولا 'completed_mock' إذا تحب
                'error'        => $e->getMessage(),
            ]);

            return view('visualiser.form', [
                'product' => $product,
                'roomImageUrl' => asset('storage/' . $viz->input_image),
                'resultImageUrl' => asset('storage/' . $viz->output_image),
                'provider' => 'mock_fallback',
                'warning' => $e->getMessage(), // optional لعرض رسالة
            ]);
        }
    }
}