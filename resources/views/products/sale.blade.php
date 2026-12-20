@extends('layouts.store')

@section('title', 'تخفيضات حصرية | لمسة أنوثة')
@section('meta_description', 'اكتشفي أفضل التخفيضات والعروض الحصرية على الحقائب والأحذية والإكسسوارات في لمسة أنوثة.')

@push('styles')
<style>
/* ═══ SALE PAGE ═══ */
.sale-page { padding: 0 0 64px; }

/* Hero Banner */
.sale-hero {
  position: relative;
  padding: 52px 0 44px;
  overflow: hidden;
  background: linear-gradient(135deg, #8b0a1f 0%, #c8102e 50%, #6b0215 100%);
}
html[data-theme="light"] .sale-hero,
html:not([data-theme="dark"]) .sale-hero {
  background: linear-gradient(135deg, #c8102e 0%, #e53935 50%, #b71c1c 100%);
}
.sale-hero__bg {
  position: absolute; inset: 0; pointer-events: none;
  background:
    radial-gradient(circle at 15% 50%, rgba(255,255,255,.07) 0%, transparent 40%),
    radial-gradient(circle at 85% 20%, rgba(255,255,255,.05) 0%, transparent 35%);
}
/* Animated dots */
.sale-hero__dots {
  position: absolute; inset: 0; overflow: hidden; pointer-events: none;
}
.sale-hero__dots span {
  position: absolute;
  display: block;
  width: 6px; height: 6px;
  border-radius: 50%;
  background: rgba(255,255,255,.18);
  animation: sale-dot-rise 8s linear infinite;
}
@keyframes sale-dot-rise {
  0%   { transform: translateY(100%) scale(0); opacity: 0; }
  10%  { opacity: 1; }
  90%  { opacity: .4; }
  100% { transform: translateY(-120%) scale(1.2); opacity: 0; }
}

.sale-hero__inner {
  position: relative; z-index: 2;
  display: grid;
  grid-template-columns: 1fr auto;
  align-items: center;
  gap: 24px;
}
.sale-hero__copy { color: #fff; }
.sale-hero__eyebrow {
  display: inline-flex; align-items: center; gap: 8px;
  font-size: 12px; font-weight: 800; letter-spacing: .1em;
  background: rgba(255,255,255,.15);
  border: 1px solid rgba(255,255,255,.25);
  border-radius: 999px;
  padding: 6px 14px;
  margin-bottom: 14px;
  color: #fff;
}
.sale-hero__title {
  font-size: clamp(32px,5vw,60px);
  line-height: 1.1;
  margin: 0 0 12px;
  font-weight: 900;
  color: #fff;
}
.sale-hero__title span { color: #ffe082; }
.sale-hero__sub {
  font-size: 15px; color: rgba(255,255,255,.8);
  margin: 0;
}
/* Big % badge */
.sale-hero__badge {
  width: 120px; height: 120px;
  border-radius: 50%;
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  background: rgba(255,255,255,.12);
  border: 3px solid rgba(255,255,255,.3);
  color: #fff;
  animation: la-float 5s ease-in-out infinite;
  box-shadow: inset -4px -4px 12px rgba(0,0,0,.2),
              inset 3px 3px 8px rgba(255,255,255,.12),
              0 16px 32px rgba(0,0,0,.3);
  flex-shrink: 0;
}
.sale-hero__badge strong { font-size: 38px; font-weight: 900; line-height: 1; }
.sale-hero__badge span   { font-size: 13px; font-weight: 700; opacity: .85; }

/* Tools */
.sale-tools {
  display: flex; gap: 12px; align-items: center;
  margin: 20px 0 16px;
  flex-wrap: wrap;
}
.sale-tools select {
  min-height: 44px; padding: 0 13px;
  border: 1px solid var(--sf-border);
  border-radius: 12px;
  background: var(--sf-surface);
  color: var(--sf-text);
  font: inherit;
}
.sale-count {
  color: var(--sf-muted); font-size: 13px;
}

/* Product grid */
.product-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; }
.product-card { position: relative; background: var(--sf-surface); border: 1px solid var(--sf-border); border-radius: 18px; overflow: hidden; }
.product-image { position: relative; aspect-ratio: 1/1; background: var(--sf-surface-2); display: grid; place-items: center; overflow: hidden; }
.product-image img { width: 100%; height: 100%; object-fit: cover; transition: .25s; }
.product-card:hover .product-image img { transform: scale(1.025); }
.product-fallback { font-size: 58px; }
.badge-sale { position: absolute; top: 11px; right: 11px; background: #c8102e; color: #fff; padding: 5px 10px; border-radius: 999px; font-size: 12px; font-weight: 900; }
.badge-new  { position: absolute; top: 11px; right: 11px; background: #c8102e; color: #fff; padding: 5px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; }
.wish { position: absolute; top: 10px; left: 10px; z-index: 2; }
.wish form { margin: 0; }
.wish button,.wish a { width: 38px; height: 38px; display: grid; place-items: center; border: 1px solid rgba(0,0,0,.08); border-radius: 50%; background: rgba(255,255,255,.94); color: #111; font-size: 20px; cursor: pointer; }
.product-body { padding: 13px; }
.product-category { font-size: 11px; color: var(--sf-accent,#c8102e); margin-bottom: 4px; }
.product-body h2 { font-size: 15px; line-height: 1.5; margin: 0; min-height: 45px; }
.product-body .en { font-size: 12px; color: var(--sf-muted); margin-top: 2px; }
.price-row { display: flex; gap: 8px; align-items: center; margin: 11px 0; flex-wrap: wrap; }
.price { font-weight: 900; }
.compare { font-size: 12px; color: var(--sf-muted); text-decoration: line-through; }
.discount-pill { font-size: 11px; font-weight: 800; background: #fff0f0; color: #c8102e; border: 1px solid rgba(200,16,46,.2); border-radius: 999px; padding: 2px 8px; }
html[data-theme="dark"] .discount-pill { background: rgba(200,16,46,.15); }
.stock { font-size: 11px; color: var(--sf-muted); }
.card-actions { display: grid; grid-template-columns: 1fr; gap: 7px; margin-top: 10px; }
.card-actions form { margin: 0; }
.card-actions .sf-button { width: 100%; }
.empty-sale { grid-column: 1/-1; padding: 60px 20px; text-align: center; }
.empty-sale-icon { font-size: 64px; margin-bottom: 14px; }
.empty-sale h2 { margin: 0 0 8px; }
.empty-sale p { color: var(--sf-muted); }
.pagination { margin-top: 24px; }

/* Badge stacks */
.card-badge-stack{position:absolute;z-index:1;display:flex;flex-direction:column;gap:5px;max-width:calc(100% - 18px);pointer-events:none}
.card-badge-stack--top-right{top:9px;right:9px;align-items:flex-end}
.card-badge-stack--top-left{top:55px;left:9px;align-items:flex-start}
.card-badge-stack--bottom-right{bottom:9px;right:9px;align-items:flex-end}
.card-badge-stack--bottom-left{bottom:9px;left:9px;align-items:flex-start}
.card-badge{display:inline-flex;align-items:center;gap:4px;padding:5px 8px;font-size:10px;font-weight:800;line-height:1.2;box-shadow:0 4px 12px rgba(0,0,0,.18)}
.card-badge--pill{border-radius:999px}.card-badge--rounded{border-radius:8px}.card-badge--square{border-radius:0}
.card-badge--corner{border-radius:11px 2px 11px 2px}
.card-badge--ribbon{border-radius:3px;padding-inline:14px;clip-path:polygon(0 0,100% 0,91% 50%,100% 100%,0 100%,9% 50%)}
.card-badge--slanted{border-radius:3px;padding-inline:13px;clip-path:polygon(9% 0,100% 0,91% 100%,0 100%)}
.card-badge--hexagon{padding-inline:14px;clip-path:polygon(10% 0,90% 0,100% 50%,90% 100%,10% 100%,0 50%)}
.card-badge--burst{min-width:64px;min-height:46px;justify-content:center;text-align:center;clip-path:polygon(50% 0,61% 18%,79% 7%,82% 29%,100% 34%,86% 50%,100% 66%,82% 71%,79% 93%,61% 82%,50% 100%,39% 82%,21% 93%,18% 71%,0 66%,14% 50%,0 34%,18% 29%,21% 7%,39% 18%)}
.card-badge--ticket{border-radius:6px;padding-inline:13px;clip-path:polygon(0 0,100% 0,100% 35%,94% 50%,100% 65%,100% 100%,0 100%,0 65%,6% 50%,0 35%)}
.card-badge--outline{border:2px solid currentColor;border-radius:8px;background:transparent!important}

@media(max-width:980px){ .product-grid{grid-template-columns:repeat(3,1fr)} }
@media(max-width:720px){
  .sale-hero__inner { grid-template-columns: 1fr; }
  .sale-hero__badge { display: none; }
  .product-grid{grid-template-columns:repeat(2,1fr);gap:10px}
  .product-body{padding:10px}
}
@media(max-width:430px){ .product-grid{grid-template-columns:1fr} }
</style>
@endpush

@section('content')
<div class="sale-page">

{{-- ═══ HERO BANNER ═══ --}}
<div class="sale-hero">
  <div class="sale-hero__bg"></div>
  <div class="sale-hero__dots" aria-hidden="true">
    <span style="left:8%;animation-delay:0s;animation-duration:7s"></span>
    <span style="left:18%;animation-delay:-2s;animation-duration:9s"></span>
    <span style="left:28%;animation-delay:-4s;animation-duration:6s"></span>
    <span style="left:38%;animation-delay:-1s;animation-duration:8s"></span>
    <span style="left:50%;animation-delay:-3s;animation-duration:7s"></span>
    <span style="left:62%;animation-delay:-5s;animation-duration:9s"></span>
    <span style="left:74%;animation-delay:-2s;animation-duration:6s"></span>
    <span style="left:86%;animation-delay:-4s;animation-duration:8s"></span>
    <span style="left:94%;animation-delay:-1s;animation-duration:7s"></span>
  </div>
  <div class="sf-container">
    <div class="sale-hero__inner">
      <div class="sale-hero__copy">
        <div class="sale-hero__eyebrow">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          عروض حصرية
        </div>
        <h1 class="sale-hero__title">
          <span>تخفيضات</span> لا تُفوَّت
        </h1>
        <p class="sale-hero__sub">{{ $products->total() }} منتج بأسعار مخفضة — الكميات محدودة</p>
      </div>
      <div class="sale-hero__badge">
        <strong>%</strong>
        <span>خصم</span>
      </div>
    </div>
  </div>
</div>

{{-- ═══ PRODUCTS ═══ --}}
<div class="sf-container" style="padding-top:28px">

  <div class="sale-tools">
    <form method="get" action="{{ route('sale.index') }}">
      <select name="sort" onchange="this.form.submit()">
        <option value="" @selected(!request('sort'))>الأحدث أولاً</option>
        <option value="price_low"  @selected(request('sort')==='price_low')>السعر: الأقل أولاً</option>
        <option value="price_high" @selected(request('sort')==='price_high')>السعر: الأعلى أولاً</option>
      </select>
    </form>
    <span class="sale-count">{{ $products->total() }} منتج</span>
  </div>

  @include('partials.product-view-controls')

  <div class="product-grid" data-product-grid data-view="grid">
    @forelse($products as $product)
      @php
        $primary  = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
        $raw      = $primary?->image;
        $imageUrl = $raw ? (str_starts_with($raw,'http') ? $raw : asset('storage/'.ltrim($raw,'/'))) : null;
        $activeVariants  = $product->variants->where('is_active', true)->values();
        $saleVariant     = $activeVariants->firstWhere('is_on_sale', true);
        $variant         = $saleVariant ?? $activeVariants->first();
        $price           = (float)($variant?->price ?? $product->price ?? 0);
        $basePrice       = (float)($variant?->base_price ?? $product->price ?? 0);
        $discountPercent = $basePrice > $price ? (int) round((($basePrice - $price) / $basePrice) * 100) : 0;
        $stock           = (int)$activeVariants->sum('stock_quantity');
        $cardAssignments = $productBadgeAssignments->get($product->id, collect());
      @endphp
      <article class="product-card">
        <div class="wish">
          @auth
            <form method="post" action="{{ route('account.wishlist.toggle',$product) }}">@csrf<button type="submit" aria-label="المفضلة">♡</button></form>
          @else
            <a href="{{ route('login') }}" aria-label="المفضلة">♡</a>
          @endauth
        </div>
        <a class="product-image" href="{{ route('products.show',$product) }}">
          @if($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $product->name_ar }}" loading="lazy"
                 onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
          @else
            <span class="product-fallback">👜</span>
          @endif
          @if($discountPercent > 0)
            <span class="badge-sale">خصم {{ $discountPercent }}%</span>
          @endif
          @php
            $autoNew = $product->is_new || ($product->created_at && $product->created_at->gt(now()->subDays((int) (config('storefront.storefront.new_days') ?: 30))));
            $hasCustomNewBadge = $cardAssignments->contains(fn ($assignment) => $assignment->badge?->type === 'new');
            $stateTop = $discountPercent > 0 ? 48 : 11;
          @endphp
          @if($stock <= 0)<span class="badge-new badge-soldout" style="top:{{ $stateTop }}px;background:#2b2b2b">سولد أوت</span>@elseif($autoNew && ! $hasCustomNewBadge)<span class="badge-new" style="top:{{ $stateTop }}px;background:var(--sf-accent,#c8102e)">جديد</span>@endif
          @foreach(['top_right','top_left','bottom_right','bottom_left'] as $bp)
            @php $pa = $cardAssignments->filter(fn($a) => $a->badge && $a->badge->position === $bp); @endphp
            @if($pa->isNotEmpty())
              <span class="card-badge-stack card-badge-stack--{{ str_replace('_','-',$bp) }}">
                @foreach($pa as $a)
                  @php $cs = in_array($a->badge->shape,['pill','rounded','square','corner','ribbon','slanted','hexagon','burst','ticket','outline'],true) ? $a->badge->shape : 'pill'; @endphp
                  <span class="card-badge card-badge--{{ $cs }}" style="background-color:{{ $a->badge->background_color }};color:{{ $a->badge->text_color }}">
                    @if(!empty($a->badge->icon))<span>{{ $a->badge->icon }}</span>@endif
                    <span>{{ $a->badge->name_ar }}</span>
                  </span>
                @endforeach
              </span>
            @endif
          @endforeach
        </a>
        <div class="product-body">
          <div class="product-category">{{ $product->category?->name_ar ?? 'منتجات' }}</div>
          <a href="{{ route('products.show',$product) }}"><h2>{{ $product->name_ar }}</h2></a>
          @if($product->name_en)<div class="en">{{ $product->name_en }}</div>@endif
          <div class="price-row">
            <span class="price" data-omr-price="{{ $price }}">{{ number_format($price,3) }} <x-omr-symbol /></span>
            @if($basePrice > $price)
              <span class="compare" data-omr-price="{{ $basePrice }}">{{ number_format($basePrice,3) }} <x-omr-symbol /></span>
              <span class="discount-pill">وفري {{ $discountPercent }}%</span>
            @endif
          </div>
          <div class="stock" data-i18n-ar="{{ $stock > 0 ? 'متوفر' : 'غير متوفر' }}" data-i18n-en="{{ $stock > 0 ? 'In stock' : 'Out of stock' }}">{{ $stock > 0 ? 'متوفر' : 'غير متوفر' }}</div>
          <div class="card-actions">
            @if($activeVariants->count() === 1 && $stock > 0)
              <form method="post" action="{{ route('cart.add') }}">@csrf
                <input type="hidden" name="product_variant_id" value="{{ $variant->id }}">
                <input type="hidden" name="quantity" value="1">
                <button class="sf-button sf-button--primary" type="submit">إضافة إلى السلة</button>
              </form>
            @else
              <a class="sf-button sf-button--primary" href="{{ route('products.show',$product) }}">
                {{ $stock > 0 ? 'اختيار اللون / المقاس' : 'عرض المنتج' }}
              </a>
            @endif
          </div>
        </div>
      </article>
    @empty
      <div class="empty-sale">
        <div class="empty-sale-icon">🏷️</div>
        <h2>لا توجد تخفيضات متاحة حالياً</h2>
        <p>تابعينا للحصول على أحدث العروض الحصرية.</p>
        <a class="sf-button sf-button--primary" href="{{ route('products.index') }}" style="margin-top:18px;display:inline-flex">
          تصفح جميع المنتجات
        </a>
      </div>
    @endforelse
  </div>

  <div class="pagination">{{ $products->links('vendor.pagination.custom') }}</div>
</div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/lamset-experience.js') }}?v=20261218-gold4"></script>
@endpush
