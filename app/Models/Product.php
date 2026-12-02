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

    public function scopeNewArrivals($query)
    {
        return $query->where('is_active', true)
            ->where('published_at', '>', now()->subDays(30))
            ->where('published_at', '<=', now());
    }

    public function getIsNewAttribute($value): bool
    {
        return (bool) ($this->is_active && $this->published_at
            && $this->published_at->gt(now()->subDays(30)) && $this->published_at->lte(now()));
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
