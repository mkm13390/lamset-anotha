<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewOrderAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
    }

    public function envelope(): Envelope
    {
        $orderNum = $this->order->order_number ?? $this->order->id;

        return new Envelope(
            subject: "🛍 طلب جديد #{$orderNum} — لمسة أنوثة",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-order-alert',
        );
    }
}
