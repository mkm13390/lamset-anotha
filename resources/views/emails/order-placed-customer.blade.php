<!doctype html>
<html lang="ar" dir="rtl">
<body style="font-family:Tahoma,Arial,sans-serif;background:#f6f6f6;padding:20px;direction:rtl;text-align:right">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;padding:22px">
    <h2 style="margin:0 0 10px">شكرًا لك {{ $order->first_name }}</h2>
    <p style="margin:0 0 14px;line-height:1.8">استلمنا طلبك في {{ $brand }} وسنبدأ بتجهيزه. سنرسل لك رسالة عند تغيّر حالته.</p>
    <p style="margin:4px 0"><strong>رقم الطلب:</strong> {{ $order->order_number }}</p>
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    @include('emails._order-items', ['order' => $order])
    <p style="margin:14px 0 0;color:#777;font-size:13px">تتبّعي طلبك من صفحة <a href="{{ route('orders.public.track') }}">تتبع الطلب</a>.</p>
</div>
</body>
</html>
