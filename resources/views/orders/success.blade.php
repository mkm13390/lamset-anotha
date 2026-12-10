@extends('layouts.store')
@section('title','تم استلام طلبك | لمسة أنوثة')
@push('styles')
<style>
.page{padding:50px 0 80px}.box{max-width:760px;margin:auto;background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:22px;padding:34px;text-align:center}.icon{width:76px;height:76px;border-radius:50%;display:grid;place-items:center;background:#ecfdf5;color:#166534;font-size:34px;margin:0 auto 18px}.box h1{margin:0 0 8px}.box p{color:var(--sf-muted)}.order-info{margin:22px 0;display:grid;grid-template-columns:repeat(3,1fr);gap:9px}.info{padding:13px;border:1px solid var(--sf-border);border-radius:12px}.info small{display:block;color:var(--sf-muted)}.actions{display:flex;justify-content:center;gap:9px;flex-wrap:wrap}.wa{background:#25d366!important;border-color:#25d366!important;color:#fff!important}.gift{margin:0 auto 20px;padding:13px;border:1px dashed #d59ca2;border-radius:12px;max-width:560px}
@media(max-width:600px){.order-info{grid-template-columns:1fr}.box{padding:24px 16px}}
</style>
@endpush
@section('content')
@php
    $statusLabels=['pending'=>'قيد المراجعة','confirmed'=>'تم التأكيد','processing'=>'جاري التجهيز','ready'=>'جاهز للشحن','shipped'=>'تم الشحن','delivered'=>'تم التسليم','cancelled'=>'ملغي'];
    $paymentLabels=['cod'=>'الدفع عند الاستلام','transfer'=>'تحويل بنكي','thawani'=>'الدفع الإلكتروني عبر ثواني','bank_muscat'=>'الدفع الإلكتروني عبر بنك مسقط'];
    $wa=preg_replace('/\D+/','',config('storefront.brand.whatsapp','96895426555'));
    $waMessage=urlencode('مرحبًا، أريد متابعة طلبي رقم '.$order->order_number.' بقيمة '.number_format((float)$order->total,3).' ر.ع');
@endphp
<section class="page"><div class="sf-container"><div class="box">
<div class="icon">✓</div>
<h1>تم استلام طلبك بنجاح</h1>
<p>شكرًا لكِ. تم تسجيل الطلب ويمكنك الاحتفاظ برقم الطلب للمتابعة.</p>
<div class="order-info">
<div class="info"><small>رقم الطلب</small><strong>#{{ $order->order_number }}</strong></div>
<div class="info"><small>الحالة</small><strong>{{ $statusLabels[$order->status] ?? $order->status }}</strong></div>
<div class="info"><small>الإجمالي</small><strong>{{ number_format((float)$order->total,3) }} ر.ع</strong></div>
</div>
<p>طريقة الاستلام: <strong>{{ $order->delivery_method === 'pickup' ? 'استلام من المتجر' : 'توصيل' }}</strong> · الدفع: <strong>{{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}</strong></p>
@if($order->payment_method === 'transfer' && config('bank_transfer.enabled'))
<div style="margin:16px 0">@include('partials.bank-transfer-box', ['btOrder' => $order])</div>
@endif
@if($order->is_gift)<div class="gift"><strong>🎁 طلب هدية</strong>@if($order->gift_message)<p>{{ $order->gift_message }}</p>@endif</div>@endif
<div class="actions">
<a class="sf-button sf-button--primary" href="{{ route('orders.invoice',$order) }}">عرض الفاتورة</a>
<a class="sf-button sf-button--secondary" href="{{ route('orders.public.track') }}">تتبع الطلب</a>
<a class="sf-button wa" href="https://api.whatsapp.com/send?phone={{ $wa }}&text={{ $waMessage }}" target="_blank" rel="noopener">متابعة عبر واتساب</a>
@auth<a class="sf-button sf-button--secondary" href="{{ route('account.index') }}">حسابي</a>@endauth
<a class="sf-button sf-button--secondary" href="{{ route('products.index') }}">متابعة التسوق</a>
</div>
</div></div></section>
@endsection
