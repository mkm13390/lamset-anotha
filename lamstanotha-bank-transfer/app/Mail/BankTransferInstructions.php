<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BankTransferInstructions extends Mailable
{
    public function __construct(public Order $order)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'بيانات التحويل البنكي لطلبك #' . $this->order->order_number . ' | لمسة أنوثة'
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.bank-transfer');
    }
}
