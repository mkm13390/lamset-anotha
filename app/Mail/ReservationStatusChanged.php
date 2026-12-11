<?php

namespace App\Mail;

use App\Models\ProductReservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class ReservationStatusChanged extends Mailable
{
    use Queueable;

    public function __construct(public ProductReservation $reservation)
    {
    }

    public static function label(?string $status): string
    {
        return match ($status) {
            'pending_approval' => 'قيد المراجعة',
            'approved' => 'تمت الموافقة على الحجز',
            'cancelled' => 'تم إلغاء الحجز',
            default => (string) $status,
        };
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this->subject('تحديث حجزك ' . $this->reservation->reservation_number . ': ' . self::label($this->reservation->status))
            ->view('emails.reservation-status-changed', [
                'brand' => $brand,
                'statusLabel' => self::label($this->reservation->status),
            ]);
    }
}
