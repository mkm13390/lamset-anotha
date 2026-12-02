<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductBadgeAssignment extends Model
{
    protected $fillable = [
        'product_badge_id',
        'product_id',
        'product_variant_id',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function badge(): BelongsTo
    {
        return $this->belongsTo(
            ProductBadge::class,
            'product_badge_id'
        );
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(
            ProductVariant::class,
            'product_variant_id'
        );
    }

    public function isCurrentlyActive(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();

        if (
            $this->starts_at
            && $now->lt($this->starts_at)
        ) {
            return false;
        }

        if (
            $this->ends_at
            && $now->gt($this->ends_at)
        ) {
            return false;
        }

        return true;
    }
}
