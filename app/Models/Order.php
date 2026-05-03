<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'status',
        'first_name',
        'last_name',
        'phone',
        'address',
        'email',
        'email_verification_token',
        'email_verification_expires_at',
        'email_verified_at',
        'items',
        'total',
        'placed_at',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'total' => 'decimal:2',
            'placed_at' => 'datetime',
            'email_verification_expires_at' => 'datetime',
            'email_verified_at' => 'datetime',
        ];
    }

    public function getCustomerNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getItemsCountAttribute(): int
    {
        return collect($this->items ?? [])->sum(fn (array $item) => (int) ($item['qty'] ?? 1));
    }

    public function getItemsSummaryAttribute(): string
    {
        return collect($this->items ?? [])
            ->map(function (array $item): string {
                $name = (string) ($item['name'] ?? 'Produit');
                $qty = (int) ($item['qty'] ?? 1);
                $price = (float) ($item['price'] ?? 0);

                return "{$name} x {$qty} (" . number_format($price, 2, ',', ' ') . " DT)";
            })
            ->implode(' | ');
    }
}
