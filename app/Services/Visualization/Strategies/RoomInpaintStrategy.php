<?php

namespace App\Services\Visualization\Strategies;

use App\Models\Visualization;
use App\Services\AI\GeminiWithFallbackProvider;
use Illuminate\Support\Facades\Storage;

class RoomInpaintStrategy
{
    public function handle(Visualization $viz, GeminiWithFallbackProvider $provider): string
    {
        $product = $viz->product;

        $roomAbs = Storage::disk('public')->path($viz->input_image);

        $sofaPath = $product->cutout_image ?: $product->image;
        if (!$sofaPath || !Storage::disk('public')->exists($sofaPath)) {
            throw new \RuntimeException("Image produit introuvable (cutout_image/image).");
        }

        $sofaAbs  = Storage::disk('public')->path($sofaPath);

        // prompt dynamique
        $chars = $product->characteristics;
        if (is_string($chars)) {
            $decoded = json_decode($chars, true);
            $chars = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($chars)) $chars = [];

        $charsText = "";
        foreach ($chars as $k => $v) $charsText .= "- {$k}: {$v}\n";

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

        return $provider->generateRoom($product, $roomAbs, $sofaAbs, $prompt);
    }
}