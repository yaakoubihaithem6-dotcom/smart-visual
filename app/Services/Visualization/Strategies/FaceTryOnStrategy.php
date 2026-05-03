<?php

namespace App\Services\Visualization\Strategies;

use App\Models\Visualization;
use Illuminate\Support\Facades\Storage;

class FaceTryOnStrategy
{
    public function handle(Visualization $viz): string
    {
        $product = $viz->product;

        if (!empty($product->mock_result_image) && Storage::disk('public')->exists($product->mock_result_image)) {
            return $product->mock_result_image;
        }

        return 'mock_results/default.png';
    }
}