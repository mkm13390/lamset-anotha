@if(!empty($sectionSettings['cards']) && count($sectionSettings['cards']))

<style>
.store-sections .fixed-categories{display:flex;flex-direction:column;gap:16px}
.store-sections .fixed-category-card{
    display:flex;align-items:center;gap:20px;
    padding:28px 24px;border-radius:24px;
    background:radial-gradient(120% 140% at 8% 20%, #3a1414 0%, #1a0707 55%, #0d0404 100%);
    border:1px solid rgba(255,255,255,.06);
    text-decoration:none;color:#fff;
}
.store-sections .fixed-category-card .fixed-icon{font-size:64px;line-height:1;flex-shrink:0;filter:drop-shadow(0 6px 14px rgba(0,0,0,.4))}
.store-sections .fixed-image{flex-shrink:0;border-radius:16px;overflow:hidden}
.store-sections .fixed-image img{display:block;width:96px;height:96px;object-fit:cover}
.store-sections .fixed-content{display:flex;flex-direction:column;gap:8px;align-items:flex-start}
.store-sections .fixed-content h3{margin:0;font-size:26px;font-weight:700;color:#fff}
.store-sections .fixed-content p{margin:0;font-size:14px;color:#d8c9c9;font-weight:400}
.store-sections .fixed-btn{
    margin-top:6px;display:inline-block;padding:10px 22px;border-radius:999px;
    background:#b3372c;color:#fff;font-size:14px;font-weight:700;
}
@media (min-width:640px){
    .store-sections .fixed-categories.horizontal{flex-direction:row}
    .store-sections .fixed-categories.horizontal .fixed-category-card{flex:1}
}
</style>

<section class="store-sections">
<h2 data-i18n-ar="أقسام المتجر" data-i18n-en="Store sections" style="position:absolute;width:1px;height:1px;margin:-1px;padding:0;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0">أقسام المتجر</h2>
<div class="fixed-categories {{ $sectionSettings['layout'] ?? 'vertical' }}">

@foreach($sectionSettings['cards'] as $card)

@if(($card['status'] ?? true) == true)

<a class="fixed-category-card" href="{{ $card['url'] ?? '#' }}">

@if(!empty($card['icon']))
<span class="fixed-icon" aria-hidden="true">{{ $card['icon'] }}</span>
@else
<div class="fixed-image">

@if(!empty($card['image_upload']))
<img src="{{ asset($card['image_upload']) }}">

@elseif(!empty($card['image']) && str_starts_with((string) $card['image'], 'images/'))
<img src="{{ asset($card['image']) }}">

@elseif(!empty($card['image']))
<img src="{{ asset('storage/'.$card['image']) }}">

@endif

</div>
@endif

<div class="fixed-content">

<h3>{{ $card['name'] }}</h3>

<p>{{ $card['description'] ?? '' }}</p>

<span class="fixed-btn">
تسوقي الآن
</span>

</div>

</a>

@endif

@endforeach

</div>
</section>

@endif
