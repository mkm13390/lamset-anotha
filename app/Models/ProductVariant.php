<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'sku',
        'color_name_ar',
        'color_name_en',
        'color_code',
        'size',
        'price',
        'image',
        'stock_quantity',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:3',
        'stock_quantity' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(
            StockMovement::class,
            'product_variant_id'
        );
    }

    /*
     * LAMSET SCHEDULED PRICE ENGINE
     *
     * خارج لوحة الإدارة:
     * - المتجر
     * - السلة
     * - Checkout
     * - POS
     * ترجع price السعر الفعلي حسب الجدولة.
     *
     * صفحات إدارة المنتجات تبقى على السعر الأساسي.
     */

    public function getBasePriceAttribute(): ?float
    {
        $raw = $this->getRawOriginal('price');

        return $raw === null
            ? null
            : (float) $raw;
    }

    public function getIsOnSaleAttribute(): bool
    {
        $sale = $this->getRawOriginal('sale_price');

        if ($sale === null || (float) $sale <= 0) {
            return false;
        }

        $now = now();

        $starts = $this->getRawOriginal('sale_starts_at');
        $ends = $this->getRawOriginal('sale_ends_at');

        if (
            $starts
            && $now->lt(
                \Illuminate\Support\Carbon::parse($starts)
            )
        ) {
            return false;
        }

        if (
            $ends
            && $now->gt(
                \Illuminate\Support\Carbon::parse($ends)
            )
        ) {
            return false;
        }

        $base = $this->getRawOriginal('price');

        if ($base === null) {
            $base = $this->product?->price;
        }

        return $base === null
            || (float) $sale < (float) $base;
    }

    public function getEffectivePriceAttribute(): float
    {
        return $this->resolveLamsetEffectivePrice(
            $this->getRawOriginal('price')
        );
    }

    public function getPriceAttribute($value): ?float
    {
        $base = $value === null
            ? null
            : (float) $value;

        /*
         * CLI والمهاجرات يجب أن ترى السعر الأساسي.
         */
        if (app()->runningInConsole()) {
            return $base;
        }

        /*
         * صفحات إدارة المنتجات ترى السعر الأساسي.
         * نقطة البيع POS يجب أن ترى سعر البيع الفعلي.
         */
        $adminNonPos =
            request()->is('admin/*')
            && ! request()->is('admin/pos*');

        if ($adminNonPos) {
            return $base;
        }

        return $this->resolveLamsetEffectivePrice(
            $value
        );
    }

    private function resolveLamsetEffectivePrice(
        mixed $baseRaw
    ): float {
        $base = $baseRaw === null
            ? (float) ($this->product?->price ?? 0)
            : (float) $baseRaw;

        $sale = $this->getRawOriginal('sale_price');

        if ($sale === null || (float) $sale <= 0) {
            return round($base, 3);
        }

        $now = now();

        $starts = $this->getRawOriginal('sale_starts_at');
        $ends = $this->getRawOriginal('sale_ends_at');

        if (
            $starts
            && $now->lt(
                \Illuminate\Support\Carbon::parse($starts)
            )
        ) {
            return round($base, 3);
        }

        if (
            $ends
            && $now->gt(
                \Illuminate\Support\Carbon::parse($ends)
            )
        ) {
            return round($base, 3);
        }

        $saleValue = (float) $sale;

        /*
         * حماية من سعر تخفيض أعلى من السعر الأصلي.
         */
        if (
            $base > 0
            && $saleValue >= $base
        ) {
            return round($base, 3);
        }

        return round($saleValue, 3);
    }

}
