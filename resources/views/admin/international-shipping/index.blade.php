<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>أسعار الشحن الدولي - المتجر</title>
<style>
body{font-family:Tahoma,Arial;background:#0b0b0d;color:#fff;margin:0}
.wrap{max-width:1050px;margin:auto;padding:24px}
button,a,input,textarea{font:inherit}
input,textarea{box-sizing:border-box;width:100%;padding:10px;border:1px solid #444;border-radius:8px;background:#101012;color:#fff}
label{display:block;margin:12px 0;font-size:12px}
button,.link{padding:10px 16px;border:1px solid #444;border-radius:8px;background:#151316;color:#fff;cursor:pointer;text-decoration:none}
.primary{background:#e62d2d;border:0}
.card{padding:16px;background:#151316;border:1px solid #3a2025;border-radius:14px;margin:14px 0}
.row{display:grid;grid-template-columns:1fr 1fr 1fr 1fr auto auto;gap:10px;align-items:end;border-bottom:1px solid #2a2025;padding:12px 0}
.row:last-child{border-bottom:0}
.notice{padding:12px;border-radius:10px;background:#143a1e;margin-bottom:14px}
.actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
@media(max-width:700px){.row{grid-template-columns:1fr}}
</style>
</head><body><main class="wrap">

<h1>أسعار الشحن الدولي (حسب الوزن)</h1>
<p>حددي شرائح الوزن (من - إلى بالكيلوجرام) والسعر لكل شريحة. تظهر هذي الأسعار تلقائيًا لطلبات التوصيل الدولي حسب وزن محتويات السلة.</p>

@if(session('success'))<p class="notice">{{ session('success') }}</p>@endif
@if($errors->any())<div class="notice" style="background:#4b1515">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

<form method="POST" action="{{ route('admin.international-shipping.update') }}">
@csrf
<div class="card" id="rates-container">
@foreach($rates as $index => $rate)
<div class="row">
<input type="hidden" name="rates[{{ $index }}][id]" value="{{ $rate->id }}">
<div><label>الاسم (اختياري)</label><input type="text" name="rates[{{ $index }}][label]" value="{{ $rate->label }}" placeholder="مثال: أقل من 1 كجم"></div>
<div><label>من (كجم)</label><input type="number" step="0.001" min="0" name="rates[{{ $index }}][weight_from]" value="{{ $rate->weight_from }}" required></div>
<div><label>إلى (كجم)</label><input type="number" step="0.001" min="0" name="rates[{{ $index }}][weight_to]" value="{{ $rate->weight_to }}" required></div>
<div><label>السعر (ر.ع)</label><input type="number" step="0.001" min="0" name="rates[{{ $index }}][price]" value="{{ $rate->price }}" required></div>
<label style="width:auto"><input type="checkbox" name="rates[{{ $index }}][is_active]" value="1" @checked($rate->is_active) style="width:auto"> مفعّل</label>
<button type="button" onclick="this.closest('.row').remove()">حذف</button>
</div>
@endforeach
</div>

<button type="button" id="add-rate">+ إضافة شريحة وزن</button>
<div class="actions"><button type="submit" class="primary">حفظ أسعار الشحن الدولي</button></div>
</form>

<template id="rate-template">
<div class="row">
<input type="hidden" name="rates[__INDEX__][id]" value="">
<div><label>الاسم (اختياري)</label><input type="text" name="rates[__INDEX__][label]" placeholder="مثال: أقل من 1 كجم"></div>
<div><label>من (كجم)</label><input type="number" step="0.001" min="0" name="rates[__INDEX__][weight_from]" required></div>
<div><label>إلى (كجم)</label><input type="number" step="0.001" min="0" name="rates[__INDEX__][weight_to]" required></div>
<div><label>السعر (ر.ع)</label><input type="number" step="0.001" min="0" name="rates[__INDEX__][price]" required></div>
<label style="width:auto"><input type="checkbox" name="rates[__INDEX__][is_active]" value="1" checked style="width:auto"> مفعّل</label>
<button type="button" onclick="this.closest('.row').remove()">حذف</button>
</div>
</template>

<script>
(() => {
    const container = document.getElementById('rates-container');
    const addBtn = document.getElementById('add-rate');
    const template = document.getElementById('rate-template');
    let nextIndex = {{ count($rates) }};

    addBtn.addEventListener('click', () => {
        const html = template.innerHTML.replaceAll('__INDEX__', nextIndex++);
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html;
        container.appendChild(wrapper.firstElementChild);
    });
})();
</script>
</main></body></html>
