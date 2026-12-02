<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternationalShippingRate extends Model
{
    protected $fillable = [
        'label', 'weight_from', 'weight_to', 'price', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'weight_from' => 'decimal:3',
        'weight_to' => 'decimal:3',
        'price' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    public static function rateForWeight(float $weightKg): ?self
    {
        return static::query()
            ->where('is_active', true)
            ->where('weight_from', '<=', $weightKg)
            ->where('weight_to', '>=', $weightKg)
            ->orderBy('weight_from')
            ->first();
    }
}
