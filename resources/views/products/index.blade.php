@extends('layouts.store')

@php
    $seoCat = (request()->filled('category') && ctype_digit((string) request('category')))
        ? \App\Models\Category::where('is_active', true)->find((int) request('category'))
        : null;
@endphp
@section('title', $seoCat ? ($seoCat->name_ar . ' | لمسة أنوثة') : 'المنتجات | لمسة أنوثة')
@section('meta_description', $seoCat
    ? \Illuminate\Support\Str::limit(strip_tags($seoCat->description_ar ?: ('تسوقي ' . $seoCat->name_ar . ' من لمسة أنوثة: تشكيلة أنيقة من الحقائب والأحذية والإكسسوارات.')), 155)
    : 'اكتشفي جميع منتجات لمسة أنوثة من الحقائب والأحذية والإكسسوارات.')

@push('styles')
<style>
.shop-page{padding:34px 0 64px}.shop-head{padding:30px;border:1px solid var(--sf-border);background:linear-gradient(135deg,var(--sf-surface),var(--sf-surface-2));border-radius:22px;margin-bottom:22px}.shop-head small{color:var(--sf-accent);font-weight:800}.shop-head h1{font-size:clamp(32px,5vw,54px);margin:7px 0 8px}.shop-head p{margin:0;color:var(--sf-muted);max-width:700px}
.shop-tools{display:grid;grid-template-columns:1fr 220px;gap:10px;margin:18px 0}.shop-tools input,.shop-tools select{width:100%;min-height:46px;border:1px solid var(--sf-border);border-radius:12px;background:var(--sf-surface);color:var(--sf-text);padding:0 13px}.category-pills{display:flex;gap:8px;overflow:auto;padding-bottom:14px}.category-pills a{white-space:nowrap;padding:9px 14px;border:1px solid var(--sf-border);border-radius:999px;background:var(--sf-surface);font-size:13px}.category-pills a.active,.category-pills a:hover{border-color:var(--sf-accent);color:var(--sf-accent)}
.shop-meta{display:flex;justify-content:space-between;gap:12px;color:var(--sf-muted);font-size:13px;margin:4px 0 16px}.product-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}.product-card{position:relative;background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:18px;overflow:hidden}.product-image{position:relative;aspect-ratio:1/1;background:var(--sf-surface-2);display:grid;place-items:center;overflow:hidden}.product-image img{width:100%;height:100%;object-fit:cover;transition:.25s}.product-card:hover .product-image img{transform:scale(1.025)}.product-fallback{font-size:58px}.badge-new{position:absolute;top:11px;right:11px;background:var(--sf-accent);color:#fff;padding:5px 9px;border-radius:999px;font-size:11px;font-weight:800}.wish{position:absolute;top:10px;left:10px;z-index:2}.wish form{margin:0}.wish button,.wish a{width:38px;height:38px;display:grid;place-items:center;border:1px solid rgba(0,0,0,.08);border-radius:50%;background:rgba(255,255,255,.94);color:#111;font-size:20px;cursor:pointer}.product-body{padding:13px}.product-category{font-size:11px;color:var(--sf-accent);margin-bottom:4px}.product-body h2{font-size:15px;line-height:1.5;margin:0;min-height:45px}.product-body .en{font-size:12px;color:var(--sf-muted);margin-top:2px}.price-row{display:flex;gap:8px;align-items:center;margin:11px 0}.price{font-weight:900}.compare{font-size:12px;color:var(--sf-muted);text-decoration:line-through}.stock{font-size:11px;color:var(--sf-muted)}.card-actions{display:grid;grid-template-columns:1fr;gap:7px}.card-actions form{margin:0}.card-actions .sf-button{width:100%}.pagination{margin-top:24px}.empty-products{grid-column:1/-1;padding:46px 18px;text-align:center;border:1px dashed var(--sf-border);border-radius:18px;color:var(--sf-muted)}
.card-badge-stack{position:absolute;z-index:1;display:flex;flex-direction:column;gap:5px;max-width:calc(100% - 18px);pointer-events:none}.card-badge-stack--top-right{top:9px;right:9px;align-items:flex-end}.card-badge-stack--top-left{top:55px;left:9px;align-items:flex-start}.card-badge-stack--bottom-right{bottom:9px;right:9px;align-items:flex-end}.card-badge-stack--bottom-left{bottom:9px;left:9px;align-items:flex-start}
.card-badge{display:inline-flex;align-items:center;gap:4px;padding:5px 8px;font-size:10px;font-weight:800;line-height:1.2;box-shadow:0 4px 12px rgba(0,0,0,.18)}.card-badge--pill{border-radius:999px}.card-badge--rounded{border-radius:8px}.card-badge--square{border-radius:0}.card-badge--corner{border-radius:11px 2px 11px 2px}.card-badge--ribbon{border-radius:3px;padding-inline:14px;clip-path:polygon(0 0,100% 0,91% 50%,100% 100%,0 100%,9% 50%)}.card-badge--slanted{border-radius:3px;padding-inline:13px;clip-path:polygon(9% 0,100% 0,91% 100%,0 100%)}.card-badge--hexagon{padding-inline:14px;clip-path:polygon(10% 0,90% 0,100% 50%,90% 100%,10% 100%,0 50%)}.card-badge--burst{min-width:64px;min-height:46px;justify-content:center;text-align:center;clip-path:polygon(50% 0,61% 18%,79% 7%,82% 29%,100% 34%,86% 50%,100% 66%,82% 71%,79% 93%,61% 82%,50% 100%,39% 82%,21% 93%,18% 71%,0 66%,14% 50%,0 34%,18% 29%,21% 7%,39% 18%)}.card-badge--ticket{border-radius:6px;padding-inline:13px;clip-path:polygon(0 0,100% 0,100% 35%,94% 50%,100% 65%,100% 100%,0 100%,0 65%,6% 50%,0 35%)}.card-badge--outline{border:2px solid currentColor;border-radius:8px;background:transparent!important}
@media(max-width:980px){.product-grid{grid-template-columns:repeat(3,1fr)}}@media(max-width:720px){.shop-tools{grid-template-columns:1fr}.product-grid{grid-template-columns:repeat(2,1fr);gap:10px}.product-body{padding:10px}}@media(max-width:430px){.product-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<section class="shop-page">
<div class="sf-container">
    <div class="shop-head">
        <small data-i18n-ar="أناقة مختارة لكِ" data-i18n-en="Elegance selected for you">أناقة مختارة لكِ</small>
        <h1 data-i18n-ar="جميع المنتجات" data-i18n-en="All products">جميع المنتجات</h1>
        <p data-i18n-ar="اكتشفي تشكيلتنا المختارة بعناية لتكمّل إطلالتك." data-i18n-en="Discover our carefully selected collection for your look.">اكتشفي تشكيلتنا المختارة بعناية لتكمّل إطلالتك.</p>
    </div>

    <form method="get" action="{{ route('products.index') }}" class="shop-tools">
        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحثي باسم المنتج، اللون، المقاس أو SKU...">
        <select name="sort" onchange="this.form.submit()">
            <option value="" @selected(!request('sort'))>الأحدث أولاً</option>
            <option value="newest" @selected(request('sort')==='newest')>وصل حديثًا</option>
            <option value="featured" @selected(request('sort')==='featured')>المميزة</option>
            <option value="best_selling" @selected(request('sort')==='best_selling')>الأكثر طلبًا</option>
            <option value="price_low" @selected(request('sort')==='price_low')>السعر: الأقل أولاً</option>
            <option value="price_high" @selected(request('sort')==='price_high')>السعر: الأعلى أولاً</option>
            <option value="oldest" @selected(request('sort')==='oldest')>الأقدم</option>
        </select>
    </form>

    <div class="category-pills">
        <a class="{{ request('category') ? '' : 'active' }}" href="{{ route('products.index', array_filter(['q'=>request('q'),'sort'=>request('sort')])) }}">الكل</a>
        @foreach($categories as $category)
            <a class="{{ (int)request('category') === (int)$category->id ? 'active' : '' }}" href="{{ route('products.index', array_filter(['category'=>$category->id,'q'=>request('q'),'sort'=>request('sort')])) }}">{{ $category->name_ar }}</a>
        @endforeach
    </div>

    <div class="shop-meta">
        <span>عدد النتائج: {{ $products->total() }}</span>
        <span>الأسعار بالريال العُماني</span>
    </div>

    @include('partials.product-view-controls')
        <div class="product-grid" data-product-grid data-view="grid">
        @forelse($products as $product)
            @php
                $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                $raw = $primary?->image;
                $imageUrl = $raw ? (str_starts_with($raw,'http') ? $raw : asset('storage/'.ltrim($raw,'/'))) : null;
                $activeVariants = $product->variants->where('is_active', true)->values();
                $variant = $activeVariants->first();
                $price = $variant?->price !== null ? (float)$variant->price : (float)$product->price;
                $basePrice = $variant?->base_price !== null ? (float)$variant->base_price : (float)$product->price;
                $isSale = $variant?->is_on_sale ?? false;
                $discountPercent = $isSale && $basePrice > 0 ? (int) round((($basePrice - $price) / $basePrice) * 100) : 0;
                $compare = max((float)($product->compare_price ?? 0), $isSale ? $basePrice : 0);
                $stock = (int)$activeVariants->sum('stock_quantity');
                $cardAssignments = $productBadgeAssignments->get($product->id, collect());
                $hasCustomNewBadge = $cardAssignments->contains(
                    fn ($assignment) => $assignment->badge?->type === 'new'
                );
            @endphp
            <article class="product-card">
                <div class="wish">
                    @auth
                        <form method="post" action="{{ route('account.wishlist.toggle', $product) }}">@csrf<button type="submit" aria-label="المفضلة">♡</button></form>
                    @else
                        <a href="{{ route('login') }}" aria-label="المفضلة">♡</a>
                    @endauth
                </div>
                <a class="product-image" href="{{ route('products.show',$product) }}">
                    @if($imageUrl)<img src="{{ $imageUrl }}" alt="{{ $product->name_ar }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">@else<span class="product-fallback">👜</span>@endif
                    @once<style>.badge-soldout{background:#2b2b2b!important;color:#fff!important}.product-image:has(.badge-soldout) img{filter:grayscale(.55);opacity:.72}</style>@endonce
                    @php $autoNew = $product->is_new || ($product->created_at && $product->created_at->gt(now()->subDays((int) (config('storefront.storefront.new_days') ?: 30)))); @endphp
                    @if($stock <= 0)<span class="badge-new badge-soldout">سولد أوت</span>@elseif($autoNew && ! $hasCustomNewBadge)<span class="badge-new">جديد</span>@endif
                    @if($isSale)<span class="badge-new" style="top:48px;background:#14804a">خصم {{ $discountPercent }}%</span>@endif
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
                    <div class="product-category">{{ $product->category?->name_ar ?? 'منتجات' }}</div>
                    <a href="{{ route('products.show',$product) }}"><h2 data-i18n-ar="{{ $product->name_ar }}" data-i18n-en="{{ $product->name_en ?: $product->name_ar }}">{{ $product->name_ar }}</h2></a>
                    @if($product->name_en)<div class="en">{{ $product->name_en }}</div>@endif
                    <div class="price-row">
    <span class="price" data-omr-price="{{ $price }}">{{ number_format($price,3) }} <x-omr-symbol /></span>
    @if($compare > $price)<span class="compare" data-omr-price="{{ $compare }}">{{ number_format($compare,3) }} <x-omr-symbol /></span>@endif
</div>
                    <div class="stock" data-i18n-ar="{{ $stock > 0 ? 'متوفر في المخزون' : 'غير متوفر حاليًا' }}" data-i18n-en="{{ $stock > 0 ? 'In stock' : 'Currently unavailable' }}">{{ $stock > 0 ? 'متوفر في المخزون' : 'غير متوفر حاليًا' }}</div>
                    <div class="card-actions" style="margin-top:10px">
                        @if($activeVariants->count() === 1 && $stock > 0)
                            <form method="post" action="{{ route('cart.add') }}">@csrf<input type="hidden" name="product_variant_id" value="{{ $variant->id }}"><input type="hidden" name="quantity" value="1"><button class="sf-button sf-button--primary" type="submit">إضافة إلى السلة</button></form>
                        @else
                            <a class="sf-button sf-button--primary" href="{{ route('products.show',$product) }}">{{ $stock > 0 ? 'اختيار اللون / المقاس' : 'عرض المنتج' }}</a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-products">لا توجد منتجات مطابقة حاليًا.</div>
        @endforelse
    </div>

    <div class="pagination">{{ $products->links('vendor.pagination.custom') }}</div>
</div>
</section>
@endsection
