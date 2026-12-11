<?php

namespace App\Mail;

use App\Models\ProductReservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class ReservationReceived extends Mailable
{
    use Queueable;

    public function __construct(public ProductReservation $reservation)
    {
    }

    public function build()
    {
        return $this
            ->subject('طلب حجز جديد ' . $this->reservation->reservation_number)
            ->view('emails.reservation-received');
    }
}
