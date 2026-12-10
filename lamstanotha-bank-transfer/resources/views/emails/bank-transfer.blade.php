<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;background:#f6f1ec;font-family:Tahoma,Arial,sans-serif;color:#2b2b2b">
<div style="max-width:560px;margin:24px auto;background:#fff;border-radius:16px;padding:26px;line-height:1.9">
    <h2 style="margin:0 0 8px">شكرًا لطلبك من لمسة أنوثة</h2>
    <p style="margin:0 0 14px">مرحبًا {{ $order->first_name }}، تم استلام طلبك رقم <strong>#{{ $order->order_number }}</strong>. لإتمامه حوّلي المبلغ التالي إلى حسابنا:</p>
    <p style="font-size:1.1em;margin:0 0 14px">المبلغ المطلوب: <strong>{{ number_format((float) $order->total, 3) }} OMR</strong></p>
    @include('partials.bank-transfer-box', ['btOrder' => $order])
    <p style="margin:16px 0 0;font-size:.9em;opacity:.8">يُؤكَّد الطلب بعد مراجعة التحويل. لأي استفسار تواصلي معنا عبر واتساب.</p>
</div>
</body>
</html>
