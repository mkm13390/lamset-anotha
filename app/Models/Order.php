<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'checkout_token',
        'user_id',
        'customer_address_id',
        'first_name',
        'last_name',
        'phone',
        'email',
        'governorate',
        'wilayat',
        'address',
        'notes',
        'is_gift',
        'gift_message',
        'gift_card_name',
        'delivery_method',
        'shipping_zone_id',
        'shipping_service_id',
        'shipping_fee',
        'payment_method',
        'payment_status',
        'status',
        'currency',
        'subtotal',
        'discount_amount',
        'coupon_code',
        'total',
        'paid_at',
    ];

    protected $casts = [
        'shipping_fee' => 'decimal:3',
        'subtotal' => 'decimal:3',
        'discount_amount' => 'decimal:3',
        'total' => 'decimal:3',
        'paid_at' => 'datetime',
        'is_gift' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customerAddress(): BelongsTo
    {
        return $this->belongsTo(CustomerAddress::class);
    }

    public function shippingZone(): BelongsTo
    {
        return $this->belongsTo(ShippingZone::class);
    }

    public function shippingService(): BelongsTo
    {
        return $this->belongsTo(ShippingService::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function paymentTransactions(): MorphMany
    {
        return $this->morphMany(
            PaymentTransaction::class,
            'payable'
        );
    }
}
