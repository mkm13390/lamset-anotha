<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>محرر أقسام المتجر</title>
<style>body{font-family:Tahoma,Arial;background:#f5f6f8;color:#20242c;margin:0}.wrap{max-width:1050px;margin:auto;padding:24px}button,a,input,select,textarea{font:inherit}input,textarea,select{box-sizing:border-box;width:100%;padding:10px;border:1px solid #ccd0d5;border-radius:8px}label{display:block;margin:12px 0}button,.link{padding:10px 16px;border:1px solid #ccc;border-radius:8px;background:white;cursor:pointer;color:#222;text-decoration:none}.card{padding:20px;background:white;border:1px solid #ddd;border-radius:14px;margin:16px 0}.fields{display:grid;grid-template-columns:1fr 1fr;gap:0 18px}.actions{display:flex;flex-wrap:wrap;gap:8px}.drag{cursor:grab}.primary{background:#242424;color:white}.notice{padding:14px;background:#e9f5ee}.error{background:#ffe4e4;padding:12px}.preview{max-width:180px;max-height:100px;object-fit:cover}.dragging{opacity:.5}@media(max-width:600px){.fields{grid-template-columns:1fr}}</style><style>
body{font-family:Tahoma,Arial;background:#0b0b0d;color:#fff;margin:0}.wrap{max-width:1200px;margin:auto;padding:28px}
button,.link,input,select,textarea{font:inherit}.link,button{border-radius:10px;padding:11px 18px;cursor:pointer}
.card{background:#151316;border:1px solid #3a2025;border-radius:16px;padding:18px;margin:14px 0}
.fields{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}label{display:block}
input,textarea,select{width:100%;box-sizing:border-box;background:#101012;color:#fff;border:1px solid #444;padding:12px;border-radius:10px}
.actions{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}.primary{background:#e62d2d;color:#fff;border:0}
.drag{cursor:grab}.preview{width:160px;height:100px;object-fit:cover;border-radius:12px;margin-top:12px}
.notice{background:#14351e;padding:12px;border-radius:10px}.error{background:#4b1515;padding:12px;border-radius:10px}
.dragging{opacity:.45}
@media(max-width:700px){.fields{grid-template-columns:1fr}}
</style></head><body><main class="wrap">
<h1>محرر أقسام المتجر</h1><a class="link" href="{{ route('admin.settings.index') }}">إعدادات المتجر</a>
<p>اسحبي البطاقة من مقبض الترتيب أو استخدمي أزرار أعلى وأسفل، ثم احفظي التغييرات.</p>
@if(session('success'))<p class="notice" role="status">{{ session('success') }}</p>@endif
@if($errors->any())<div class="error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach<p>أعيدي اختيار الصور بعد تصحيح المدخلات.</p></div>@endif
<form method="post" enctype="multipart/form-data" action="{{ route('admin.sections.update') }}" id="section-form">@csrf
<label>تخطيط الأقسام<select name="layout">@foreach(['grid'=>'شبكة','vertical'=>'عمودي','horizontal'=>'أفقي (بطاقات عريضة)','mixed'=>'أحجام مختلفة'] as $value=>$label)<option value="{{ $value }}" @selected(old('layout',$settings['layout'])===$value)>{{ $label }}</option>@endforeach</select></label>
<div id="section-cards">
@foreach(old('cards',$settings['cards']) as $card)
@include('admin.sections.card', ['card'=>$card, 'index'=>$loop->index])
@endforeach
</div><div class="actions"><button type="button" id="add-section">إضافة قسم</button><button class="primary" type="submit">حفظ الأقسام</button></div>
</form>
<template id="section-template">@include('admin.sections.card', ['card'=>['id'=>'','name'=>'','description'=>'','url'=>'/products','size'=>'medium','icon'=>'','image'=>null], 'index'=>0])</template>
<script src="{{ asset('js/section-builder.js') }}?v=2"></script></main></body></html>
