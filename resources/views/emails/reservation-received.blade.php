<!doctype html>
<html lang="ar" dir="rtl">
<body style="font-family:Tahoma,Arial,sans-serif;background:#f6f6f6;padding:20px;direction:rtl;text-align:right">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;padding:22px">
    <h2 style="margin:0 0 14px">طلب حجز جديد</h2>
    <p style="margin:4px 0"><strong>رقم الحجز:</strong> {{ $reservation->reservation_number }}</p>
    <p style="margin:4px 0"><strong>الاسم:</strong> {{ $reservation->customer_name }}</p>
    <p style="margin:4px 0"><strong>الجوال:</strong> <span dir="ltr">{{ $reservation->customer_phone }}</span></p>
    @if($reservation->customer_email)
        <p style="margin:4px 0"><strong>البريد:</strong> {{ $reservation->customer_email }}</p>
    @endif
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    @foreach($reservation->items as $item)
        <p style="margin:4px 0">
            {{ $item->product_name_ar }}
            @if($item->color_name_ar) — {{ $item->color_name_ar }} @endif
            @if($item->size) — {{ $item->size }} @endif
            <br>الكمية: {{ $item->quantity }} × {{ number_format((float) $item->unit_price, 3) }} ر.ع
            = {{ number_format((float) $item->line_total, 3) }} ر.ع
            @if($item->sku)<br><small>SKU: {{ $item->sku }}</small>@endif
        </p>
    @endforeach
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    <p style="margin:4px 0"><strong>الإجمالي:</strong> {{ number_format((float) $reservation->subtotal, 3) }} ر.ع</p>
    <p style="margin:14px 0 0">
        <a href="{{ route('admin.product-reservations.index') }}" style="background:#e11d2e;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">فتح الحجوزات في لوحة الإدارة</a>
    </p>
</div>
</body>
</html>
