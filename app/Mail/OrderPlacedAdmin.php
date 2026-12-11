<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class OrderPlacedAdmin extends Mailable
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function build()
    {
        return $this->subject('طلب جديد ' . $this->order->order_number)
            ->view('emails.order-placed-admin');
    }
}
