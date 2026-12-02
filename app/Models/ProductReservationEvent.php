<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReservationEvent extends Model
{
    protected $fillable = [
        'product_reservation_id',
        'user_id',
        'event_type',
        'old_value',
        'new_value',
        'description',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(
            ProductReservation::class,
            'product_reservation_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
