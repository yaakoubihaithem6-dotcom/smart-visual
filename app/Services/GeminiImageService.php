<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiImageService
{
    public function generateRoomWithSofa(string $roomAbsPath, string $sofaAbsPath, string $prompt): string
    {
        $apiKey = config('services.gemini.key');
        $model  = config('services.gemini.model', 'gemini-2.5-flash-image');

        if (!$apiKey) {
            throw new \RuntimeException("Gemini API key manquante (GEMINI_API_KEY).");
        }

        $roomBytes = file_get_contents($roomAbsPath);
        $sofaBytes = file_get_contents($sofaAbsPath);

        if ($roomBytes === false) throw new \RuntimeException("Impossible de lire room image.");
        if ($sofaBytes === false) throw new \RuntimeException("Impossible de lire sofa image.");

        $roomB64 = base64_encode($roomBytes);
        $sofaB64 = base64_encode($sofaBytes);

        // Détecter mime pour la room (jpeg/png/webp)
        $ext = strtolower(pathinfo($roomAbsPath, PATHINFO_EXTENSION));
        $roomMime = match ($ext) {
            'jpg','jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/png',
        };

        $payload = [
            "contents" => [[
                "role" => "user",
                "parts" => [
                    ["text" => $prompt],
                    ["inline_data" => ["mime_type" => $roomMime, "data" => $roomB64]],
                    ["inline_data" => ["mime_type" => "image/png", "data" => $sofaB64]],
                ],
            ]],
        ];

        \Log::info('GEMINI MODEL USED: ' . $model);

        $resp = Http::timeout(180)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
            $payload
        );

        if (!$resp->successful()) {
            throw new \RuntimeException("Gemini error: " . $resp->body());
        }

        $json = $resp->json();
        $parts = $json['candidates'][0]['content']['parts'] ?? [];

        foreach ($parts as $part) {
            if (isset($part['inline_data']['data'])) {
                return base64_decode($part['inline_data']['data']);
            }
        }

        throw new \RuntimeException("Gemini did not return an image.");
    }
}