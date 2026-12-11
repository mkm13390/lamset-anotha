<?php

namespace App\Mail;

use App\Models\ProductReservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class ReservationConfirmation extends Mailable
{
    use Queueable;

    public function __construct(public ProductReservation $reservation)
    {
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this
            ->subject('تم استلام طلب حجزك ' . $this->reservation->reservation_number . ' | ' . $brand)
            ->view('emails.reservation-confirmation', ['brand' => $brand]);
    }
}
