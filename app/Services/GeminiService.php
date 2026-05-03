<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Intervention\Image\ImageManager;

class GeminiService
{
    public function __construct(private readonly GeminiImageService $geminiImage) {}

    /**
     * Remplace le corps JSON d’erreur API par un message court (UI / logs applicatifs).
     */
    public static function humanizeGeminiApiError(string $message): string
    {
        $trim = preg_replace('/^Gemini error:\s*/i', '', trim($message));
        if ($trim === '') {
            return 'Échec de l’appel à l’API Gemini.';
        }
        $json = json_decode($trim, true);
        if (is_array($json)) {
            $err = $json['error'] ?? $json;
            $code = is_array($err) ? ($err['code'] ?? null) : null;
            $status = is_array($err) ? (string) ($err['status'] ?? '') : '';
            $msg = is_array($err) ? (string) ($err['message'] ?? '') : '';

            $quotaLike = (stripos($msg, 'quota') !== false || stripos($msg, 'exceeded your current quota') !== false);
            if ($code === 429 || $status === 'RESOURCE_EXHAUSTED' || $quotaLike) {
                return 'Quota API : aperçu conservé (overlay). Pour l’IA : patienter, activer la facturation Google, ou ajuster GEMINI_MODEL.';
            }
            if ($code === 403) {
                return 'Clé API refusée. Vérifiez GEMINI_API_KEY dans .env et les restrictions côté Google Cloud.';
            }
            if ($code === 400) {
                return 'Requête refusée (400). Vérifiez GEMINI_MODEL, le format des images et la taille des fichiers.';
            }
            if ($code === 404) {
                return 'Modèle inconnu ou indisponible. Vérifiez le nom exact dans config/services (GEMINI_MODEL).';
            }
            if ($msg !== '') {
                $msg = (string) preg_replace('#\s*https?://\S+#', ' [lien doc]', $msg);
                if (mb_strlen($msg) > 280) {
                    return rtrim(mb_substr($msg, 0, 280)) . '…';
                }

                return $msg;
            }
        }
        if (mb_strlen($message) > 320) {
            return rtrim(mb_substr($message, 0, 320)) . '…';
        }

        return $message;
    }

    /**
     * @param  array<string, mixed>  $meta
     * @return array{
     *     success: bool,
     *     binary: ?string,
     *     provider: string,
     *     simulated: bool,
     *     model: ?string,
     *     error: ?string,
     *     raw_response: ?string
     * }
     */
    public function generateModifiedRoomImage(string $roomAbsPath, string $productAbsPath, string $prompt, array $meta = []): array
    {
        $model = config('services.gemini.model');

        $lastError = null;
        for ($attempt = 1; $attempt <= 2; $attempt++) {
            try {
                $binary = $this->geminiImage->generateRoomWithSofa($roomAbsPath, $productAbsPath, $prompt);

                return [
                    'success' => true,
                    'binary' => $binary,
                    'provider' => 'gemini',
                    'simulated' => false,
                    'model' => $model,
                    'error' => null,
                    'raw_response' => null,
                ];
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
                if ($attempt === 1) {
                    usleep(500_000);
                }
            }
        }

        $raw = $lastError ?? 'Image generation failed.';

        return [
            'success' => false,
            'binary' => null,
            'provider' => 'gemini',
            'simulated' => false,
            'model' => $model,
            'error' => self::humanizeGeminiApiError($raw),
            'raw_response' => $raw,
        ];
    }

    /**
     * Fallback lorsque Gemini échoue : composition locale (GD) produit → pièce.
     *
     * @param  array<string, mixed>  $meta
     * @return array{ success: bool, binary?: string, error?: string, method?: string }
     */
    public function buildLocalSimulation(string $roomAbsPath, string $productAbsPath, string $errorMessage, array $meta = []): array
    {
        $faceMode = ! empty($meta['face_try_on']);

        if (function_exists('imagecreatefromstring')) {
            $gd = $this->buildCompositeWithGd($roomAbsPath, $productAbsPath, $faceMode);
            if ($gd !== null) {
                return ['success' => true, 'binary' => $gd, 'method' => 'gd'];
            }
        }

        $intervention = $this->buildCompositeWithIntervention($roomAbsPath, $productAbsPath, $faceMode);
        if ($intervention !== null) {
            return ['success' => true, 'binary' => $intervention, 'method' => 'intervention'];
        }

        return ['success' => false, 'error' => 'Impossible de composer l’image localement (formats d’image non pris en charge).'];
    }

    private function buildCompositeWithGd(string $roomAbsPath, string $productAbsPath, bool $faceMode): ?string
    {
        $roomBlob = @file_get_contents($roomAbsPath);
        $prodBlob = @file_get_contents($productAbsPath);
        if ($roomBlob === false || $prodBlob === false || $roomBlob === '' || $prodBlob === '') {
            return null;
        }

        $room = @imagecreatefromstring($roomBlob);
        $prod = @imagecreatefromstring($prodBlob);
        if (! $room || ! $prod) {
            if ($room) {
                imagedestroy($room);
            }
            if ($prod) {
                imagedestroy($prod);
            }

            return null;
        }

        $rw = imagesx($room);
        $rh = imagesy($room);
        $pw = imagesx($prod);
        $ph = imagesy($prod);
        if ($rw < 16 || $rh < 16 || $pw < 16 || $ph < 16) {
            imagedestroy($room);
            imagedestroy($prod);

            return null;
        }

        if ($faceMode) {
            $targetW = (int) max(32, floor($rw * 0.38));
            $targetH = (int) max(32, floor($ph * ($targetW / $pw)));
            if ($targetH > (int) floor($rh * 0.32)) {
                $targetH = (int) floor($rh * 0.32);
                $targetW = (int) max(32, floor($pw * ($targetH / $ph)));
            }
        } else {
            $targetW = (int) max(56, floor($rw * 0.82));
            $targetH = (int) max(56, floor($ph * ($targetW / $pw)));
            if ($targetH > (int) floor($rh * 0.72)) {
                $targetH = (int) floor($rh * 0.72);
                $targetW = (int) max(56, floor($pw * ($targetH / $ph)));
            }
        }

        $scaled = imagecreatetruecolor($targetW, $targetH);
        if ($scaled === false) {
            imagedestroy($room);
            imagedestroy($prod);

            return null;
        }

        imagealphablending($scaled, false);
        imagesavealpha($scaled, true);
        imagealphablending($prod, true);
        imagesavealpha($prod, true);
        imagecopyresampled($scaled, $prod, 0, 0, 0, 0, $targetW, $targetH, $pw, $ph);

        if (! $faceMode) {
            $this->punchOutDarkOrKeyedBackground($scaled, $targetW, $targetH);
            $floorRgb = $this->sampleImageBottomBandAverageRgb($room, $rw, $rh, 0.12);
            $this->applyProductColorHarmony($scaled, $targetW, $targetH, $floorRgb);
        }

        if (! $faceMode && defined('IMG_FILTER_BRIGHTNESS')) {
            @imagefilter($scaled, IMG_FILTER_BRIGHTNESS, -3);
            if (defined('IMG_FILTER_CONTRAST')) {
                @imagefilter($scaled, IMG_FILTER_CONTRAST, -4);
            }
        }

        $px = (int) floor(($rw - $targetW) / 2);
        if ($px < 0) {
            $px = 0;
        }

        if ($faceMode) {
            $py = (int) max(0, floor($rh * 0.2) - floor($targetH * 0.1));
            imagealphablending($room, true);
            imagesavealpha($room, true);
            imagecopy($room, $scaled, $px, $py, 0, 0, $targetW, $targetH);
        } else {
            $contentBottomY = $this->findLastOpaqueContentRow($scaled, $targetW, $targetH);
            $useH = min($targetH, (int) $contentBottomY + 1);
            $useH = max(8, $useH);
            // Appui des pieds sur le bas de la photo = premier plan du sol (évite l’espace “volant” au-dessus du parquet).
            $py = $rh - $useH;
            if ($py < 0) {
                $useH = min($useH, $rh);
                $py = $rh - $useH;
            }

            imagealphablending($room, true);
            imagesavealpha($room, true);
            imagecopy($room, $scaled, $px, $py, 0, 0, $targetW, $useH);

            $this->applyContactShadowUnderProduct($room, $px, $py, $targetW, $useH, $rh, true);
        }

        ob_start();
        imagesavealpha($room, true);
        imagepng($room);
        $binary = ob_get_clean();

        imagedestroy($scaled);
        imagedestroy($prod);
        imagedestroy($room);

        if ($binary === false || $binary === '') {
            return null;
        }

        return (string) $binary;
    }

    private function buildCompositeWithIntervention(string $roomAbsPath, string $productAbsPath, bool $faceMode): ?string
    {
        if (! class_exists(ImageManager::class)) {
            return null;
        }

        try {
            $manager = ImageManager::gd();
            $room = $manager->read($roomAbsPath);
            $prod = $manager->read($productAbsPath);

            $rw = $room->width();
            if ($faceMode) {
                $w = (int) max(32, floor($rw * 0.38));
            } else {
                $w = (int) max(56, floor($rw * 0.82));
            }
            $prod = $prod->scaleDown(width: $w);

            if ($faceMode) {
                $room->place($prod, 'top', 0, (int) max(0, $room->height() * 0.12));
            } else {
                $room->place($prod, 'bottom', 0, 0);
            }

            $bin = (string) $room->toPng()->toString();
            if (! $faceMode && function_exists('imagecreatefromstring')) {
                $gd = @imagecreatefromstring($bin);
                if ($gd) {
                    $this->applyHeuristicFloorShadowToFullScene($gd);
                    ob_start();
                    imagealphablending($gd, false);
                    imagesavealpha($gd, true);
                    imagepng($gd);
                    $out = (string) ob_get_clean();
                    imagedestroy($gd);
                    if ($out !== '') {
                        $bin = $out;
                    }
                }
            }

            return $bin;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Pixels de fond noirs (ou quasiment) passés en transparents — beaucoup de détourages
     * sont des JPEG/PNG opaques avec bordure noire au lieu d’alpha.
     *
     * @param  \GdImage|resource  $scaled
     */
    private function punchOutDarkOrKeyedBackground($scaled, int $w, int $h, int $rgbMax = 28): void
    {
        if (! function_exists('imageistruecolor') || @imageistruecolor($scaled) !== true) {
            return;
        }
        if (! function_exists('imagecolorallocatealpha') || ! function_exists('imagesetpixel')) {
            return;
        }

        imagealphablending($scaled, false);
        $t = @imagecolorallocatealpha($scaled, 0, 0, 0, 127);
        if ($t === false) {
            return;
        }
        $t = (int) $t;

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $c = @imagecolorat($scaled, $x, $y);
                if ($c === false) {
                    continue;
                }
                $a = (int) (($c >> 24) & 0x7F);
                if ($a > 100) {
                    continue;
                }
                $r = ($c >> 16) & 0xFF;
                $g = ($c >> 8) & 0xFF;
                $b = $c & 0xFF;
                if ($r <= $rgbMax && $g <= $rgbMax && $b <= $rgbMax) {
                    imagesetpixel($scaled, $x, $y, $t);
                }
            }
        }
        imagealphablending($scaled, true);
    }

    /**
     * Mélange le détourage avec l’ambiance moyenne du sol (moins « autocollant » froid).
     *
     * @param  \GdImage|resource  $scaled
     * @param  array{0: int, 1: int, 2: int}  $refRgb
     */
    private function applyProductColorHarmony($scaled, int $w, int $h, array $refRgb): void
    {
        if (! function_exists('imageistruecolor') || @imageistruecolor($scaled) !== true) {
            return;
        }
        if (! defined('IMG_FILTER_COLORIZE')) {
            return;
        }
        $r = (int) ($refRgb[0] ?? 200);
        $g = (int) ($refRgb[1] ?? 200);
        $b = (int) ($refRgb[2] ?? 200);
        $r = (int) round(($r - 128) * 0.14);
        $g = (int) round(($g - 128) * 0.14);
        $b = (int) round(($b - 128) * 0.14);
        $r = min(50, max(-50, $r));
        $g = min(50, max(-50, $g));
        $b = min(50, max(-50, $b));
        if ($r === 0 && $g === 0 && $b === 0) {
            return;
        }
        @imagefilter($scaled, IMG_FILTER_COLORIZE, $r, $g, $b);
    }

    /**
     * @param  \GdImage|resource  $im
     * @return array{0: int, 1: int, 2: int}
     */
    private function sampleImageBottomBandAverageRgb($im, int $rw, int $rh, float $bandFromBottomRel): array
    {
        $y0 = (int) max(0, floor($rh * (1.0 - $bandFromBottomRel)));
        $n = 0;
        $tr = 0;
        $tg = 0;
        $tb = 0;
        $x0 = (int) floor($rw * 0.08);
        $x1 = (int) floor($rw * 0.92);
        $step = (int) max(2, floor($rw / 100));
        for ($y = $y0; $y < $rh; $y += 2) {
            for ($x = $x0; $x < $x1; $x += $step) {
                $c = @imagecolorat($im, $x, $y);
                if ($c === false) {
                    continue;
                }
                $tr += ($c >> 16) & 0xFF;
                $tg += ($c >> 8) & 0xFF;
                $tb += $c & 0xFF;
                $n++;
            }
        }
        if ($n < 1) {
            return [210, 200, 190];
        }

        return [
            (int) round($tr / $n),
            (int) round($tg / $n),
            (int) round($tb / $n),
        ];
    }

    private function findLastOpaqueContentRow($im, int $w, int $h): int
    {
        if ($h < 1 || $w < 1) {
            return 0;
        }
        $tc = @imageistruecolor($im) === true;
        for ($y = $h - 1; $y >= 0; $y--) {
            for ($x = 0; $x < $w; $x += max(1, (int) ($w / 64))) {
                $c = @imagecolorat($im, $x, $y);
                if ($c === false) {
                    continue;
                }
                if ($this->gdPixelIsMostlyVisible($c, $tc, $im)) {
                    return $y;
                }
            }
        }

        return $h - 1;
    }

    /**
     * @param  \GdImage|resource  $im
     */
    private function gdPixelIsMostlyVisible(int $c, bool $trueColor, $im = null): bool
    {
        if (! $trueColor) {
            if ($im && function_exists('imagecolorsforindex') && (is_resource($im) || (is_object($im) && $im instanceof \GdImage))) {
                $colors = @imagecolorsforindex($im, $c);
                if (is_array($colors) && array_key_exists('alpha', $colors) && (int) $colors['alpha'] >= 100) {
                    return false;
                }
            }

            return $c !== 0;
        }
        $a = (int) (($c >> 24) & 0x7F);
        if ($a === 0) {
            return true;
        }
        if ($a >= 127) {
            return false;
        }

        return $a < 100;
    }

    /**
     * Ombre de contact au sol (meubles). Lumière par la gauche : ombre légèrement vers la droite.
     *
     * @param  \GdImage|resource  $room
     */
    private function applyContactShadowUnderProduct($room, int $px, int $py, int $targetW, int $targetH, int $roomH, bool $lightFromLeft = false): void
    {
        if (! function_exists('imagecolorallocatealpha')) {
            return;
        }

        $ew = (int) max(20, $targetW * 0.75);
        $offsetX = $lightFromLeft ? (int) max(4, $ew * 0.12) : 0;
        $centerX = (int) ($px + $targetW / 2) + $offsetX;
        $contactY = (int) ($py + $targetH - 1);
        $baseY = min($roomH - 2, $contactY);

        $eh = (int) max(7, $targetH * 0.09);

        imagealphablending($room, true);
        for ($pass = 4; $pass >= 0; $pass--) {
            $spread = 1.0 + ((4 - $pass) * 0.1);
            $a = 72 + (4 - $pass) * 6;
            $a = min(108, max(64, $a));
            $col = imagecolorallocatealpha($room, 12, 11, 16, $a);
            if ($col === false) {
                break;
            }
            imagefilledellipse(
                $room,
                $centerX,
                $baseY,
                (int) ($ew * $spread),
                (int) ($eh * (0.92 + (4 - $pass) * 0.035)),
                $col
            );
        }
    }

    /**
     * Ombre heuristique sur la scène (chemin Intervention).
     *
     * @param  \GdImage|resource  $room
     */
    private function applyHeuristicFloorShadowToFullScene($room): void
    {
        if (! function_exists('imagecolorallocatealpha') || ! function_exists('imagesx')) {
            return;
        }

        $rw = imagesx($room);
        $rh = imagesy($room);
        if ($rw < 32 || $rh < 32) {
            return;
        }

        $cx = (int) ($rw / 2);
        $cy = (int) ($rh * 0.915);
        $ew = (int) max(30, $rw * 0.4);
        $eh = (int) max(8, $rh * 0.028);

        imagealphablending($room, true);
        for ($pass = 0; $pass < 4; $pass++) {
            $a = min(118, 100 - $pass * 8);
            $col = imagecolorallocatealpha($room, 20, 18, 24, $a);
            if ($col === false) {
                break;
            }
            imagefilledellipse(
                $room,
                $cx,
                $cy,
                (int) ($ew * (1.0 + $pass * 0.1)),
                (int) ($eh * (1.0 + $pass * 0.12)),
                $col
            );
        }
    }

    /**
     * @return array{ ok: bool, models?: array, url?: string, error?: string, raw_response?: string }
     */
    public function listModels(): array
    {
        $apiKey = config('services.gemini.key');
        if (! $apiKey) {
            return [
                'ok' => false,
                'error' => 'GEMINI_API_KEY non configurée',
            ];
        }

        $url = 'https://generativelanguage.googleapis.com/v1beta/models?key=' . urlencode($apiKey);

        try {
            $resp = Http::timeout(45)->get($url);

            if (! $resp->successful()) {
                return [
                    'ok' => false,
                    'error' => 'HTTP ' . $resp->status() . ': ' . $resp->body(),
                    'url' => str_replace(urlencode($apiKey), '***', $url),
                    'raw_response' => $resp->body(),
                ];
            }

            $body = $resp->json();

            return [
                'ok' => true,
                'url' => preg_replace('#key=[^&]+#', 'key=***', $url),
                'models' => $body['models'] ?? [],
                'error' => null,
                'raw_response' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'error' => $e->getMessage(),
                'url' => preg_replace('#key=[^&]+#', 'key=***', $url),
                'raw_response' => null,
            ];
        }
    }
}
