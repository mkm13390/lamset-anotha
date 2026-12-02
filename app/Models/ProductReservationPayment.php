<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReservationPayment extends Model
{
    protected $fillable = [
        'product_reservation_id',
        'received_by',
        'payment_type',
        'amount',
        'payment_method',
        'reference',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:3',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(
            ProductReservation::class,
            'product_reservation_id'
        );
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
