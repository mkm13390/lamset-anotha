<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name_ar',
        'name_en',
        'slug',
        'sku',
        'description_ar',
        'description_en',
        'price',
        'compare_price',
        'cost_price',
        'is_active',
        'is_featured',
        'is_new',
        'is_best_seller',
        'sort_order',
        'weight',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'price' => 'decimal:3',
        'compare_price' => 'decimal:3',
        'cost_price' => 'decimal:3',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'is_best_seller' => 'boolean',
        'sort_order' => 'integer',
        'weight' => 'decimal:3',
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if ($product->is_active && !$product->published_at) $product->published_at = now();
        });
    }

    /** Days a product counts as "new" (admin setting storefront.new_days, default 30). */
    public static function newArrivalsDays(): int
    {
        return max(1, (int) (config('storefront.storefront.new_days') ?: 30));
    }

    public function scopeNewArrivals($query)
    {
        return $query->where('is_active', true)
            ->whereRaw('COALESCE(published_at, created_at) > ?', [now()->subDays(static::newArrivalsDays())])
            ->whereRaw('COALESCE(published_at, created_at) <= ?', [now()]);
    }

    public function getIsNewAttribute($value): bool
    {
        $since = $this->published_at ?? $this->created_at;
        return (bool) ($this->is_active && $since
            && $since->gt(now()->subDays(static::newArrivalsDays())) && $since->lte(now()));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

}
