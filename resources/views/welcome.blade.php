@extends('layouts.store')

@section('title', 'لمسة أنوثة | حقائب وأحذية وإكسسوارات')
@section('meta_description', 'تسوقي أحدث الحقائب والأحذية والإكسسوارات من لمسة أنوثة.')

@push('styles')
<style>
.home-hero{padding:52px 0 30px}
.hero-box{min-height:430px;border-radius:28px;background:linear-gradient(135deg,#efe8e1,#f8f5f1);display:grid;grid-template-columns:1.05fr .95fr;overflow:hidden;border:1px solid var(--sf-border)}
html[data-theme="dark"] .hero-box{background:linear-gradient(135deg,#25211f,#1d1d1d)}
.hero-copy{padding:58px;display:flex;flex-direction:column;justify-content:center}
.hero-kicker{font-size:13px;color:var(--sf-muted);margin-bottom:10px}
.hero-copy h1{font-size:clamp(34px,5vw,68px);line-height:1.12;margin:0 0 18px}
.hero-copy p{max-width:560px;color:var(--sf-muted);font-size:16px;margin:0 0 26px}
.hero-actions{display:flex;gap:10px;flex-wrap:wrap}
.hero-visual{display:grid;place-items:center;min-height:360px;background:radial-gradient(circle at center,rgba(255,255,255,.65),transparent 60%)}
.hero-visual span{font-size:130px;filter:drop-shadow(0 15px 20px rgba(0,0,0,.08))}.hero-visual img{width:100%;height:100%;max-height:430px;object-fit:cover;border-radius:0 0 0 28px}
.section{padding:34px 0}
.section-head{display:flex;justify-content:space-between;align-items:end;gap:18px;margin-bottom:18px}
.section-head h2{margin:0;font-size:28px}.section-head p{margin:4px 0 0;color:var(--sf-muted)}
.category-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:12px}
.category-card{background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:18px;padding:22px 14px;text-align:center;min-height:118px;display:flex;flex-direction:column;justify-content:center;gap:8px}
.category-card span{font-size:30px}.category-card small{color:var(--sf-muted)}
.product-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.product-card{background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:18px;overflow:hidden}
.product-image{position:relative;aspect-ratio:1/1;background:var(--sf-surface-2);display:grid;place-items:center;overflow:hidden}
.product-image img{width:100%;height:100%;object-fit:cover}.product-image span{font-size:58px}
.card-badge-stack{position:absolute;z-index:2;display:flex;flex-direction:column;gap:5px;max-width:calc(100% - 18px);pointer-events:none}.card-badge-stack--top-right{top:9px;right:9px;align-items:flex-end}.card-badge-stack--top-left{top:9px;left:9px;align-items:flex-start}.card-badge-stack--bottom-right{bottom:9px;right:9px;align-items:flex-end}.card-badge-stack--bottom-left{bottom:9px;left:9px;align-items:flex-start}
.card-badge{display:inline-flex;align-items:center;gap:4px;padding:5px 8px;font-size:10px;font-weight:800;line-height:1.2;box-shadow:0 4px 12px rgba(0,0,0,.18)}.card-badge--pill{border-radius:999px}.card-badge--rounded{border-radius:8px}.card-badge--square{border-radius:0}.card-badge--corner{border-radius:11px 2px 11px 2px}.card-badge--ribbon{border-radius:3px;padding-inline:14px;clip-path:polygon(0 0,100% 0,91% 50%,100% 100%,0 100%,9% 50%)}.card-badge--slanted{border-radius:3px;padding-inline:13px;clip-path:polygon(9% 0,100% 0,91% 100%,0 100%)}.card-badge--hexagon{padding-inline:14px;clip-path:polygon(10% 0,90% 0,100% 50%,90% 100%,10% 100%,0 50%)}.card-badge--burst{min-width:64px;min-height:46px;justify-content:center;text-align:center;clip-path:polygon(50% 0,61% 18%,79% 7%,82% 29%,100% 34%,86% 50%,100% 66%,82% 71%,79% 93%,61% 82%,50% 100%,39% 82%,21% 93%,18% 71%,0 66%,14% 50%,0 34%,18% 29%,21% 7%,39% 18%)}.card-badge--ticket{border-radius:6px;padding-inline:13px;clip-path:polygon(0 0,100% 0,100% 35%,94% 50%,100% 65%,100% 100%,0 100%,0 65%,6% 50%,0 35%)}.card-badge--outline{border:2px solid currentColor;border-radius:8px;background:transparent!important}
.product-image .card-badge,.product-image .card-badge span{font-size:10px}
.product-body{padding:14px}.product-body h3{font-size:15px;margin:0 0 4px}.product-body .en{font-size:12px;color:var(--sf-muted)}
.product-row{margin-top:12px;display:flex;align-items:center;justify-content:space-between;gap:10px}
.price{font-weight:800}.stock{font-size:11px;color:var(--sf-muted)}
.value-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.value-card{padding:22px;border:1px solid var(--sf-border);background:var(--sf-surface);border-radius:18px}.value-card strong{display:block;margin-bottom:5px}.value-card p{color:var(--sf-muted);margin:0;font-size:13px}
.gift-box{padding:34px;border-radius:24px;background:var(--sf-primary);color:var(--sf-primary-text);display:grid;grid-template-columns:1fr auto;align-items:center;gap:20px}
.gift-box h2{margin:0 0 7px}.gift-box p{margin:0;opacity:.78}.gift-box .sf-button{background:var(--sf-primary-text);color:var(--sf-primary)}
@media(max-width:980px){.hero-box{grid-template-columns:1fr}.hero-visual{min-height:220px}.category-grid{grid-template-columns:repeat(3,1fr)}.product-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:620px){.home-hero{padding-top:20px}.hero-copy{padding:30px 22px}.hero-visual{display:none}.category-grid{grid-template-columns:repeat(2,1fr)}.product-grid{grid-template-columns:repeat(2,1fr);gap:10px}.value-grid{grid-template-columns:1fr}.gift-box{grid-template-columns:1fr}.section-head{align-items:flex-start;flex-direction:column}.product-body{padding:10px}}
/* Luxury black/red storefront refresh — dark theme only. */
html[data-theme="dark"] .home-hero{padding:18px 0 12px}html[data-theme="dark"] .hero-box{min-height:510px;border-radius:18px!important;background:radial-gradient(circle at 18% 30%,rgba(194,26,20,.28),transparent 34%),linear-gradient(115deg,#050505 0%,#0c0c0c 58%,#260704 100%)!important;border-color:#2d1715;box-shadow:0 22px 70px rgba(0,0,0,.42)}html[data-theme="dark"] .hero-copy{padding:68px}html[data-theme="dark"] .hero-kicker{width:max-content;padding:9px 14px;border:1px solid #4c2723;border-radius:999px;color:#f3dad7!important;background:rgba(0,0,0,.42)}html[data-theme="dark"] .hero-copy h1{color:#e43a2d}html[data-theme="dark"] .hero-copy p{color:#d0c9c7;line-height:1.9}html[data-theme="dark"] .hero-visual{background:radial-gradient(circle,rgba(226,27,35,.28),transparent 62%)}html[data-theme="dark"] .hero-visual span{font-size:180px;filter:drop-shadow(0 25px 30px rgba(0,0,0,.45))}html[data-theme="dark"] .hero-visual img{filter:drop-shadow(0 25px 30px rgba(0,0,0,.45))}html[data-theme="dark"] .category-card,html[data-theme="dark"] .product-card,html[data-theme="dark"] .value-card{border-color:#2f2928;background:linear-gradient(155deg,var(--sf-surface),rgba(86,16,12,.13));transition:transform .25s,border-color .25s,box-shadow .25s}html[data-theme="dark"] .category-card:hover,html[data-theme="dark"] .product-card:hover{transform:translateY(-5px);border-color:#8d2923;box-shadow:0 16px 34px rgba(0,0,0,.28)}html[data-theme="dark"] .category-card span,html[data-theme="dark"] .price{color:#e74438}html[data-theme="dark"] .product-image{background:linear-gradient(145deg,#171313,#090909)}html[data-theme="dark"] .value-card{position:relative;padding-inline-start:72px}html[data-theme="dark"] .value-card:before{content:'✓';position:absolute;inset-inline-start:22px;top:50%;translate:0 -50%;width:34px;height:34px;display:grid;place-items:center;border-radius:50%;color:#fff;background:#b51c16;box-shadow:0 0 0 7px rgba(181,28,22,.12)}html[data-theme="dark"] .gift-box{background:linear-gradient(115deg,#8d110d,#d32b20 55%,#5e0b08);box-shadow:0 18px 42px rgba(142,18,13,.24)}html[data-theme="dark"] .promo-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}html[data-theme="dark"] .promo-card{position:relative;min-height:230px;display:flex;align-items:flex-end;padding:30px;border:1px solid #38201e;border-radius:18px;overflow:hidden;color:#fff;background:radial-gradient(circle at 18% 22%,rgba(216,49,38,.38),transparent 35%),linear-gradient(125deg,#090909,#24100e)}html[data-theme="dark"] .promo-card:nth-child(2){background:radial-gradient(circle at 80% 20%,rgba(216,49,38,.34),transparent 38%),linear-gradient(125deg,#160a09,#050505)}html[data-theme="dark"] .promo-card__icon{position:absolute;inset-inline-end:28px;top:20px;font-size:100px;opacity:.82;filter:drop-shadow(0 18px 20px rgba(0,0,0,.42))}html[data-theme="dark"] .promo-card__copy{position:relative;z-index:1}html[data-theme="dark"] .promo-card h3{font-size:30px;margin:0 0 8px}html[data-theme="dark"] .promo-card p{margin:0 0 17px;color:#d5cecc}html[data-theme="dark"] .promo-card .sf-button{background:#b91f18;color:#fff;border-color:#d53a30}@media(max-width:620px){html[data-theme="dark"] .hero-copy{padding:38px 22px}html[data-theme="dark"] .promo-grid{grid-template-columns:1fr}html[data-theme="dark"] .promo-card{min-height:190px}html[data-theme="dark"] .promo-card__icon{font-size:72px}html[data-theme="dark"] .value-card{padding-inline-start:66px}}
/* Keep the shopper beside the live copy at every screen width. */
.home-hero .hero-box{direction:ltr;grid-template-columns:minmax(0,.95fr) minmax(0,1.05fr);grid-template-areas:"visual copy";align-items:stretch;min-height:0}
.home-hero .hero-copy{grid-area:copy;direction:rtl;text-align:right;min-width:0;padding:clamp(20px,4vw,58px)}
html[lang^="en"] .home-hero .hero-copy{direction:ltr;text-align:left}
.home-hero .hero-kicker{max-width:100%;box-sizing:border-box;white-space:normal}
.home-hero .hero-visual{grid-area:visual;display:flex;min-width:0;min-height:0;align-items:center;justify-content:center;background:#090606}
.home-hero .hero-visual img{display:block;width:100%;height:auto;max-height:none;object-fit:contain;border-radius:0;filter:none}
.home-hero .hero-actions .sf-button{max-width:100%;box-sizing:border-box;white-space:normal;text-align:center}
@media(max-width:980px){
 .home-hero .hero-box{grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr)}
 .home-hero .hero-copy{padding:26px 20px}
 .home-hero .hero-copy h1{font-size:clamp(26px,4vw,42px)}
}
@media(max-width:620px){
 .home-hero .hero-box{grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr)}
 .home-hero .hero-copy{padding:22px 12px}
 .home-hero .hero-copy h1{font-size:clamp(22px,5.7vw,32px);line-height:1.4;margin-bottom:12px}
 .home-hero .hero-copy p{font-size:13px;line-height:1.8;margin-bottom:16px}
 .home-hero .hero-kicker{font-size:11px;padding:7px 9px}
 .home-hero .hero-visual{display:flex}
 .home-hero .hero-actions{gap:8px}
 .home-hero .hero-actions .sf-button{width:100%;padding:11px 8px;font-size:13px;min-height:44px;display:flex;align-items:center;justify-content:center}
}

/* Product display: four desktop columns, two mobile columns, one narrow column. */
.storefront-products .product-grid{grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
.storefront-products .product-card{min-width:0;display:flex;flex-direction:column}
.storefront-products .product-image{aspect-ratio:1/1;flex-shrink:0;background:var(--sf-surface-2,#171313)}
.storefront-products .product-image img{object-fit:contain;box-sizing:border-box;padding:12px}
.storefront-products .product-body{flex:1;display:flex;flex-direction:column;gap:8px}
.storefront-products .product-body h3{line-height:1.6;overflow-wrap:anywhere}
.storefront-products .product-body .en{overflow-wrap:anywhere}
.storefront-products .product-row{margin-top:auto;padding-top:12px;flex-wrap:wrap}
#store-categories .promo-card{min-width:0;min-height:150px;box-sizing:border-box;text-decoration:none}
#store-categories .promo-card h3{overflow-wrap:anywhere}
@media(max-width:980px){.storefront-products .product-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}}
@media(max-width:359px){.storefront-products .product-grid{grid-template-columns:minmax(0,1fr)}}

/* SVG strokes inherit the active theme and button foreground colors. */
.store-theme-icon{display:inline-block;flex:none;width:1.2em;height:1.2em;vertical-align:middle;stroke:currentColor;pointer-events:none}
.home-hero .hero-actions .sf-button,.store-gift-action{display:inline-flex;align-items:center;justify-content:center;gap:8px}
#store-categories .store-category-icon{display:block;width:32px;height:32px;margin-bottom:14px;color:var(--sf-primary-text,inherit)}
/* Restore the original illustrated bag/shoe category symbols. */
#store-categories .promo-card__copy{width:100%}
#store-categories .store-category-visual{display:block;font-size:80px;line-height:1.25;margin-bottom:16px;filter:drop-shadow(0 12px 18px rgba(0,0,0,.3))}
@media(max-width:620px){#store-categories .store-category-visual{font-size:64px;margin-bottom:12px}}

/* OMAN NATIONAL DAY 56 — celebration banner with the official emblem */
.oman56-banner{padding:18px 0 8px;background:#fff}
.oman56-banner__panel{position:relative;display:grid;grid-template-columns:10px minmax(0,1fr) minmax(150px,230px);align-items:center;gap:26px;min-height:230px;padding:24px 30px;overflow:hidden;border:2px solid #00843d;border-radius:22px;background:#fff;box-shadow:0 10px 28px rgba(0,132,61,.12)}
.oman56-banner__flag{align-self:stretch;display:flex;flex-direction:column;border-radius:8px;overflow:hidden}
.oman56-banner__flag i:nth-child(1){flex:1;background:#fff;border:1px solid #c8102e}
.oman56-banner__flag i:nth-child(2){flex:1;background:#c8102e}
.oman56-banner__flag i:nth-child(3){flex:1;background:#00843d}
.oman56-banner__copy{position:relative;z-index:2;display:flex;flex-direction:column;align-items:flex-start;line-height:1.25;color:#00843d}
.oman56-banner__eyebrow{font-size:13px;font-weight:800;color:#c8102e;letter-spacing:.08em}
.oman56-banner__copy strong{font-size:clamp(20px,3vw,30px);font-weight:900;color:#00843d;margin-top:5px}
.oman56-banner__number{font-size:clamp(46px,7vw,72px);font-weight:900;line-height:1;color:#c8102e;text-shadow:2px 2px 0 #00843d;margin:3px 0}
.oman56-banner__motto{font-size:14px;font-weight:800;color:#00843d}
.oman56-banner__offer{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-top:14px;padding:10px 14px;border:2px dashed #c8102e;border-radius:14px;background:#fff}
.oman56-banner__offer b{font-size:18px;color:#c8102e}
.oman56-banner__offer span{font-size:13px;font-weight:700;color:#00843d}
.oman56-banner__code{font:inherit;font-weight:900;letter-spacing:.12em;padding:6px 14px;border:0;border-radius:10px;background:#c8102e;color:#fff;cursor:pointer}
.oman56-banner__code.is-copied{background:#00843d}
.oman56-banner__emblem{position:relative;z-index:2;display:grid;place-items:center}
.oman56-banner__emblem img{display:block;width:100%;max-width:220px;height:auto;animation:oman56-float 6s ease-in-out infinite}
.oman56-banner__confetti{position:absolute;inset:0;z-index:1;pointer-events:none;overflow:hidden}
.oman56-banner__confetti i{position:absolute;top:-14px;width:9px;height:14px;border-radius:2px;opacity:.85;animation:oman56-fall 7s linear infinite}
.oman56-banner__confetti i:nth-child(3n+1){background:#c8102e}
.oman56-banner__confetti i:nth-child(3n+2){background:#00843d}
.oman56-banner__confetti i:nth-child(3n){background:#fff;border:1px solid #c8102e}
@keyframes oman56-fall{0%{transform:translateY(-20px) rotate(0)}100%{transform:translateY(300px) rotate(540deg)}}
@keyframes oman56-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@media(prefers-reduced-motion:reduce){.oman56-banner__confetti{display:none}.oman56-banner__emblem img{animation:none}}
@media(max-width:620px){.oman56-banner{padding:10px 0 2px}.oman56-banner__panel{grid-template-columns:7px minmax(0,1fr) 96px;gap:12px;min-height:150px;padding:14px 12px;border-radius:15px}.oman56-banner__eyebrow{font-size:10px}.oman56-banner__copy strong{font-size:18px}.oman56-banner__number{font-size:48px}.oman56-banner__motto{font-size:12px}.oman56-banner__offer{padding:8px 10px}.oman56-banner__offer b{font-size:15px}}
</style>
@endpush

@section('content')
@if(config('storefront.storefront.national_day_enabled', true))
@php
    $nationalDayCoupon = isset($activeCoupons) ? $activeCoupons->firstWhere('code', 'OMAN56') : null;
@endphp
<section class="oman56-banner" aria-label="الاحتفال باليوم الوطني العُماني السادس والخمسين">
    <div class="sf-container">
        <div class="oman56-banner__panel">
            <div class="oman56-banner__confetti" aria-hidden="true"><i style="left:6%;animation-delay:-0s;animation-duration:7s"></i><i style="left:14%;animation-delay:-2s;animation-duration:8s"></i><i style="left:23%;animation-delay:-4s;animation-duration:6s"></i><i style="left:31%;animation-delay:-1s;animation-duration:9s"></i><i style="left:40%;animation-delay:-3s;animation-duration:7s"></i><i style="left:48%;animation-delay:-5s;animation-duration:8s"></i><i style="left:57%;animation-delay:-2s;animation-duration:6s"></i><i style="left:65%;animation-delay:-4s;animation-duration:9s"></i><i style="left:73%;animation-delay:-0s;animation-duration:7s"></i><i style="left:81%;animation-delay:-3s;animation-duration:8s"></i><i style="left:90%;animation-delay:-5s;animation-duration:6s"></i><i style="left:96%;animation-delay:-1s;animation-duration:9s"></i></div>
            <div class="oman56-banner__flag" aria-hidden="true"><i></i><i></i><i></i></div>
            <div class="oman56-banner__copy">
                <span class="oman56-banner__eyebrow">سلطنة عُمان</span>
                <strong>كل عام وعُمان بخير — اليوم الوطني العُماني</strong>
                <span class="oman56-banner__number">٥٦</span>
                <span class="oman56-banner__motto">عزٌّ وفخرٌ ومجدٌ يتجدّد</span>
                @if($nationalDayCoupon)
                <div class="oman56-banner__offer">
                    <b>خصم {{ rtrim(rtrim(number_format((float) $nationalDayCoupon->discount_value, 2, '.', ''), '0'), '.') }}٪ احتفالاً باليوم الوطني</b>
                    <span>استخدمي الكود:</span>
                    <button type="button" class="oman56-banner__code" data-copy-code="{{ $nationalDayCoupon->code }}" aria-label="نسخ كود الخصم {{ $nationalDayCoupon->code }}">{{ $nationalDayCoupon->code }}</button>
                </div>
                @endif
            </div>
            <div class="oman56-banner__emblem">
                <img src="{{ asset('images/oman-emblem.webp') }}" alt="شعار سلطنة عُمان: الخنجر العُماني والسيفان المتقاطعان" width="220" height="208" loading="eager" decoding="async">
            </div>
        </div>
    </div>
</section>
<script>
document.addEventListener('click',function(e){var b=e.target.closest('[data-copy-code]');if(!b)return;var c=b.getAttribute('data-copy-code'),old=b.textContent;var done=function(){b.classList.add('is-copied');b.textContent='تم النسخ ✓';setTimeout(function(){b.classList.remove('is-copied');b.textContent=old},1800)};if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(c).then(done,function(){})}else{var t=document.createElement('textarea');t.value=c;document.body.appendChild(t);t.select();try{document.execCommand('copy');done()}catch(x){}document.body.removeChild(t)}});
</script>
@endif
<section class="home-hero">
    <div class="sf-container">
        <div class="hero-box">
            <div class="hero-copy">
                <div class="hero-kicker" data-i18n-ar="مختارات لمسة أنوثة" data-i18n-en="Lamset Anotha Edit">
                    مختارات لمسة أنوثة
                </div>
                <h1 data-i18n-ar="تفاصيل صغيرة تغيّر الإطلالة كاملة" data-i18n-en="Small details, complete the look">
                    تفاصيل صغيرة تغيّر الإطلالة كاملة
                </h1>
                <p data-i18n-ar="حقائب، أحذية وإكسسوارات مختارة لتسهّل عليكِ العثور على القطعة المناسبة."
                   data-i18n-en="Bags, shoes and accessories selected to make finding the right piece easier.">
                    حقائب، أحذية وإكسسوارات مختارة لتسهّل عليكِ العثور على القطعة المناسبة.
                </p>
                <div class="hero-actions">
                    <a class="sf-button sf-button--primary" href="{{ route('products.index') }}"
                       ><svg class="store-theme-icon " xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 7h14l1 14H4L5 7Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span data-i18n-ar="تسوقي الآن" data-i18n-en="Shop now">تسوقي الآن</span></a>
                    <a class="sf-button sf-button--secondary" href="{{ route('products.index', ['sort' => 'newest']) }}"
                       ><svg class="store-theme-icon " xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 3 2.5 6.5L21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3Z"/></svg><span data-i18n-ar="وصل حديثًا" data-i18n-en="New arrivals">وصل حديثًا</span></a>
                </div>
            </div>
            <div class="hero-visual"><img src="{{ asset('images/home/hero-shopper.png') }}" alt="متسوقة بعباءة سوداء تحمل حقيبة لمسة أنوثة" width="1024" height="1536" fetchpriority="high" decoding="async"></div>
        </div>
    </div>
</section>

@if($featuredProducts->isNotEmpty())
<section class="section storefront-products" id="new-arrivals" data-la-reveal>
    <div class="sf-container">
        <div class="section-head">
            <div>
                <h2 data-i18n-ar="جديدنا ومختاراتنا" data-i18n-en="New in and our picks">جديدنا ومختاراتنا</h2>
                <p data-i18n-ar="قطع جديدة ومختارات متوفرة الآن." data-i18n-en="New pieces and picks, in stock now.">
                    قطع جديدة ومختارات متوفرة الآن.
                </p>
            </div>
            <a class="sf-button sf-button--secondary" href="{{ route('products.index') }}"
               data-i18n-ar="عرض الكل" data-i18n-en="View all">عرض الكل</a>
        </div>

        <div class="product-grid" data-product-grid data-view="grid">
            @forelse($featuredProducts as $product)
                @php
                    $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                    $image = $primary?->image;
                    $imageUrl = $image ? (str_starts_with($image, 'http') ? $image : asset('storage/' . ltrim($image, '/'))) : null;
                    $variant = $product->variants->where('is_active', true)->first() ?? $product->variants->first();
                    $price = $variant?->price !== null ? (float)$variant->price : (float)($product->price ?? 0);
                    $basePrice = $variant?->base_price !== null ? (float)$variant->base_price : (float)($product->price ?? 0);
                    $isSale = (bool)($variant?->is_on_sale ?? false) && $basePrice > $price;
                    $discountPercent = $isSale ? (int) round((($basePrice - $price) / $basePrice) * 100) : 0;
                    $stock = (int)$product->variants->where('is_active', true)->sum('stock_quantity');
                    $cardAssignments = $featuredBadgeAssignments->get($product->id, collect());
                @endphp
                <article class="product-card">
                    <a href="{{ route('products.show', $product) }}" class="product-image">
                        @if($imageUrl)
                            <img src="{{ $imageUrl }}" alt="{{ $product->name_ar ?? 'منتج' }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                        @else
                            <span>👜</span>
                        @endif
                        @php
                            $autoNew = $product->is_new || ($product->created_at && $product->created_at->gt(now()->subDays((int) (config('storefront.storefront.new_days') ?: 30))));
                            $hasCustomNewBadge = $cardAssignments->contains(fn ($assignment) => $assignment->badge?->type === 'new');
                            $showStateBadge = $stock <= 0 || ($autoNew && ! $hasCustomNewBadge);
                        @endphp
                        @if($stock <= 0)<span class="badge-new badge-soldout" style="background:#2b2b2b;color:#fff">سولد أوت</span>@elseif($autoNew && ! $hasCustomNewBadge)<span class="badge-new">جديد</span>@endif
                        @if($isSale)<span class="badge-new" style="top:{{ $showStateBadge ? 48 : 12 }}px;right:12px;background:#14804a">خصم {{ $discountPercent }}%</span>@endif
                        @foreach(['top_right', 'top_left', 'bottom_right', 'bottom_left'] as $badgePosition)
                            @php
                                $positionAssignments = $cardAssignments->filter(
                                    fn ($assignment) => $assignment->badge
                                        && $assignment->badge->position === $badgePosition
                                );
                            @endphp
                            @if($positionAssignments->isNotEmpty())
                                <span class="card-badge-stack card-badge-stack--{{ str_replace('_', '-', $badgePosition) }}">
                                    @foreach($positionAssignments as $assignment)
                                        @php
                                            $cardBadge = $assignment->badge;
                                            $cardShape = in_array($cardBadge->shape, ['pill', 'rounded', 'square', 'corner', 'ribbon', 'slanted', 'hexagon', 'burst', 'ticket', 'outline'], true)
                                                ? $cardBadge->shape
                                                : 'pill';
                                        @endphp
                                        <span class="card-badge card-badge--{{ $cardShape }}" style="background-color:{{ $cardBadge->background_color }};color:{{ $cardBadge->text_color }}">
                                            @if(!empty($cardBadge->icon))<span>{{ $cardBadge->icon }}</span>@endif
                                            <span>{{ $cardBadge->name_ar }}</span>
                                        </span>
                                    @endforeach
                                </span>
                            @endif
                        @endforeach
                    </a>
                    <div class="product-body">
                        <a href="{{ route('products.show', $product) }}">
                            <h3 data-i18n-ar="{{ $product->name_ar }}" data-i18n-en="{{ $product->name_en ?: $product->name_ar }}">{{ $product->name_ar ?? 'منتج' }}</h3>
                            @if($product->name_en)<div class="en">{{ $product->name_en }}</div>@endif
                        </a>
                        <div class="product-row">
                            <span class="price" data-omr-price="{{ $price }}">{{ number_format($price, 3) }} <x-omr-symbol /></span>
                            @if($isSale)<span class="compare" data-omr-price="{{ $basePrice }}" style="text-decoration:line-through;color:#888">{{ number_format($basePrice, 3) }} <x-omr-symbol /></span>@endif
                            <span class="stock" data-i18n-ar="{{ $stock > 0 ? 'متوفر' : 'غير متوفر' }}" data-i18n-en="{{ $stock > 0 ? 'In stock' : 'Out of stock' }}">{{ $stock > 0 ? 'متوفر' : 'غير متوفر' }}</span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="sf-empty" style="grid-column:1/-1">
                    <div class="sf-empty__icon">👜</div>
                    <strong>سيتم عرض المنتجات هنا بعد إضافتها.</strong>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endif

{{-- 2026-12-26: duplicate of the category block below. To restore: include partials.store-sections --}}

{{-- ══════════════════════════════════════════════════
     قسم الأيقونات الثري دي المتحركة
══════════════════════════════════════════════════ --}}
<style>
.la-cats{padding:4px 0 8px}
.la-cats-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:14px}
.la-cat-card{display:flex;flex-direction:column;align-items:center;gap:14px;padding:24px 10px;border-radius:22px;text-decoration:none;text-align:center;position:relative;overflow:hidden;cursor:pointer;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.07);transition:transform .4s cubic-bezier(.34,1.56,.64,1),box-shadow .4s ease,border-color .3s ease}
html:not([data-theme="dark"]):not([data-theme="oman"]) .la-cat-card{background:rgba(200,16,46,.03);border-color:rgba(200,16,46,.09)}
.la-cat-card::before{content:'';position:absolute;inset:0;background:linear-gradient(105deg,transparent 38%,rgba(255,255,255,.09) 50%,transparent 62%);transform:translateX(-140%) skewX(-12deg);pointer-events:none}
.la-cat-card:hover::before{animation:la-shimmer .6s ease forwards}
.la-cat-card:hover{transform:translateY(-10px) scale(1.04);box-shadow:0 24px 60px rgba(0,0,0,.28),0 0 0 1px rgba(200,16,46,.18)!important}
html:not([data-theme="dark"]):not([data-theme="oman"]) .la-cat-card:hover{box-shadow:0 16px 40px rgba(200,16,46,.14),0 0 0 1px rgba(200,16,46,.2)!important}
/* 3D Orb */
.la-orb{width:86px;height:86px;border-radius:50%;display:flex;align-items:center;justify-content:center;position:relative;box-shadow:inset -6px -6px 16px rgba(0,0,0,.35),inset 4px 4px 10px rgba(255,255,255,.18),0 12px 28px var(--orb-glow,rgba(200,16,46,.4));animation:la-float 5.5s ease-in-out infinite;transform-origin:center bottom}
.la-orb::after{content:'';position:absolute;bottom:-14px;left:50%;transform:translateX(-50%);width:56%;height:12px;background:radial-gradient(ellipse,rgba(0,0,0,.24) 0%,transparent 70%);border-radius:50%;animation:la-glow-pulse 5.5s ease-in-out infinite;animation-delay:inherit}
.la-cat-card:hover .la-orb{animation:la-bounce .65s cubic-bezier(.34,1.56,.64,1) forwards,la-spin3d 3s ease-in-out .65s infinite}
/* Phase offsets */
.la-cat-card:nth-child(1) .la-orb{animation-delay:0s}
.la-cat-card:nth-child(2) .la-orb{animation-delay:-1s}
.la-cat-card:nth-child(3) .la-orb{animation-delay:-2s}
.la-cat-card:nth-child(4) .la-orb{animation-delay:-3s}
.la-cat-card:nth-child(5) .la-orb{animation-delay:-4s}
.la-cat-card:nth-child(6) .la-orb{animation-delay:-0.5s}
.la-orb svg{width:40px;height:40px;position:relative;z-index:1;filter:drop-shadow(0 2px 5px rgba(0,0,0,.3))}
/* Orb color variants */
.la-orb--rose  {--orb-glow:rgba(220,30,70,.4);background:radial-gradient(circle at 35% 30%,#ff7b9a,#e91e63 55%,#880e4f)}
.la-orb--purple{--orb-glow:rgba(150,30,180,.4);background:radial-gradient(circle at 35% 30%,#d59de0,#9c27b0 55%,#4a148c)}
.la-orb--gold  {--orb-glow:rgba(220,160,20,.4);background:radial-gradient(circle at 35% 30%,#ffe07a,#f9a825 55%,#f57f17)}
.la-orb--teal  {--orb-glow:rgba(0,180,210,.4);background:radial-gradient(circle at 35% 30%,#80deea,#00bcd4 55%,#006064)}
.la-orb--coral {--orb-glow:rgba(255,80,34,.4);background:radial-gradient(circle at 35% 30%,#ffb09e,#ff5722 55%,#bf360c)}
.la-orb--ruby  {--orb-glow:rgba(200,16,46,.5);background:radial-gradient(circle at 35% 30%,#ff7676,#c8102e 55%,#7a0019)}
/* Label */
.la-cat-label{font-size:13px;font-weight:700;color:var(--sf-text);line-height:1.3}
@media(max-width:980px){.la-cats-grid{grid-template-columns:repeat(3,1fr);gap:12px}}
@media(max-width:480px){.la-cats-grid{grid-template-columns:repeat(3,1fr);gap:8px}.la-orb{width:62px;height:62px}.la-orb svg{width:28px;height:28px}.la-cat-label{font-size:11px}.la-cat-card{padding:14px 6px;gap:9px}}
</style>

<section class="section la-cats">
  <div class="sf-container">
    <div class="section-head" style="margin-bottom:20px">
      <div>
        <h2 data-i18n-ar="تسوقي حسب الفئة" data-i18n-en="Shop by category">تسوقي حسب الفئة</h2>
        <p data-i18n-ar="اكتشفي تشكيلاتنا المختارة بعناية" data-i18n-en="Discover our curated collections">اكتشفي تشكيلاتنا المختارة بعناية</p>
      </div>
    </div>
    <div class="la-cats-grid">

      @php $orbCycle = ['rose','purple','gold','teal','coral','ruby']; @endphp

      @foreach($categories->take(4) as $cat)
      @php $oc = $orbCycle[$loop->index % 6]; @endphp
      <a href="{{ route('products.index', ['category' => $cat->id]) }}" class="la-cat-card" data-la-reveal style="transition-delay:{{ $loop->index * 0.07 }}s">
        <div class="la-orb la-orb--{{ $oc }}">
          {{-- Icon per category: shoes, shopping bags (sacks), otherwise handbag --}}
          @php
            $catName = (string) ($cat->name_ar ?? '');
            $iconKind = str_contains($catName, 'حذ') ? 'shoe' : ((str_contains($catName, 'أكياس') || str_contains($catName, 'اكياس') || str_contains($catName, 'كيس')) ? 'sack' : 'bag');
          @endphp
          @if($iconKind === 'shoe')
          <svg class="la-icon-shoe" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8 33V21.5C8 19.7 9.6 18.6 11.2 19.2L16.5 21.2C18.4 21.9 20.2 21.3 21.5 19.8L25 15.8C26 14.7 27.7 15 28.3 16.4C29.8 20.6 33.4 23.6 39.2 25.4C42.2 26.3 44 28.5 44 31.4V33Z" fill="rgba(255,255,255,.88)"/>
            <path d="M6 33H46V35.6C46 37.3 44.8 38.5 43.1 38.5H8.9C7.2 38.5 6 37.3 6 35.6Z" fill="white"/>
            <path d="M17.5 21.6L19.2 25M22.4 19.9L24 23.4" stroke="rgba(150,10,30,.6)" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
          @elseif($iconKind === 'sack')
          <svg class="la-icon-sack" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 19V14.5C18 8.5 30 8.5 30 14.5V19" stroke="white" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M11 18H37L40 40.5C40.1 41.4 39.4 42 38.6 42H9.4C8.6 42 7.9 41.4 8 40.5Z" fill="rgba(255,255,255,.88)"/>
            <path d="M18 18.5V21.5M30 18.5V21.5" stroke="rgba(150,10,30,.6)" stroke-width="2.2" stroke-linecap="round"/>
          </svg>
          @else
          <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17 21C17 14 31 14 31 21" stroke="white" stroke-width="3" stroke-linecap="round"/>
            <rect x="10" y="21" width="28" height="20" rx="5" fill="rgba(255,255,255,.88)"/>
            <rect x="21" y="27" width="6" height="3.5" rx="1.5" fill="rgba(150,10,30,.7)"/>
            <path d="M15 38 Q24 42 33 38" stroke="rgba(255,255,255,.4)" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
          @endif
        </div>
        <span class="la-cat-label">{{ $cat->name_ar }}</span>
      </a>
      @endforeach

      {{-- وصل حديثاً --}}
      <a href="{{ route('products.index', ['new' => 1]) }}" class="la-cat-card" data-la-reveal style="transition-delay:.35s">
        <div class="la-orb la-orb--teal">
          <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M24 6 L27.5 18.5 L40 18.5 L30 27 L33.5 40 L24 32 L14.5 40 L18 27 L8 18.5 L20.5 18.5 Z"
              stroke="white" stroke-width="2.5" stroke-linejoin="round" fill="rgba(255,255,255,.18)"/>
            <circle cx="24" cy="24" r="3.5" fill="white" opacity=".6"/>
            <path d="M24 2 L24 6 M42 24 L38 24 M24 42 L24 46 M6 24 L10 24"
              stroke="white" stroke-width="2" stroke-linecap="round" opacity=".45"/>
          </svg>
        </div>
        <span class="la-cat-label" data-i18n-ar="وصل حديثاً" data-i18n-en="New Arrivals">وصل حديثاً</span>
      </a>

      {{-- تخفيضات --}}
      <a href="{{ route('sale.index') }}" class="la-cat-card" data-la-reveal style="transition-delay:.42s">
        <div class="la-orb la-orb--coral">
          <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="18" cy="20" r="5"  stroke="white" stroke-width="2.8"/>
            <circle cx="30" cy="32" r="5"  stroke="white" stroke-width="2.8"/>
            <line x1="34" y1="14" x2="14" y2="38" stroke="white" stroke-width="2.8" stroke-linecap="round"/>
          </svg>
        </div>
        <span class="la-cat-label" data-i18n-ar="تخفيضات" data-i18n-en="Sale">تخفيضات</span>
      </a>

    </div>
  </div>
</section>




<style>
.coupon-section { padding: 26px 0; }
.coupon-section .coupon-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}
.coupon-section .coupon-card {
    display: flex;
    align-items: stretch;
    gap: 14px;
    padding: 18px;
    border: 1px dashed var(--sf-border, #d9d9d9);
    border-radius: 18px;
    background: var(--sf-surface, #fff);
    min-width: 0;
}
.coupon-section .coupon-discount {
    min-width: 88px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    border-radius: 14px;
    padding: 12px;
    background: var(--sf-primary, #171717);
    color: var(--sf-primary-text, #fff);
    font-weight: 800;
    text-align: center;
}
.coupon-section .coupon-discount strong {
    font-size: 24px;
    line-height: 1.2;
}
.coupon-section .coupon-discount span { font-size: 11px; }
.coupon-section .coupon-card__content { min-width: 0; flex: 1; }
.coupon-section .coupon-card h3 { margin: 0 0 6px; font-size: 16px; }
.coupon-section .coupon-card p {
    margin: 0 0 10px;
    color: var(--sf-muted, #777);
    font-size: 12px;
}
.coupon-section .coupon-code {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 8px 10px;
    border: 1px dashed var(--sf-border, #ccc);
    border-radius: 10px;
    font-size: 12px;
}
.coupon-section .coupon-code strong {
    direction: ltr;
    overflow-wrap: anywhere;
}
.coupon-section .coupon-note {
    margin-top: 8px;
    font-size: 11px;
    color: var(--sf-muted, #777);
}
@media(max-width:980px) {
    .coupon-section .coupon-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media(max-width:620px) {
    .coupon-section .coupon-grid { grid-template-columns: 1fr; }
    .coupon-section .coupon-card { padding: 14px; }
}
</style>

@if(isset($activeCoupons) && $activeCoupons->isNotEmpty())
<section class="section coupon-section" id="available-coupons">
    <div class="sf-container">
        <div class="section-head">
            <div>
                <h2 data-i18n-ar="كوبونات الخصم"
                    data-i18n-en="Discount coupons">كوبونات الخصم</h2>
                <p data-i18n-ar="استفد من عروض الخصم المتاحة"
                   data-i18n-en="Enjoy our available discount offers">
                    استفد من عروض الخصم المتاحة
                </p>
            </div>
        </div>

        <div class="coupon-grid">
            @foreach($activeCoupons as $coupon)
                <article class="coupon-card">
                    <div class="coupon-discount">
                        @if($coupon->discount_type === 'percentage')
                            <strong>{{ rtrim(rtrim(number_format((float) $coupon->discount_value, 2, '.', ''), '0'), '.') }}%</strong>
                            <span data-i18n-ar="خصم" data-i18n-en="OFF">خصم</span>
                        @else
                            <strong>{{ number_format((float) $coupon->discount_value, 3) }}</strong>
                            <span><x-omr-symbol /></span>
                        @endif
                    </div>

                    <div class="coupon-card__content">
                        <h3>{{ $coupon->name ?: 'كوبون خصم' }}</h3>
                        <p data-i18n-ar="استخدم الكود عند إتمام الطلب"
                           data-i18n-en="Use this code at checkout">
                            استخدم الكود عند إتمام الطلب
                        </p>

                        <div class="coupon-code">
                            <span data-i18n-ar="الكود" data-i18n-en="Code">الكود</span>
                            <strong>{{ $coupon->code }}</strong>
                        </div>

                        @if((float) $coupon->minimum_order_amount > 0)
                            <div class="coupon-note">
                                <span data-i18n-ar="الحد الأدنى للطلب:"
                                      data-i18n-en="Minimum order:">الحد الأدنى للطلب:</span>
                                <strong>{{ number_format((float) $coupon->minimum_order_amount, 3) }} <x-omr-symbol /></strong>
                            </div>
                        @endif

                        @if($coupon->ends_at)
                            <div class="coupon-note">
                                <span data-i18n-ar="ينتهي في:"
                                      data-i18n-en="Expires:">ينتهي في:</span>
                                <strong>{{ $coupon->ends_at->format('Y-m-d') }}</strong>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<style>.gift-box.guide-card{grid-template-columns:auto 1fr auto}.guide-card__img{display:block;width:104px;height:104px;object-fit:contain;background:#fff;border-radius:16px}@media(max-width:700px){.gift-box.guide-card{grid-template-columns:auto 1fr;gap:14px}.guide-card .sf-button{grid-column:1/-1;justify-self:start}.guide-card__img{width:84px;height:84px}}</style>
<section class="section">
    <div class="sf-container">
        <div class="gift-box guide-card">
            <img class="guide-card__img" src="{{ asset('images/guide/guide-bag-bold-thumb.jpg') }}" width="104" height="104" alt="" loading="lazy" decoding="async">
            <div>
                <h2 data-i18n-ar="كيف تختارين الحقيبة المناسبة؟" data-i18n-en="How to choose the right bag">كيف تختارين الحقيبة المناسبة؟</h2>
                <p data-i18n-ar="دليل سريع من خمس خطوات: الاستخدام والحجم واللون وطريقة الحمل والتفاصيل."
                   data-i18n-en="A quick five-step guide: use, size, color, how you carry it, and the details.">
                    دليل سريع من خمس خطوات: الاستخدام والحجم واللون وطريقة الحمل والتفاصيل.
                </p>
            </div>
            <a class="sf-button store-gift-action" href="{{ url('/guide/bag') }}" data-i18n-ar="اقرئي الدليل" data-i18n-en="Read the guide">اقرئي الدليل</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="sf-container">
        <div class="gift-box">
            <div>
                <h2 data-i18n-ar="هدية بلا حيرة 🎁" data-i18n-en="A gift without the guesswork 🎁">هدية بلا حيرة 🎁</h2>
                <p data-i18n-ar="بطاقات الهدايا تبدأ من 5 ر.ع، مع إمكانية اختيار مبلغ مخصص."
                   data-i18n-en="Gift cards start from ر.ع 5, with a custom amount option.">
                    بطاقات الهدايا تبدأ من 5 ر.ع، مع إمكانية اختيار مبلغ مخصص.
                </p>
            </div>
            <a class="sf-button store-gift-action" href="{{ route('products.index') }}"><svg class="store-theme-icon " xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13"/><path d="M12 8H8a3 3 0 1 1 3-3l1 3Zm0 0h4a3 3 0 1 0-3-3l-1 3Z"/></svg><span data-i18n-ar="استكشفي المتجر" data-i18n-en="Explore the store">استكشفي المتجر</span></a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('js/lamset-experience.js') }}?v=20261218-gold4"></script>
@endpush
