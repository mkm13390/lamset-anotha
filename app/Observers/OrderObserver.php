<?php

namespace App\Observers;

use App\Mail\NewOrderAlert;
use App\Models\Order;
use App\Services\LoyaltyService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderObserver
{
    /** البريد الإلكتروني لاستقبال إشعارات الطلبات الجديدة */
    private const ALERT_EMAIL = 'storlamstanotha@gmail.com';

    public function __construct(
        private LoyaltyService $loyaltyService
    ) {
    }

    /**
     * عند إنشاء طلب جديد — أرسل إشعاراً بالبريد الإلكتروني.
     */
    public function created(Order $order): void
    {
        try {
            // حمّل العلاقات المطلوبة للإيميل
            $order->loadMissing(['items', 'user']);

            Mail::to(self::ALERT_EMAIL)
                ->send(new NewOrderAlert($order));
        } catch (\Throwable $e) {
            // لا تُوقف عملية الطلب إذا فشل الإيميل
            Log::error('NewOrderAlert mail failed', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    /**
     * عند تحديث الطلب، امنح النقاط إذا أصبحت حالته مؤهلة.
     */
    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $this->loyaltyService->awardForOrder($order->fresh());
    }
}
