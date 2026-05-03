<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visualization extends Model
{
    protected $fillable = [
        'product_id',
        'input_image',
        'output_image',
        'status',
        'error',
        'placement',
    ];

    protected $casts = [
        
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
