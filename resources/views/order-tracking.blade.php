<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>تتبع الطلب | لمسة أنوثة</title>
<style>
:root{--red:#e21b23;--bg:#fff7f9;--card:#fff;--text:#3f3035;--muted:#806c73;--border:#ecd9df}*{box-sizing:border-box}body{margin:0;font-family:Tahoma,Arial,sans-serif;background:var(--bg);color:var(--text)}.wrap{width:min(760px,92%);margin:35px auto 70px}.top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px}.top a{color:inherit;text-decoration:none}.card{background:var(--card);border:1px solid var(--border);border-radius:18px;padding:20px;box-shadow:0 12px 38px rgba(80,45,55,.08)}h1{margin:0 0 5px}.muted{color:var(--muted)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.field label{display:block;font-size:13px;margin-bottom:6px}.field input{width:100%;height:46px;border:1px solid var(--border);border-radius:11px;padding:0 12px;background:#fff}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:10px 18px;border:0;border-radius:11px;background:var(--red);color:#fff;text-decoration:none;cursor:pointer;font-weight:700}.error{margin-bottom:14px;padding:12px;border-radius:10px;background:#fff0f0;color:#8f2525}.result{margin-top:18px}.summary{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:18px}.mini{padding:13px;border:1px solid var(--border);border-radius:12px;background:#fff}.mini strong{display:block;margin-top:4px}.steps{display:grid;gap:9px}.step{display:flex;align-items:center;gap:10px;padding:11px;border:1px solid var(--border);border-radius:11px;color:var(--muted)}.step .dot{width:24px;height:24px;border-radius:50%;display:grid;place-items:center;background:#eee}.step.done{color:var(--text);border-color:#d9b9c4}.step.done .dot{background:var(--red);color:#fff}.cancelled{padding:12px;border-radius:10px;background:#fff0f0;color:#8f2525;font-weight:700}.shipment{margin-top:16px;padding:14px;border:1px solid var(--border);border-radius:12px}.shipment div{margin-top:5px}.wa{margin-top:15px;background:#25D366}@media(max-width:600px){.grid,.summary{grid-template-columns:1fr}}</style>
@include('partials.national-day-theme')
</head>
<body>
<div class="wrap">
    <div class="top"><div><h1>تتبع الطلب</h1><div class="muted">أدخل رقم الطلب ورقم الهاتف المستخدم عند الطلب.</div></div><a href="{{ url('/') }}">العودة للمتجر</a></div>

    @if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif

    <form class="card" method="POST" action="{{ route('orders.public.track.submit') }}">
        @csrf
        <div class="grid">
            <div class="field"><label>رقم الطلب</label><input name="order_number" value="{{ old('order_number') }}" placeholder="LA-..." required></div>
            <div class="field"><label>رقم الهاتف</label><input name="phone" value="{{ old('phone') }}" inputmode="tel" required></div>
        </div>
        <button class="btn" type="submit" style="margin-top:14px">تتبع الآن</button>
    </form>

    @if($order)
        @php
            $status = strtolower((string)$order->status);
            $flow = ['pending','confirmed','processing','ready','shipped','delivered'];
            $labels = ['pending'=>'تم استلام الطلب','confirmed'=>'تم تأكيد الطلب','processing'=>'جاري التجهيز','ready'=>'جاهز للشحن','shipped'=>'تم الشحن','delivered'=>'تم التسليم'];
            $index = array_search($status,$flow,true);
            if($index === false){$index = 0;}
            $isCancelled = in_array($status,['cancelled','canceled'],true);
            $wa = preg_replace('/\D+/','',config('storefront.brand.whatsapp','96895426555'));
            $message = urlencode('مرحبا، أريد الاستفسار عن الطلب '.$order->order_number);
        @endphp
        <div class="card result">
            <div class="summary">
                <div class="mini"><span class="muted">رقم الطلب</span><strong>#{{ $order->order_number }}</strong></div>
                <div class="mini"><span class="muted">الإجمالي</span><strong>{{ number_format((float)$order->total,3) }} ر.ع</strong></div>
                <div class="mini"><span class="muted">حالة الدفع</span><strong>{{ $order->payment_status }}</strong></div>
            </div>

            @if($isCancelled)
                <div class="cancelled">تم إلغاء هذا الطلب.</div>
            @else
                <div class="steps">
                    @foreach($flow as $i => $key)
                        <div class="step {{ $i <= $index ? 'done' : '' }}"><span class="dot">{{ $i <= $index ? '✓' : ($i+1) }}</span><span>{{ $labels[$key] }}</span></div>
                    @endforeach
                </div>
            @endif

            @php($shipment = $order->shipments->sortByDesc('created_at')->first())
            @if($shipment)
                <div class="shipment">
                    <strong>بيانات الشحنة</strong>
                    @if($shipment->carrier)<div>شركة الشحن: {{ $shipment->carrier->name_ar }}</div>@endif
                    @if($shipment->tracking_number)<div>رقم التتبع: {{ $shipment->tracking_number }}</div>@endif
                    @if($shipment->estimated_delivery_at)<div>التسليم المتوقع: {{ $shipment->estimated_delivery_at->format('Y-m-d') }}</div>@endif
                    @if($shipment->tracking_url)<a class="btn" style="margin-top:10px" href="{{ $shipment->tracking_url }}" target="_blank" rel="noopener">تتبع لدى شركة الشحن</a>@endif
                </div>
            @endif

            <a class="btn wa" href="https://api.whatsapp.com/send?phone={{ $wa }}&text={{ $message }}" target="_blank" rel="noopener">الاستفسار عبر واتساب</a>
        </div>
    @endif
</div>
</body>
</html>
