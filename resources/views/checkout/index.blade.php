@extends('layouts.store')
@section('title', 'إتمام الطلب | لمسة أنوثة')
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<style>
.map-field{grid-column:1/-1}
.map-field .map-label-row{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:8px}
.map-locate-btn{border:1px solid var(--sf-border);background:var(--sf-bg);color:var(--sf-text);border-radius:999px;padding:6px 14px;font-size:12px;cursor:pointer;white-space:nowrap}
.map-locate-btn:hover{border-color:#d59ca2}
#delivery-map{width:100%;height:260px;border-radius:12px;border:1px solid var(--sf-border);z-index:1}
.map-hint{font-size:11px;color:var(--sf-muted);margin-top:6px}
.map-coords{font-size:11px;color:var(--sf-muted);margin-top:4px}
.checkout-page{padding:34px 0 70px}.checkout-head{display:flex;justify-content:space-between;align-items:end;gap:14px;margin-bottom:18px}.checkout-head h1{margin:0;font-size:34px}.checkout-head p{color:var(--sf-muted);margin:5px 0 0}.checkout-layout{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(320px,.7fr);gap:22px}.panel{background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:18px;padding:20px}.section-title{font-size:18px;margin:0 0 17px;padding-bottom:12px;border-bottom:1px solid var(--sf-border)}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px}.field.full{grid-column:1/-1}.field label{display:block;font-size:12px;font-weight:700;margin-bottom:6px}.field input,.field select,.field textarea{width:100%;border:1px solid var(--sf-border);border-radius:10px;background:var(--sf-bg);color:var(--sf-text);padding:0 12px}.field input,.field select{height:45px}.field textarea{min-height:92px;padding-top:11px;resize:vertical}.field-error{display:block;color:#bd2f38;font-size:11px;margin-top:5px}.required{color:#a23737}.choice-grid{display:grid;grid-template-columns:1fr 1fr;gap:9px}.choice{display:flex;gap:9px;border:1px solid var(--sf-border);border-radius:12px;padding:12px;cursor:pointer;background:var(--sf-bg)}.choice:has(input:checked){border-color:#d59ca2;box-shadow:0 0 0 2px rgba(226,27,35,.08)}.choice input{margin-top:4px}.choice strong{display:block;font-size:13px}.choice span{display:block;font-size:11px;color:var(--sf-muted);margin-top:3px}.saved-address{margin-bottom:16px}.saved-address select{width:100%;height:46px;border:1px solid var(--sf-border);border-radius:11px;padding:0 12px;background:var(--sf-bg);color:var(--sf-text)}.gift-box{margin-top:14px}
.gift-card-grid{display:flex;flex-wrap:wrap;gap:8px;margin:6px 0 14px}
.gift-card-option{display:flex;flex-direction:column;align-items:center;gap:4px;width:72px;padding:6px;border:2px solid var(--sf-border);border-radius:10px;background:var(--sf-bg);cursor:pointer;font-size:10px;color:var(--sf-text)}
.gift-card-option img{width:100%;height:50px;object-fit:cover;border-radius:6px}
.gift-card-option.selected{border-color:#c0392b;box-shadow:0 0 0 2px rgba(192,57,43,.12)}
.gift-phrase-chips{display:flex;flex-wrap:wrap;gap:6px;margin:6px 0 10px}
.gift-phrase-chip{border:1px solid var(--sf-border);background:var(--sf-bg);color:var(--sf-text);border-radius:999px;padding:6px 12px;font-size:11px;cursor:pointer}
.gift-phrase-chip:hover{border-color:#d59ca2}.gift-message[hidden],.shipping-fields[hidden]{display:none}.order-summary{position:sticky;top:145px;height:max-content}.checkout-item{display:grid;grid-template-columns:58px 1fr auto;gap:10px;align-items:center;padding:10px 0;border-bottom:1px solid var(--sf-border)}.checkout-item:last-child{border-bottom:0}.checkout-item .img{width:58px;height:64px;border-radius:9px;background:var(--sf-surface-2);overflow:hidden;display:grid;place-items:center}.checkout-item img{width:100%;height:100%;object-fit:cover}.checkout-item h3{font-size:12px;margin:0}.checkout-item .meta{font-size:10px;color:var(--sf-muted)}.sum-line{display:flex;justify-content:space-between;gap:10px;padding:9px 0;color:var(--sf-muted)}.sum-line strong{color:var(--sf-text)}.sum-discount strong{color:#16814b}.sum-total{border-top:1px solid var(--sf-border);font-size:17px;padding-top:14px;margin-top:7px}.shipping-note{font-size:11px;color:var(--sf-muted);line-height:1.7}.place-order{width:100%;margin-top:15px}.place-order:disabled{opacity:.65;cursor:wait}.secure{text-align:center;font-size:11px;color:var(--sf-muted);margin-top:10px}.checkout-alert{padding:12px;border-radius:11px;background:#fff1f1;color:#922d33;margin-bottom:14px}@media(max-width:850px){.checkout-layout{grid-template-columns:1fr}.order-summary{position:static}}@media(max-width:620px){.checkout-head{align-items:start;flex-direction:column}.form-grid,.choice-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.panel{padding:16px}}
</style>
@endpush
@section('content')
@php
    $items = $cartItems ?? [];
    $addressPayload = ($addresses ?? collect())->map(fn ($address) => [
        'id' => $address->id, 'full_name' => $address->full_name, 'phone' => $address->phone,
        'governorate' => $address->governorate, 'wilayat' => $address->wilayat,
        'details' => collect([$address->area, $address->street, $address->building, $address->house_number, $address->address_details])->filter()->implode('، '),
    ])->values()->all();
@endphp
<section class="checkout-page"><div class="sf-container">
    <div class="checkout-head"><div><h1>إتمام الطلب</h1><p>راجعي البيانات، وسيُحسب الشحن تلقائيًا حسب العنوان.</p></div><a class="sf-button sf-button--secondary" href="{{ route('cart.index') }}">تعديل السلة</a></div>
    @if(count($items))
    <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">@csrf<input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
    <div class="checkout-layout"><div>
        @if($errors->has('checkout'))<div class="checkout-alert">{{ $errors->first('checkout') }}</div>@endif
        <section class="panel"><h2 class="section-title">بيانات التوصيل</h2>
            @auth @if(($addresses ?? collect())->isNotEmpty())
            <div class="saved-address field"><label for="saved-address">استخدام عنوان محفوظ</label><select id="saved-address" name="customer_address_id"><option value="">إدخال عنوان آخر</option>@foreach($addresses as $saved)<option value="{{ $saved->id }}" @selected((string)old('customer_address_id', $defaultAddress?->id) === (string)$saved->id)>{{ $saved->label ?: 'عنواني' }} — {{ $saved->governorate }}، {{ $saved->wilayat }}</option>@endforeach</select>@error('customer_address_id')<small class="field-error">{{ $message }}</small>@enderror</div>
            @endif @endauth
            <div class="form-grid">
                <div class="field"><label>الاسم الأول <span class="required">*</span></label><input name="first_name" value="{{ old('first_name', auth()->user()?->name) }}" autocomplete="given-name" required>@error('first_name')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="field"><label>اسم العائلة <span class="required">*</span></label><input name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required>@error('last_name')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="field"><label>رقم الهاتف العُماني <span class="required">*</span></label><input name="phone" type="tel" inputmode="numeric" maxlength="12" value="{{ old('phone', auth()->user()?->phone) }}" placeholder="مثال: 91234567" autocomplete="tel" required>@error('phone')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="field"><label>البريد الإلكتروني</label><input name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email">@error('email')<small class="field-error">{{ $message }}</small>@enderror</div>
            </div>
            <div class="form-grid shipping-fields" id="shipping-fields">
                <div class="field oman-field"><label>المحافظة <span class="required">*</span></label><select name="governorate" id="governorate"><option value="">اختاري المحافظة</option>@foreach(['مسقط','ظفار','مسندم','البريمي','الداخلية','شمال الباطنة','جنوب الباطنة','شمال الشرقية','جنوب الشرقية','الظاهرة','الوسطى'] as $gov)<option value="{{ $gov }}" @selected(old('governorate', $defaultAddress?->governorate) === $gov)>{{ $gov }}</option>@endforeach</select>@error('governorate')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="field oman-field"><label>الولاية <span class="required">*</span></label><select name="wilayat" id="wilayat" data-selected="{{ old('wilayat', $defaultAddress?->wilayat) }}"><option value="">اختاري المحافظة أولاً</option></select>@error('wilayat')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="field full"><label>العنوان التفصيلي <span class="required">*</span></label><textarea name="address" id="address" placeholder="المنطقة، رقم المنزل، أقرب معلم (أو العنوان الدولي الكامل لو كان التوصيل خارج عُمان)...">{{ old('address') }}</textarea>@error('address')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="field full map-field">
                    <div class="map-label-row">
                        <label style="margin:0">تحديد الموقع على الخريطة (اختياري، يساعد مندوب التوصيل)</label>
                        <button type="button" class="map-locate-btn" id="locate-me">📍 استخدام موقعي الحالي</button>
                    </div>
                    <div id="delivery-map"></div>
                    <div class="map-hint">حركي الدبوس لموقعك بالضبط. هذا يضاف لعنوانك النصي، ما يستبدله.</div>
                    <div class="map-coords" id="map-coords"></div>
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                </div>
            </div>
            <div class="field full" style="margin-top:13px"><label>ملاحظات الطلب</label><textarea name="notes" placeholder="أي ملاحظات خاصة بالتوصيل أو الطلب">{{ old('notes') }}</textarea></div>
        </section>
        <section class="panel" style="margin-top:14px"><h2 class="section-title">طريقة الاستلام</h2><div class="choice-grid"><label class="choice"><input type="radio" name="delivery" value="office" @checked(old('delivery','office') === 'office')><div><strong>مكتب التوصيل</strong><span>استلام من أقرب مكتب — 1.000 ر.ع</span></div></label><label class="choice"><input type="radio" name="delivery" value="courier" @checked(old('delivery') === 'courier')><div><strong>مندوب للمنزل</strong><span>توصيل لباب المنزل — 2.000 ر.ع</span></div></label><label class="choice"><input type="radio" name="delivery" value="pickup" @checked(old('delivery') === 'pickup')><div><strong>استلام من المتجر</strong><span>بدون رسوم شحن.</span></div></label><label class="choice" id="international-choice" hidden><input type="radio" name="delivery" value="international" @checked(old('delivery') === 'international')><div><strong>توصيل دولي (خارج عُمان)</strong><span>تُحسب الرسوم حسب وزن الطلب.</span></div></label></div></section>
        <section class="panel" style="margin-top:14px"><h2 class="section-title">طريقة الدفع</h2><div class="choice-grid"><label class="choice"><input type="radio" name="payment" value="cod" @checked(old('payment','cod') === 'cod')><div><strong>الدفع عند الاستلام</strong><span>قد تطبق رسوم تحصيل حسب شركة الشحن.</span></div></label><label class="choice"><input type="radio" name="payment" value="transfer" @checked(old('payment') === 'transfer')><div><strong>تحويل بنكي</strong><span>يُؤكد الطلب بعد مراجعة التحويل.</span></div></label>@if($thawaniAvailable ?? false)<label class="choice"><input type="radio" name="payment" value="thawani" @checked(old('payment') === 'thawani')><div><strong>الدفع الإلكتروني عبر ثواني</strong><span>بطاقات الدفع والمحفظة عبر صفحة ثواني الآمنة.</span></div></label>@endif @if($bankMuscatAvailable ?? false)<label class="choice"><input type="radio" name="payment" value="bank_muscat" @checked(old('payment') === 'bank_muscat')><div><strong>الدفع الإلكتروني عبر بنك مسقط</strong><span>الدفع الآمن بالبطاقة عبر بوابة بنك مسقط.</span></div></label>@endif</div>@if(($thawaniAvailable ?? false) || ($bankMuscatAvailable ?? false))<p class="secure" style="text-align:start">🔒 لا يطلب المتجر أو يخزّن رقم البطاقة؛ تتم عملية الدفع عبر صفحة البنك الآمنة.</p>@endif
@if(config('bank_transfer.enabled'))
<div id="bank-transfer-info" hidden style="margin-top:14px">
    @include('partials.bank-transfer-box')
    <p style="margin:8px 0 0;font-size:.9em;opacity:.8">سنرسل لكِ بيانات التحويل مع رقم الطلب والمبلغ على بريدك الإلكتروني بعد إتمام الطلب، لذا البريد الإلكتروني مطلوب عند اختيار التحويل البنكي.</p>
</div>
<script>
(function(){var box=document.getElementById('bank-transfer-info');if(!box)return;var form=box.closest('form');if(!form)return;var email=form.querySelector('[name="email"]');function sync(){var r=form.querySelector('[name="payment"]:checked');var on=!!r&&r.value==='transfer';box.hidden=!on;if(email){email.required=on;}}form.addEventListener('change',sync);sync();})();
</script>
@endif
<div class="gift-box"><label class="choice"><input type="checkbox" name="is_gift" value="1" id="is-gift" @checked(old('is_gift'))><div><strong>هذا الطلب هدية 🎁</strong><span>أضيفي رسالة قصيرة تُرفق مع الطلب.</span></div></label><div class="field gift-message" id="gift-message" hidden style="margin-top:10px">
@if(count($giftCards ?? []))
<label>اختاري بطاقة الهدية (اختياري)</label>
<input type="hidden" name="gift_card_id" id="gift-card-id" value="{{ old('gift_card_id') }}">
<div class="gift-card-grid">
@foreach($giftCards as $card)
<button type="button" class="gift-card-option" data-card-id="{{ $card['id'] }}">
@if(!empty($card['image']))<img src="{{ asset('storage/'.$card['image']) }}" alt="{{ $card['name'] }}">@endif
<span>{{ $card['name'] }}</span>
</button>
@endforeach
</div>
@endif
<label>رسالة الهدية</label>
@if(count($giftPhrases ?? []))
<div class="gift-phrase-chips">
@foreach($giftPhrases as $phrase)
<button type="button" class="gift-phrase-chip" data-text="{{ $phrase['text'] }}">{{ \Illuminate\Support\Str::limit($phrase['text'], 28) }}</button>
@endforeach
</div>
@endif
<textarea name="gift_message" id="gift-message-text" maxlength="1000">{{ old('gift_message') }}</textarea>
</div></div></section>
    </div>
    <aside class="panel order-summary"><h2 class="section-title">ملخص طلبك</h2>
        @foreach($items as $item) @php $qty=(int)($item['quantity']??1);$price=(float)($item['price']??0);$lineTotal=$qty*$price;$imagePath=null;if(!empty($item['image'])){$imagePath=str_starts_with($item['image'],'http')?$item['image']:asset('storage/'.ltrim($item['image'],'/'));} @endphp
        <div class="checkout-item"><div class="img">@if($imagePath)<img src="{{ $imagePath }}" alt="{{ $item['name_ar'] ?? 'منتج' }}" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">@else 👜 @endif</div><div><h3>{{ $item['name_ar'] ?? 'منتج' }}</h3><div class="meta">الكمية: {{ $qty }} @if(!empty($item['size'])) · مقاس {{ $item['size'] }} @endif @if(!empty($item['color_name_ar'])) · {{ $item['color_name_ar'] }} @endif</div></div><strong>{{ number_format($lineTotal,3) }}</strong></div>@endforeach
        <div class="sum-line" style="margin-top:9px"><span>المجموع</span><strong>{{ number_format((float)$subtotal,3) }} <x-omr-symbol /></strong></div>
        @if((float)$discountAmount>0)<div class="sum-line sum-discount"><span>الخصم @if($coupon)({{ $coupon->code }})@endif</span><strong>− {{ number_format((float)$discountAmount,3) }} <x-omr-symbol /></strong></div>@endif
        <div class="sum-line"><span>الشحن</span><strong id="sum-shipping">{{ number_format((float)$shippingFee,3) }} <x-omr-symbol /></strong></div><div class="shipping-note" id="shipping-note">{{ $initialQuote['label'] }}@if($initialQuote['estimated_days']) · {{ $initialQuote['estimated_days'] }} أيام@endif</div><div class="sum-line sum-total"><span>الإجمالي</span><strong id="sum-total">{{ number_format((float)$total,3) }} <x-omr-symbol /></strong></div><button class="sf-button sf-button--primary place-order" id="place-order" type="submit">تأكيد الطلب</button><div class="secure">🔒 حماية من تكرار الطلب · مراجعة المخزون والأسعار قبل الحفظ</div>
    </aside></div></form>
    @else <div class="panel sf-empty"><div class="sf-empty__icon">🛍</div><strong>لا توجد منتجات لإتمام الطلب.</strong><br><br><a class="sf-button sf-button--primary" href="{{ route('products.index') }}">العودة للمنتجات</a></div> @endif
</div></section>
@endsection
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(() => {
    const wilayatsByGovernorate = {
        'مسقط': ['مسقط', 'مطرح', 'بوشر', 'السيب', 'العامرات', 'قريات'],
        'ظفار': ['صلالة', 'طاقة', 'مرباط', 'سدح', 'شليم وجزر الحلانيات', 'رخيوت', 'ثمريت', 'ضلكوت', 'المزيونة', 'مقشن'],
        'مسندم': ['خصب', 'بخا', 'دبا البيعة', 'مدحاء'],
        'البريمي': ['البريمي', 'السنينة', 'محضة'],
        'الداخلية': ['نزوى', 'بهلاء', 'منح', 'الحمراء', 'أدم', 'إزكي', 'سمائل', 'بدبد'],
        'شمال الباطنة': ['صحار', 'صحم', 'الخابورة', 'لوى', 'شناص', 'السويق'],
        'جنوب الباطنة': ['الرستاق', 'العوابي', 'نخل', 'وادي المعاول', 'بركاء', 'المصنعة'],
        'شمال الشرقية': ['إبراء', 'بدية', 'المضيبي', 'القابل', 'وادي بني خالد', 'دماء والطائيين'],
        'جنوب الشرقية': ['صور', 'جعلان بني بو علي', 'جعلان بني بو حسن', 'الكامل والوافي', 'مصيرة'],
        'الظاهرة': ['عبري', 'ينقل', 'ضنك'],
        'الوسطى': ['الدقم', 'هيما', 'محوت', 'الجازر']
    };

    const governorateSelect = document.getElementById('governorate');
    const wilayatSelect = document.getElementById('wilayat');
    if (!governorateSelect || !wilayatSelect) return;

    function populateWilayat(preserveSelected) {
        const list = wilayatsByGovernorate[governorateSelect.value] || [];
        const wanted = preserveSelected ?? wilayatSelect.value;
        wilayatSelect.innerHTML = '';

        if (!list.length) {
            wilayatSelect.appendChild(new Option('اختاري المحافظة أولاً', ''));
            return;
        }

        wilayatSelect.appendChild(new Option('اختاري الولاية', ''));
        list.forEach(name => wilayatSelect.appendChild(new Option(name, name)));
        if (wanted && list.includes(wanted)) wilayatSelect.value = wanted;
    }

    governorateSelect.addEventListener('change', () => populateWilayat(null));
    populateWilayat(wilayatSelect.dataset.selected || '');
    window.populateWilayat = populateWilayat;
})();
</script>
<script>
(()=>{
    const mapEl = document.getElementById('delivery-map');
    if (!mapEl || typeof L === 'undefined') return;

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const coordsLabel = document.getElementById('map-coords');
    const locateBtn = document.getElementById('locate-me');

    // Default view: Muscat, Oman
    const defaultLat = 23.5880, defaultLng = 58.3829;
    const startLat = parseFloat(latInput.value) || defaultLat;
    const startLng = parseFloat(lngInput.value) || defaultLng;

    const map = L.map(mapEl).setView([startLat, startLng], latInput.value ? 15 : 7);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const marker = L.marker([startLat, startLng], {draggable: true}).addTo(map);

    function updateCoords(lat, lng) {
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
        coordsLabel.textContent = `الإحداثيات المحددة: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
    }

    marker.on('dragend', () => {
        const pos = marker.getLatLng();
        updateCoords(pos.lat, pos.lng);
    });

    map.on('click', (e) => {
        marker.setLatLng(e.latlng);
        updateCoords(e.latlng.lat, e.latlng.lng);
    });

    if (latInput.value && lngInput.value) {
        updateCoords(startLat, startLng);
    }

    locateBtn.addEventListener('click', () => {
        if (!navigator.geolocation) {
            alert('المتصفح ما يدعم تحديد الموقع.');
            return;
        }
        locateBtn.textContent = 'جارٍ التحديد...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const { latitude, longitude } = pos.coords;
                map.setView([latitude, longitude], 16);
                marker.setLatLng([latitude, longitude]);
                updateCoords(latitude, longitude);
                locateBtn.textContent = '📍 استخدام موقعي الحالي';
            },
            () => {
                alert('ما قدرنا نوصل لموقعك. تأكدي من السماح بالوصول للموقع.');
                locateBtn.textContent = '📍 استخدام موقعي الحالي';
            }
        );
    });

    window.deliveryMap = map;
    setTimeout(() => map.invalidateSize(), 300);
})();
</script>
<script>
(()=>{const form=document.getElementById('checkout-form');if(!form)return;const addresses={!! json_encode($addressPayload,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!};const saved=document.getElementById('saved-address');const fields={phone:form.elements.phone,governorate:form.elements.governorate,wilayat:form.elements.wilayat,address:form.elements.address};const shippingFields=document.getElementById('shipping-fields'),gift=document.getElementById('is-gift'),giftMessage=document.getElementById('gift-message'),button=document.getElementById('place-order');let timer,quoteReady=false;const money=v=>`${Number(v||0).toFixed(3)} OMR`;const needsQuote=()=>['office','courier','international'].includes(form.elements.delivery.value);const updateButton=()=>{const blocked=needsQuote()&&!quoteReady;button.disabled=blocked;button.textContent=blocked?(form.elements.delivery.value==='international'?'يرجى مراجعة وزن الطلب أو التواصل معنا':'اختاري عنوانًا تتوفر له خدمة الشحن'):'تأكيد الطلب'};const quote=()=>{clearTimeout(timer);quoteReady=!needsQuote();updateButton();timer=setTimeout(async()=>{const payload={delivery:form.elements.delivery.value,payment:form.elements.payment.value,governorate:fields.governorate.disabled?'':fields.governorate.value,wilayat:fields.wilayat.disabled?'':fields.wilayat.value};try{const response=await fetch(@json(route('checkout.quote')),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify(payload)});if(!response.ok)return;const data=await response.json();quoteReady=!needsQuote()||data.configured===true;document.getElementById('sum-shipping').textContent=money(data.fee);document.getElementById('sum-total').textContent=money(data.total);document.getElementById('shipping-note').textContent=data.label+(data.estimated_days?` · ${data.estimated_days} أيام`:'');updateButton()}catch(e){quoteReady=false;updateButton()}},300)};const omanFields=document.querySelectorAll('.oman-field');const toggleDelivery=()=>{const delivery=form.elements.delivery.value;const pickup=delivery==='pickup';const international=delivery==='international';shippingFields.hidden=pickup;omanFields.forEach(el=>el.hidden=pickup||international);fields.governorate.required=!pickup&&!international;fields.governorate.disabled=pickup||international;fields.wilayat.required=!pickup&&!international;fields.wilayat.disabled=pickup||international;fields.address.required=!pickup;fields.address.disabled=pickup;if(!pickup&&window.deliveryMap){setTimeout(()=>window.deliveryMap.invalidateSize(),50)}quote()};const toggleGift=()=>{giftMessage.hidden=!gift.checked};
document.querySelectorAll('.gift-card-option').forEach(btn=>{
    btn.addEventListener('click',()=>{
        const already=btn.classList.contains('selected');
        document.querySelectorAll('.gift-card-option').forEach(b=>b.classList.remove('selected'));
        const hidden=document.getElementById('gift-card-id');
        if(already){hidden.value=''}else{btn.classList.add('selected');hidden.value=btn.dataset.cardId}
    });
});
document.querySelectorAll('.gift-phrase-chip').forEach(chip=>{
    chip.addEventListener('click',()=>{
        const textarea=document.getElementById('gift-message-text');
        const text=chip.dataset.text;
        textarea.value=textarea.value.trim()?`${textarea.value.trim()}\n${text}`:text;
        textarea.focus();
    });
});if(saved)saved.addEventListener('change',()=>{const selected=addresses.find(item=>String(item.id)===saved.value);if(!selected)return;const names=String(selected.full_name||'').trim().split(/\s+/);form.elements.first_name.value=names.shift()||'';form.elements.last_name.value=names.join(' ');fields.phone.value=selected.phone||'';fields.governorate.value=selected.governorate||'';if(window.populateWilayat)window.populateWilayat(selected.wilayat||'');else fields.wilayat.value=selected.wilayat||'';fields.address.value=selected.details||'';quote()});form.querySelectorAll('[name="delivery"],[name="payment"]').forEach(input=>input.addEventListener('change',toggleDelivery));fields.governorate.addEventListener('change',quote);fields.wilayat.addEventListener('input',quote);fields.wilayat.addEventListener('change',quote);gift.addEventListener('change',toggleGift);form.addEventListener('submit',e=>{if(needsQuote()&&!quoteReady){e.preventDefault();return}button.disabled=true;button.textContent='جارٍ إنشاء الطلب...'});toggleDelivery();toggleGift();if(saved&&saved.value)saved.dispatchEvent(new Event('change'));{const preselected=document.getElementById('gift-card-id')?.value;if(preselected){const match=document.querySelector(`.gift-card-option[data-card-id="${preselected}"]`);if(match)match.classList.add('selected')}}

const intlChoice=document.getElementById('international-choice');
const intlRadio=intlChoice?.querySelector('input[name="delivery"]');
function syncInternationalVisibility(){
    const codeEl=document.querySelector('[data-current-currency-code]');
    const isOman=!codeEl||codeEl.textContent.trim()==='ر.ع';
    if(intlChoice)intlChoice.hidden=isOman;
    if(isOman&&intlRadio?.checked){form.elements.delivery.value='standard';toggleDelivery()}
}
document.querySelectorAll('[data-currency-select]').forEach(btn=>{
    btn.addEventListener('click',()=>setTimeout(syncInternationalVisibility,50));
});
syncInternationalVisibility();
})();
</script>
@endpush
