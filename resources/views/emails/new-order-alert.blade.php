<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>طلب جديد</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial,"Segoe UI",Tahoma,sans-serif;background:#f5f5f5;color:#171717;direction:rtl}
.wrap{max-width:620px;margin:30px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.09)}
.head{background:linear-gradient(135deg,#0d0d0d,#3b0a0a);padding:28px 32px;text-align:center}
.head img{height:60px;object-fit:contain;margin-bottom:12px}
.head h1{color:#fff;font-size:20px;margin-bottom:4px}
.head p{color:#ffb3b3;font-size:13px}
.badge{display:inline-block;background:#e21b23;color:#fff;padding:7px 18px;border-radius:20px;font-size:17px;font-weight:700;margin-top:12px;letter-spacing:.5px}
.body{padding:28px 32px}
.section-title{font-size:11px;font-weight:700;color:#aaa;letter-spacing:.5px;text-transform:uppercase;margin-bottom:10px;padding-bottom:7px;border-bottom:1px solid #eee}
.row{display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid #f0f0f0;font-size:13px}
.row:last-child{border-bottom:none}
.row span:first-child{color:#888}
.row span:last-child{font-weight:600;text-align:left;direction:ltr}
.items{margin:20px 0}
.item{display:flex;align-items:center;gap:12px;padding:11px 0;border-bottom:1px solid #f0f0f0}
.item:last-child{border-bottom:none}
.item-img{width:52px;height:58px;border-radius:9px;background:#f5f5f5;overflow:hidden;flex:none;display:grid;place-items:center;font-size:24px}
.item-img img{width:100%;height:100%;object-fit:cover}
.item-info{flex:1}
.item-info strong{display:block;font-size:13px}
.item-info small{color:#888;font-size:11px}
.tags{display:flex;gap:5px;flex-wrap:wrap;margin-top:4px}
.tag{font-size:10px;padding:2px 7px;border-radius:10px;background:#f0f0f0;color:#555}
.item-price{text-align:left;direction:ltr;white-space:nowrap}
.item-price strong{display:block;font-size:13px}
.item-price small{color:#888;font-size:11px}
.total-box{background:#fafafa;border-radius:12px;padding:16px 20px;margin-top:18px}
.total-row{display:flex;justify-content:space-between;font-size:13px;padding:5px 0;color:#666}
.total-row.final{font-size:16px;font-weight:700;color:#171717;border-top:1px solid #e5e5e5;margin-top:7px;padding-top:10px}
.cta{text-align:center;margin:26px 0 10px}
.cta a{display:inline-block;background:#e21b23;color:#fff;padding:13px 32px;border-radius:10px;text-decoration:none;font-weight:700;font-size:14px}
.foot{background:#f9f9f9;padding:18px 32px;text-align:center;font-size:11px;color:#aaa;border-top:1px solid #eee}
@media(max-width:500px){
    .body,.head{padding:20px 18px}
    .total-box{padding:13px 14px}
}
</style>
</head>
<body>
<div class="wrap">

    {{-- ═══ رأس الإيميل ═══ --}}
    <div class="head">
        <img src="{{ config('APP_STORE_URL','https://store.lamstanotha.com') }}/images/logo-header.png" alt="لمسة أنوثة">
        <h1>طلب جديد 🛍</h1>
        <p>{{ now()->format('Y-m-d  H:i') }}</p>
        <div class="badge">#{{ $order->order_number ?? $order->id }}</div>
    </div>

    <div class="body">

        {{-- ═══ معلومات العميل ═══ --}}
        <div class="section-title">معلومات العميل</div>
        @php
            $custName = trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? ''));
            if (!$custName) $custName = optional($order->user)->name ?? '—';
            $phone = $order->phone ?? optional($order->user)->phone ?? '—';
            $location = collect([$order->governorate, $order->wilayat])->filter()->implode(' / ') ?: '—';
        @endphp

        <div class="row"><span>الاسم</span><span>{{ $custName }}</span></div>
        <div class="row"><span>الهاتف</span><span>{{ $phone }}</span></div>
        <div class="row"><span>الموقع</span><span>{{ $location }}</span></div>
        @if($order->address)
        <div class="row"><span>العنوان</span><span>{{ $order->address }}</span></div>
        @endif
        <div class="row"><span>طريقة الدفع</span><span>{{ $order->payment_method ?? '—' }}</span></div>

        {{-- ═══ المنتجات ═══ --}}
        @if($order->items && $order->items->isNotEmpty())
        <div class="items" style="margin-top:22px">
            <div class="section-title">الأصناف المطلوبة</div>
            @foreach($order->items as $item)
            @php
                $img = $item->image
                    ? (str_starts_with($item->image,'http') ? $item->image : config('APP_STORE_URL','https://store.lamstanotha.com').'/storage/'.ltrim($item->image,'/'))
                    : null;
            @endphp
            <div class="item">
                <div class="item-img">
                    @if($img)<img src="{{ $img }}" alt="">@else📦@endif
                </div>
                <div class="item-info">
                    <strong>{{ $item->product_name_ar ?? $item->product_name_en ?? 'منتج' }}</strong>
                    <small>الكمية: {{ $item->quantity }}</small>
                    <div class="tags">
                        @if($item->color_name_ar)<span class="tag">🎨 {{ $item->color_name_ar }}</span>@endif
                        @if($item->size)<span class="tag">📐 {{ $item->size }}</span>@endif
                        @if($item->sku)<span class="tag">{{ $item->sku }}</span>@endif
                    </div>
                </div>
                <div class="item-price">
                    <strong>{{ number_format((float)$item->line_total, 3) }} ر.ع</strong>
                    <small>{{ number_format((float)$item->unit_price, 3) }} × {{ $item->quantity }}</small>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- ═══ ملخص المبلغ ═══ --}}
        <div class="total-box">
            @if((float)($order->subtotal ?? 0) > 0)
            <div class="total-row"><span>المجموع الفرعي</span><span>{{ number_format((float)$order->subtotal, 3) }} ر.ع</span></div>
            @endif
            @if((float)($order->discount_amount ?? 0) > 0)
            <div class="total-row" style="color:#e21b23"><span>الخصم @if($order->coupon_code)({{ $order->coupon_code }})@endif</span><span>−{{ number_format((float)$order->discount_amount, 3) }} ر.ع</span></div>
            @endif
            @if((float)($order->shipping_fee ?? 0) > 0)
            <div class="total-row"><span>الشحن</span><span>{{ number_format((float)$order->shipping_fee, 3) }} ر.ع</span></div>
            @endif
            <div class="total-row final"><span>الإجمالي</span><span>{{ number_format((float)$order->total, 3) }} ر.ع</span></div>
        </div>

        @if($order->notes)
        <div style="margin-top:16px;padding:12px 14px;background:#fffbeb;border-radius:9px;font-size:13px;border:1px solid #fde68a">
            <strong>ملاحظة العميل:</strong> {{ $order->notes }}
        </div>
        @endif

        {{-- ═══ زر الإجراء ═══ --}}
        <div class="cta">
            <a href="{{ url('/admin/orders') }}">عرض الطلب في لوحة الإدارة ←</a>
        </div>

    </div>

    <div class="foot">
        لمسة أنوثة — هذا إشعار تلقائي، لا تردّ على هذا الإيميل.
    </div>
</div>
</body>
</html>
