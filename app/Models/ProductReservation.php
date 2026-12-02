<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductReservation extends Model
{
    protected $fillable = [
        "reservation_number",
        "user_id",
        "customer_name",
        "customer_phone",
        "customer_email",
        "subtotal",
        "deposit_amount",
        "deposit_paid",
        "remaining_amount",
        "currency",
        "status",
        "payment_status",
        "confirmed_at",
        "expires_at",
        "cancelled_at",
        "approved_by",
        "approved_at",
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductReservationItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(
            ProductReservationPayment::class,
            'product_reservation_id'
        );
    }

    public function events(): HasMany
    {
        return $this->hasMany(
            ProductReservationEvent::class,
            'product_reservation_id'
        );
    }
}
