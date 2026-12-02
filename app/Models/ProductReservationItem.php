<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReservationItem extends Model
{
    public $timestamps = false;
    protected $fillable = [
        "product_reservation_id",
        "product_id",
        "product_variant_id",
        "product_name_ar",
        "product_name_en",
        "sku",
        "color_name_ar",
        "color_name_en",
        "size",
        "quantity",
        "unit_price",
        "line_total",
        "image",
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(ProductReservation::class, "product_reservation_id");
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, "product_variant_id");
    }
}