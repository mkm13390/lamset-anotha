<!doctype html>
<html lang="ar" dir="rtl">
<body style="font-family:Tahoma,Arial,sans-serif;background:#f6f6f6;padding:20px;direction:rtl;text-align:right">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;padding:22px">
    <h2 style="margin:0 0 14px">طلب جديد</h2>
    <p style="margin:4px 0"><strong>رقم الطلب:</strong> {{ $order->order_number }}</p>
    <p style="margin:4px 0"><strong>الاسم:</strong> {{ $order->first_name }} {{ $order->last_name }}</p>
    <p style="margin:4px 0"><strong>الجوال:</strong> <span dir="ltr">{{ $order->phone }}</span></p>
    @if($order->email)<p style="margin:4px 0"><strong>البريد:</strong> {{ $order->email }}</p>@endif
    <p style="margin:4px 0"><strong>التوصيل:</strong> {{ $order->governorate }} {{ $order->wilayat }}</p>
    @if($order->address)<p style="margin:4px 0"><strong>العنوان:</strong> {{ $order->address }}</p>@endif
    <p style="margin:4px 0"><strong>الدفع:</strong> {{ $order->payment_method }}</p>
    @if($order->notes)<p style="margin:4px 0"><strong>ملاحظات:</strong> {{ $order->notes }}</p>@endif
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    @include('emails._order-items', ['order' => $order])
    <p style="margin:14px 0 0">
        <a href="{{ route('admin.orders.index') }}" style="background:#e11d2e;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">فتح الطلبات</a>
    </p>
</div>
</body>
</html>
