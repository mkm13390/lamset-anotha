<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class OrderPlacedCustomer extends Mailable
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this->subject('تم استلام طلبك ' . $this->order->order_number . ' | ' . $brand)
            ->view('emails.order-placed-customer', ['brand' => $brand]);
    }
}
