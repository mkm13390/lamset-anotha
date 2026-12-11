<!doctype html>
<html lang="ar" dir="rtl">
<body style="font-family:Tahoma,Arial,sans-serif;background:#f6f6f6;padding:20px;direction:rtl;text-align:right">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;padding:22px">
    <h2 style="margin:0 0 10px">تحديث على حجزك</h2>
    <p style="margin:0 0 6px">رقم الحجز: <strong>{{ $reservation->reservation_number }}</strong></p>
    <p style="margin:0 0 14px;font-size:18px">الحالة الآن: <strong>{{ $statusLabel }}</strong></p>
    @foreach($reservation->items as $item)
        <p style="margin:4px 0">{{ $item->product_name_ar }} @if($item->color_name_ar) — {{ $item->color_name_ar }} @endif @if($item->size) — {{ $item->size }} @endif × {{ $item->quantity }}</p>
    @endforeach
    <p style="margin:14px 0 0;color:#777;font-size:13px">لأي استفسار تواصلي معنا في {{ $brand }}.</p>
</div>
</body>
</html>
