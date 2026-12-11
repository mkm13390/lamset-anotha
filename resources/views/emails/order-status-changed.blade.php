<!doctype html>
<html lang="ar" dir="rtl">
<body style="font-family:Tahoma,Arial,sans-serif;background:#f6f6f6;padding:20px;direction:rtl;text-align:right">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;padding:22px">
    <h2 style="margin:0 0 10px">تحديث على طلبك</h2>
    <p style="margin:0 0 6px">رقم الطلب: <strong>{{ $order->order_number }}</strong></p>
    <p style="margin:0 0 14px;font-size:18px">الحالة الآن: <strong>{{ $statusLabel }}</strong></p>
    <p style="margin:14px 0 0;color:#777;font-size:13px">شكرًا لاختيارك {{ $brand }}. تتبّعي طلبك من <a href="{{ route('orders.public.track') }}">هنا</a>.</p>
</div>
</body>
</html>
