<?php

namespace App\Services\AI;

use App\Models\Product;
use App\Services\GeminiImageService;
use Illuminate\Support\Facades\Storage;

class GeminiWithFallbackProvider
{
    public function __construct(private GeminiImageService $gemini) {}

    public function generateRoom(Product $product, string $roomAbs, string $sofaAbs, string $prompt): string
    {
        try {
            $binary = $this->gemini->generateRoomWithSofa($roomAbs, $sofaAbs, $prompt);

            $resultPath = 'visualisations/result_' . $product->id . '_' . time() . '.png';
            Storage::disk('public')->put($resultPath, $binary);

            return $resultPath;
        } catch (\Throwable $e) {
            \Log::error('Gemini failed, fallback used: ' . $e->getMessage());

            if (!empty($product->mock_result_image) && Storage::disk('public')->exists($product->mock_result_image)) {
                return $product->mock_result_image;
            }

            return 'mock_results/default.png';
        }
    }
}