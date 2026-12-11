<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class OrderStatusChanged extends Mailable
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public static function label(?string $status): string
    {
        return match ($status) {
            'pending' => 'قيد المراجعة',
            'processing' => 'قيد التجهيز',
            'shipped' => 'تم الشحن',
            'delivered' => 'تم التسليم',
            'cancelled' => 'ملغي',
            default => (string) $status,
        };
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this->subject('تحديث طلبك ' . $this->order->order_number . ': ' . self::label($this->order->status))
            ->view('emails.order-status-changed', [
                'brand' => $brand,
                'statusLabel' => self::label($this->order->status),
            ]);
    }
}
