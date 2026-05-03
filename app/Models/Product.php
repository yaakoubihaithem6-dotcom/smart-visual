<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'cutout_image',
        'characteristics',
        'category_id',
    ];

    protected $casts = [
        'characteristics' => 'array',
        'price' => 'decimal:2',
    ];

    public function category()
{
    return $this->belongsTo(\App\Models\Category::class);
}


    public function visualizations(): HasMany
    {
        return $this->hasMany(Visualization::class);
    }

    /**
     * URL absolue pour miniatures / QR (même logique que les vues boutique).
     */
    public function resolveDisplayImageUrl(): ?string
    {
        $request = request();
        $origin = rtrim($request->getSchemeAndHttpHost() . $request->getBaseUrl(), '/');

        $candidates = array_values(array_filter([
            $this->cutout_image ?? null,
            $this->image ?? null,
            $this->getAttribute('image_path') ?? null,
            $this->getAttribute('image_url') ?? null,
        ]));

        foreach ($candidates as $rawPath) {
            $path = trim(str_replace('\\', '/', (string) $rawPath));
            if ($path === '') {
                continue;
            }

            if (Str::startsWith($path, ['http://', 'https://'])) {
                $host = parse_url($path, PHP_URL_HOST);
                if (in_array($host, ['127.0.0.1', 'localhost'], true)) {
                    $pathOnly = (string) (parse_url($path, PHP_URL_PATH) ?? '');
                    $query = parse_url($path, PHP_URL_QUERY);

                    return $origin . $pathOnly . ($query ? '?' . $query : '');
                }

                return $path;
            }

            if (Str::startsWith($path, '/storage/')) {
                return $origin . $path;
            }

            if (Str::startsWith($path, 'storage/')) {
                return $origin . '/' . ltrim($path, '/');
            }

            if (Str::startsWith($path, '/')) {
                return $origin . $path;
            }

            $clean = ltrim(preg_replace('#^storage/#', '', $path), '/');
            if ($clean !== '') {
                return $origin . Storage::url($clean);
            }
        }

        return null;
    }
}
