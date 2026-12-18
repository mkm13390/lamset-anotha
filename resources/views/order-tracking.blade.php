@extends('layouts.store')

@section('title', 'تتبع الطلب | لمسة أنوثة')
@section('meta_description', 'تتبعي حالة طلبك في لمسة أنوثة برقم الطلب ورقم الهاتف.')

@push('styles')
<style>
.trk{padding:34px 0 70px}
.trk-wrap{width:min(760px,100%);margin:0 auto}
.trk-top{display:flex;justify-content:space-between;align-items:flex-start;gap:15px;margin-bottom:20px;flex-wrap:wrap}
.trk-top h1{margin:0 0 6px}
.trk-muted{color:var(--sf-muted)}
.trk-back{color:var(--sf-primary);text-decoration:none;font-weight:600}
.trk-card{background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:18px;padding:20px}
.trk-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.trk-field label{display:block;font-size:13px;margin-bottom:6px}
.trk-field input{width:100%;height:46px;border:1px solid var(--sf-border);border-radius:11px;padding:0 12px;background:var(--sf-bg);color:var(--sf-text);font:inherit}
.trk-field input:focus{outline:2px solid var(--sf-primary);outline-offset:1px}
.trk-btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:10px 18px;border:0;border-radius:11px;background:var(--sf-primary);color:var(--sf-primary-text,#fff);text-decoration:none;cursor:pointer;font-weight:700;font:inherit;font-weight:700}
.trk-error{margin-bottom:14px;padding:12px;border-radius:10px;border:1px solid var(--sf-border);background:var(--sf-surface-2,var(--sf-surface));color:var(--sf-text)}
.trk-result{margin-top:18px}
.trk-summary{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:18px}
.trk-mini{padding:13px;border:1px solid var(--sf-border);border-radius:12px;background:var(--sf-bg)}
.trk-mini strong{display:block;margin-top:4px}
.trk-steps{display:grid;gap:9px}
.trk-step{display:flex;align-items:center;gap:10px;padding:11px;border:1px solid var(--sf-border);border-radius:11px;color:var(--sf-muted)}
.trk-step .dot{width:24px;height:24px;border-radius:50%;display:grid;place-items:center;background:var(--sf-surface-2,var(--sf-border));font-size:12px}
.trk-step.done{color:var(--sf-text);border-color:var(--sf-primary)}
.trk-step.done .dot{background:var(--sf-primary);color:var(--sf-primary-text,#fff)}
.trk-cancelled{padding:12px;border-radius:10px;border:1px solid var(--sf-border);background:var(--sf-bg);font-weight:700}
.trk-shipment{margin-top:16px;padding:14px;border:1px solid var(--sf-border);border-radius:12px}
.trk-shipment div{margin-top:5px}
.trk-wa{margin-top:15px;background:#25D366;color:#06260f}
@media(max-width:600px){.trk-grid,.trk-summary{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
@php
    $trkNoMatchAr = 'لم يتم العثور على طلب مطابق لرقم الطلب ورقم الهاتف.';
    $trkErrAr = $errors->any() ? $errors->first() : null;
    $trkErrEn = $trkErrAr === $trkNoMatchAr ? 'No order matches this order number and phone number.' : $trkErrAr;
@endphp
<section class="trk">
<div class="sf-container">
<div class="trk-wrap">
    <div class="trk-top">
        <div>
            <h1 data-i18n-ar="تتبع الطلب" data-i18n-en="Track your order">تتبع الطلب</h1>
            <div class="trk-muted" data-i18n-ar="أدخل رقم الطلب ورقم الهاتف المستخدم عند الطلب." data-i18n-en="Enter the order number and the phone number used when ordering.">أدخل رقم الطلب ورقم الهاتف المستخدم عند الطلب.</div>
        </div>
        <a class="trk-back" href="{{ url('/') }}" data-i18n-ar="العودة للمتجر" data-i18n-en="Back to store">العودة للمتجر</a>
    </div>

    @if($trkErrAr)<div class="trk-error" role="alert" data-i18n-ar="{{ $trkErrAr }}" data-i18n-en="{{ $trkErrEn }}">{{ $trkErrAr }}</div>@endif

    <form class="trk-card" method="POST" action="{{ route('orders.public.track.submit') }}">
        @csrf
        <div class="trk-grid">
            <div class="trk-field"><label for="trk-order" data-i18n-ar="رقم الطلب" data-i18n-en="Order number">رقم الطلب</label><input id="trk-order" name="order_number" value="{{ old('order_number', request('order_number')) }}" placeholder="LA-..." required></div>
            <div class="trk-field"><label for="trk-phone" data-i18n-ar="رقم الهاتف" data-i18n-en="Phone number">رقم الهاتف</label><input id="trk-phone" name="phone" value="{{ old('phone', request('phone')) }}" inputmode="tel" required></div>
        </div>
        <button class="trk-btn" type="submit" style="margin-top:14px" data-i18n-ar="تتبع الآن" data-i18n-en="Track now">تتبع الآن</button>
    </form>

    @if($order)
        @php
            $status = strtolower((string)$order->status);
            $flow = ['pending','confirmed','processing','ready','shipped','delivered'];
            $labels = ['pending'=>'تم استلام الطلب','confirmed'=>'تم تأكيد الطلب','processing'=>'جاري التجهيز','ready'=>'جاهز للشحن','shipped'=>'تم الشحن','delivered'=>'تم التسليم'];
            $labelsEn = ['pending'=>'Order received','confirmed'=>'Order confirmed','processing'=>'Being prepared','ready'=>'Ready to ship','shipped'=>'Shipped','delivered'=>'Delivered'];
            $index = array_search($status,$flow,true);
            if($index === false){$index = 0;}
            $isCancelled = in_array($status,['cancelled','canceled'],true);
            $wa = preg_replace('/\D+/','',config('storefront.brand.whatsapp','96895426555'));
            $message = urlencode('مرحبا، أريد الاستفسار عن الطلب '.$order->order_number);
        @endphp
        <div class="trk-card trk-result">
            <div class="trk-summary">
                <div class="trk-mini"><span class="trk-muted" data-i18n-ar="رقم الطلب" data-i18n-en="Order number">رقم الطلب</span><strong>#{{ $order->order_number }}</strong></div>
                <div class="trk-mini"><span class="trk-muted" data-i18n-ar="الإجمالي" data-i18n-en="Total">الإجمالي</span><strong>{{ number_format((float)$order->total,3) }} ر.ع</strong></div>
                <div class="trk-mini"><span class="trk-muted" data-i18n-ar="حالة الدفع" data-i18n-en="Payment status">حالة الدفع</span>@php
                    $payMap = ['pending'=>['معلّق','Pending'],'paid'=>['مدفوع','Paid'],'failed'=>['فشل الدفع','Failed'],'refunded'=>['مسترد','Refunded'],'cancelled'=>['ملغي','Cancelled'],'canceled'=>['ملغي','Cancelled'],'unpaid'=>['غير مدفوع','Unpaid']];
                    $payKey = strtolower((string)$order->payment_status);
                    $payAr = $payMap[$payKey][0] ?? $order->payment_status;
                    $payEn = $payMap[$payKey][1] ?? $order->payment_status;
                @endphp
                <strong data-i18n-ar="{{ $payAr }}" data-i18n-en="{{ $payEn }}">{{ $payAr }}</strong></div>
            </div>

            @if($isCancelled)
                <div class="trk-cancelled" data-i18n-ar="تم إلغاء هذا الطلب." data-i18n-en="This order has been cancelled.">تم إلغاء هذا الطلب.</div>
            @else
                <div class="trk-steps">
                    @foreach($flow as $i => $key)
                        <div class="trk-step {{ $i <= $index ? 'done' : '' }}"><span class="dot">{{ $i <= $index ? '✓' : ($i+1) }}</span><span data-i18n-ar="{{ $labels[$key] }}" data-i18n-en="{{ $labelsEn[$key] }}">{{ $labels[$key] }}</span></div>
                    @endforeach
                </div>
            @endif

            @php($shipment = $order->shipments->sortByDesc('created_at')->first())
            @if($shipment)
                <div class="trk-shipment">
                    <strong data-i18n-ar="بيانات الشحنة" data-i18n-en="Shipment details">بيانات الشحنة</strong>
                    @if($shipment->carrier)<div><span data-i18n-ar="شركة الشحن:" data-i18n-en="Carrier:">شركة الشحن:</span> <span data-i18n-ar="{{ $shipment->carrier->name_ar }}" data-i18n-en="{{ $shipment->carrier->name_en ?: $shipment->carrier->name_ar }}">{{ $shipment->carrier->name_ar }}</span></div>@endif
                    @if($shipment->tracking_number)<div><span data-i18n-ar="رقم التتبع:" data-i18n-en="Tracking number:">رقم التتبع:</span> {{ $shipment->tracking_number }}</div>@endif
                    @if($shipment->estimated_delivery_at)<div><span data-i18n-ar="التسليم المتوقع:" data-i18n-en="Estimated delivery:">التسليم المتوقع:</span> {{ $shipment->estimated_delivery_at->format('Y-m-d') }}</div>@endif
                    @if($shipment->tracking_url)<a class="trk-btn" style="margin-top:10px" href="{{ $shipment->tracking_url }}" target="_blank" rel="noopener" data-i18n-ar="تتبع لدى شركة الشحن" data-i18n-en="Track with the carrier">تتبع لدى شركة الشحن</a>@endif
                </div>
            @endif

            <a class="trk-btn trk-wa" href="https://api.whatsapp.com/send?phone={{ $wa }}&text={{ $message }}" target="_blank" rel="noopener" data-i18n-ar="الاستفسار عبر واتساب" data-i18n-en="Ask on WhatsApp">الاستفسار عبر واتساب</a>
        </div>
    @endif
</div>
</div>
</section>
@endsection
