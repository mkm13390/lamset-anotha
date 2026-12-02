<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>خيارات الهدية - المتجر</title>
<style>
body{font-family:Tahoma,Arial;background:#0b0b0d;color:#fff;margin:0}
.wrap{max-width:1050px;margin:auto;padding:24px}
button,a,input,textarea{font:inherit}
input,textarea{box-sizing:border-box;width:100%;padding:10px;border:1px solid #444;border-radius:8px;background:#101012;color:#fff}
label{display:block;margin:12px 0}
button,.link{padding:10px 16px;border:1px solid #444;border-radius:8px;background:#151316;color:#fff;cursor:pointer;text-decoration:none}
.primary{background:#e62d2d;border:0}
.card{padding:16px;background:#151316;border:1px solid #3a2025;border-radius:14px;margin:14px 0}
.row{display:flex;gap:14px;align-items:center;flex-wrap:wrap;border-bottom:1px solid #2a2025;padding:12px 0}
.row:last-child{border-bottom:0}
.row .fields{flex:1;min-width:200px}
.thumb{width:56px;height:56px;border-radius:8px;object-fit:cover;background:#2a2025;flex-shrink:0}
.notice{padding:12px;border-radius:10px;background:#143a1e;margin-bottom:14px}
.actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
h2{font-size:18px;margin:26px 0 6px}
</style>
</head><body><main class="wrap">

<h1>خيارات الهدية بصفحة الدفع</h1>
<p>بطاقات هدية جاهزة (صورة) وعبارات جاهزة (نص) تظهر للزبونة لما تحدد "هذا الطلب هدية"، وتقدر تعدّل عليها أو تكتب شي غيرها.</p>

@if(session('success'))<p class="notice">{{ session('success') }}</p>@endif
@if($errors->any())<div class="notice" style="background:#4b1515">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

<form method="POST" action="{{ route('admin.gift-options.update') }}" enctype="multipart/form-data">
@csrf

<h2>بطاقات الهدية (صور)</h2>
<div class="card" id="cards-container">
@foreach($cards as $index => $card)
<div class="row">
<input type="hidden" name="cards[{{ $index }}][id]" value="{{ $card['id'] }}">
<img class="thumb" src="{{ !empty($card['image']) ? asset('storage/'.$card['image']) : '' }}">
<div class="fields">
<label>اسم البطاقة<input type="text" name="cards[{{ $index }}][name]" value="{{ $card['name'] }}" required></label>
<input type="file" name="cards[{{ $index }}][image_upload]" accept="image/jpeg,image/png,image/webp">
<label><input type="checkbox" name="cards[{{ $index }}][remove_image]" value="1" style="width:auto"> إزالة الصورة الحالية</label>
</div>
<label style="width:auto"><input type="checkbox" name="cards[{{ $index }}][status]" value="1" @checked($card['status'] ?? true) style="width:auto"> مفعّلة</label>
<button type="button" onclick="this.closest('.row').remove()">حذف</button>
</div>
@endforeach
</div>
<button type="button" id="add-card">+ إضافة بطاقة هدية</button>

<h2>عبارات جاهزة (نص)</h2>
<div class="card" id="phrases-container">
@foreach($phrases as $index => $phrase)
<div class="row">
<input type="hidden" name="phrases[{{ $index }}][id]" value="{{ $phrase['id'] }}">
<div class="fields">
<label>نص العبارة<input type="text" name="phrases[{{ $index }}][text]" value="{{ $phrase['text'] }}" required maxlength="300"></label>
</div>
<label style="width:auto"><input type="checkbox" name="phrases[{{ $index }}][status]" value="1" @checked($phrase['status'] ?? true) style="width:auto"> مفعّلة</label>
<button type="button" onclick="this.closest('.row').remove()">حذف</button>
</div>
@endforeach
</div>
<button type="button" id="add-phrase">+ إضافة عبارة جاهزة</button>

<div class="actions"><button class="primary" type="submit">حفظ خيارات الهدية</button></div>
</form>

<template id="card-template">
<div class="row">
<input type="hidden" name="cards[__INDEX__][id]" value="">
<img class="thumb" src="">
<div class="fields">
<label>اسم البطاقة<input type="text" name="cards[__INDEX__][name]" required></label>
<input type="file" name="cards[__INDEX__][image_upload]" accept="image/jpeg,image/png,image/webp">
</div>
<label style="width:auto"><input type="checkbox" name="cards[__INDEX__][status]" value="1" checked style="width:auto"> مفعّلة</label>
<button type="button" onclick="this.closest('.row').remove()">حذف</button>
</div>
</template>

<template id="phrase-template">
<div class="row">
<input type="hidden" name="phrases[__INDEX__][id]" value="">
<div class="fields">
<label>نص العبارة<input type="text" name="phrases[__INDEX__][text]" required maxlength="300"></label>
</div>
<label style="width:auto"><input type="checkbox" name="phrases[__INDEX__][status]" value="1" checked style="width:auto"> مفعّلة</label>
<button type="button" onclick="this.closest('.row').remove()">حذف</button>
</div>
</template>

<script>
(() => {
    let cardIndex = {{ count($cards) }};
    let phraseIndex = {{ count($phrases) }};

    document.getElementById('add-card').addEventListener('click', () => {
        const html = document.getElementById('card-template').innerHTML.replaceAll('__INDEX__', cardIndex++);
        const wrap = document.createElement('div');
        wrap.innerHTML = html;
        document.getElementById('cards-container').appendChild(wrap.firstElementChild);
    });

    document.getElementById('add-phrase').addEventListener('click', () => {
        const html = document.getElementById('phrase-template').innerHTML.replaceAll('__INDEX__', phraseIndex++);
        const wrap = document.createElement('div');
        wrap.innerHTML = html;
        document.getElementById('phrases-container').appendChild(wrap.firstElementChild);
    });
})();
</script>
</main></body></html>
