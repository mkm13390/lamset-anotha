@extends('layouts.store')

@section('title', ($product->name_ar ?? 'المنتج') . ' | لمسة أنوثة')

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->description_ar ?: (($product->name_ar ?? 'المنتج') . ' - ' . ($product->category->name_ar ?? 'منتجات') . ' من لمسة أنوثة. تسوقي الآن عبر المتجر الإلكتروني.')), 155))

@section('meta')
    @if($product->images->first())
        @php $ogImg = $product->images->firstWhere('is_primary', true) ?? $product->images->first(); @endphp
        <meta property="og:image" content="{{ str_starts_with($ogImg->image ?? '', 'http') ? $ogImg->image : asset('storage/' . ltrim($ogImg->image ?? '', '/')) }}">
    @endif
    <meta property="og:title" content="{{ $product->name_ar ?? '' }}">
    <meta property="og:type" content="product">
    {{-- seo-product-schema --}}
    @php
        $sv = $product->variants->where('is_active', true);
        $sPrices = $sv->pluck('price')->filter(fn ($x) => $x > 0);
        $sPrice = $sPrices->count() ? $sPrices->min() : $product->price;
        $sImgs = $product->images->map(fn ($i) => str_starts_with($i->image ?? '', 'http') ? $i->image : asset('storage/' . ltrim($i->image ?? '', '/')))->values()->all();
        $sLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name_ar,
            'description' => trim(strip_tags($product->description_ar ?: $product->name_ar)),
            'sku' => $product->sku ?: (string) $product->id,
            'image' => $sImgs,
            'brand' => ['@type' => 'Brand', 'name' => 'لمسة أنوثة'],
            'offers' => [
                '@type' => 'Offer',
                'url' => 'https://store.lamstanotha.com/products/' . $product->id,
                'priceCurrency' => 'OMR',
                'price' => number_format((float) $sPrice, 3, '.', ''),
                'availability' => $sv->sum('stock_quantity') > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($sLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
<style>
/* ═══════════════════════════════════════
   صفحة المنتج — Product Show Page
   يستخدم متغيّرات --sf-* من نظام الثيم
   ═══════════════════════════════════════ */

.ps-wrap{width:min(1200px,94%);margin:0 auto;padding:24px 0 60px}

/* Breadcrumb */
.ps-crumb{display:flex;gap:6px;align-items:center;color:var(--sf-muted);font-size:13px;margin-bottom:20px;flex-wrap:wrap}
.ps-crumb a:hover{color:var(--sf-primary)}
.ps-crumb span{color:var(--sf-muted)}

/* Product layout grid */
.ps-grid{display:grid;grid-template-columns:1fr 1fr;gap:28px;align-items:start}

/* Gallery */
.ps-gallery{position:sticky;top:90px}
.ps-main-img{position:relative;border-radius:16px;overflow:hidden;background:var(--sf-surface-2);aspect-ratio:1;cursor:zoom-in}
.ps-main-img img{width:100%;height:100%;object-fit:cover;transition:.3s ease}
.ps-main-img:hover img{transform:scale(1.04)}
.ps-placeholder{display:flex;align-items:center;justify-content:center;font-size:72px;color:var(--sf-muted);aspect-ratio:1;border-radius:16px;background:var(--sf-surface-2)}
.ps-thumbs{display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-top:10px}
.ps-thumb{border:2px solid transparent;border-radius:10px;overflow:hidden;cursor:pointer;padding:0;background:var(--sf-surface-2);aspect-ratio:1;transition:.18s}
.ps-thumb img{width:100%;height:100%;object-fit:cover}
.ps-thumb.active,.ps-thumb:hover{border-color:var(--sf-primary)}

/* Badge stack on image */
.ps-badge-stack{position:absolute;display:flex;flex-direction:column;gap:4px;z-index:4}
.ps-badge-stack--top-right{top:12px;inset-inline-end:12px;align-items:flex-end}
.ps-badge-stack--top-left{top:12px;inset-inline-start:12px}
.ps-badge-stack--bottom-right{bottom:12px;inset-inline-end:12px;align-items:flex-end}
.ps-badge-stack--bottom-left{bottom:12px;inset-inline-start:12px}

/* Lightbox */
.ps-lightbox{display:none;position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:9000;align-items:center;justify-content:center;cursor:zoom-out}
.ps-lightbox.open{display:flex}
.ps-lightbox img{max-width:92vw;max-height:92vh;border-radius:12px;object-fit:contain}
.ps-lightbox-close{position:fixed;top:18px;inset-inline-end:22px;font-size:32px;color:#fff;background:none;border:0;cursor:pointer;line-height:1;z-index:9001}

/* Details panel */
.ps-details{display:flex;flex-direction:column;gap:14px}
.ps-category{font-size:12px;color:var(--sf-muted);text-transform:uppercase;letter-spacing:.06em}
.ps-title{font-size:clamp(22px,3vw,30px);font-weight:700;line-height:1.3;margin:0}
.ps-sku{font-size:12px;color:var(--sf-muted)}

/* Price */
.ps-price-row{display:flex;align-items:center;flex-wrap:wrap;gap:10px}
.ps-price{font-size:clamp(24px,3vw,32px);font-weight:700;color:var(--sf-primary)}
.ps-compare{font-size:18px;color:var(--sf-muted);text-decoration:line-through}
.ps-badge-sale{padding:4px 10px;border-radius:20px;background:var(--sf-primary);color:#fff;font-size:11px;font-weight:700}
.ps-badge-new{padding:4px 10px;border-radius:20px;background:var(--sf-success,#14804a);color:#fff;font-size:11px;font-weight:700}

/* Description */
.ps-desc{font-size:14px;line-height:1.75;color:var(--sf-muted);max-height:120px;overflow:hidden;position:relative;transition:.4s}
.ps-desc.expanded{max-height:none}
.ps-desc-toggle{font-size:13px;color:var(--sf-primary);background:none;border:0;cursor:pointer;padding:0}

/* Options */
.ps-option{display:flex;flex-direction:column;gap:8px}
.ps-option-label{font-size:13px;font-weight:600;display:flex;gap:6px;align-items:center}
.ps-option-label small{font-weight:400;color:var(--sf-primary)}
.ps-choices{display:flex;flex-wrap:wrap;gap:8px}
.ps-choice{padding:8px 16px;border:1.5px solid var(--sf-border);border-radius:9px;background:var(--sf-surface);color:var(--sf-text);font-size:13px;cursor:pointer;transition:.18s;line-height:1}
.ps-choice:hover{border-color:var(--sf-primary);color:var(--sf-primary)}
.ps-choice.active{border-color:var(--sf-primary);background:var(--sf-primary);color:#fff}
.ps-choice.unavail{opacity:.38;cursor:not-allowed;border-style:dashed}

/* Color swatches */
.ps-color-choice{display:flex;align-items:center;gap:7px;padding:7px 12px}
.ps-dot{width:18px;height:18px;border-radius:50%;border:1.5px solid rgba(0,0,0,.12);flex-shrink:0}
.ps-color-thumb{width:28px;height:28px;border-radius:6px;object-fit:cover;flex-shrink:0}

/* Selection summary */
.ps-summary{font-size:13px;color:var(--sf-muted);min-height:1.2em}

/* Stock status */
.ps-stock{font-size:13px;padding:9px 14px;border-radius:9px;background:var(--sf-surface-2)}
.ps-stock.ok{color:var(--sf-success,#14804a)}
.ps-stock.low{color:var(--sf-warning,#e88900)}
.ps-stock.out{color:var(--sf-danger,var(--sf-primary))}

/* Quantity */
.ps-qty-row{display:flex;align-items:center;gap:10px}
.ps-qty-label{font-size:13px;font-weight:600;white-space:nowrap}
.ps-qty-ctrl{display:flex;align-items:center;border:1.5px solid var(--sf-border);border-radius:10px;overflow:hidden}
.ps-qty-ctrl button{width:38px;height:40px;border:0;background:var(--sf-surface-2);color:var(--sf-text);font-size:18px;cursor:pointer;transition:.15s}
.ps-qty-ctrl button:hover{background:var(--sf-primary);color:#fff}
.ps-qty-ctrl input{width:50px;height:40px;border:0;border-right:1.5px solid var(--sf-border);border-left:1.5px solid var(--sf-border);text-align:center;background:var(--sf-surface);color:var(--sf-text);font-size:14px;font-weight:600;-moz-appearance:textfield}
.ps-qty-ctrl input::-webkit-outer-spin-button,.ps-qty-ctrl input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}

/* Actions */
.ps-actions{display:flex;gap:10px}
.ps-btn-cart{flex:1;height:50px;border:0;border-radius:12px;background:var(--sf-primary);color:#fff;font-size:15px;font-weight:700;cursor:pointer;transition:.2s;display:flex;align-items:center;justify-content:center;gap:8px}
.ps-btn-cart:hover{opacity:.88}
.ps-btn-cart:disabled{opacity:.4;cursor:not-allowed}
.ps-btn-wish{width:50px;height:50px;border:1.5px solid var(--sf-border);border-radius:12px;background:var(--sf-surface);color:var(--sf-text);font-size:20px;cursor:pointer;transition:.2s;display:flex;align-items:center;justify-content:center}
.ps-btn-wish:hover,.ps-btn-wish.active{border-color:var(--sf-primary);color:var(--sf-primary)}
.ps-btn-wish.active{background:color-mix(in srgb,var(--sf-primary) 10%,transparent)}
.ps-btn-reserve{flex:1;height:50px;border:0;border-radius:12px;background:var(--sf-success,#14804a);color:#fff;font-size:14px;font-weight:700;cursor:pointer;transition:.2s}
.ps-btn-reserve:hover{opacity:.88}
.ps-btn-reserve:disabled{opacity:.4;cursor:not-allowed}

/* Feedback message */
.ps-msg{display:none;padding:11px 14px;border-radius:9px;font-size:13px;margin-top:4px}
.ps-msg.error{background:color-mix(in srgb,var(--sf-primary) 10%,transparent);color:var(--sf-primary);display:block}
.ps-msg.success{background:color-mix(in srgb,var(--sf-success,#14804a) 12%,transparent);color:var(--sf-success,#14804a);display:block}

/* Trust badges */
.ps-trust{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:4px}
.ps-trust-item{padding:12px;background:var(--sf-surface-2);border-radius:10px;text-align:center;font-size:12px;color:var(--sf-muted)}
.ps-trust-item strong{display:block;color:var(--sf-text);margin-bottom:4px;font-size:13px}
.ps-trust-item span{font-size:20px;display:block;margin-bottom:5px}

/* Reservation modal */
.ps-modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.58);z-index:8000;align-items:center;justify-content:center;padding:16px}
.ps-modal.open{display:flex}
.ps-modal-box{background:var(--sf-surface);color:var(--sf-text);width:min(100%,460px);border-radius:18px;padding:24px;box-shadow:0 24px 60px rgba(0,0,0,.35);max-height:90vh;overflow:auto}
.ps-modal-box h3{margin:0 0 16px;font-size:18px}
.ps-modal-field{margin-bottom:12px}
.ps-modal-field label{display:block;font-size:13px;margin-bottom:6px;font-weight:500}
.ps-modal-field input{width:100%;padding:11px 14px;border:1.5px solid var(--sf-border);border-radius:9px;background:var(--sf-surface-2);color:var(--sf-text);font-size:14px;outline:0;transition:.15s}
.ps-modal-field input:focus{border-color:var(--sf-primary)}
.ps-modal-actions{display:flex;gap:9px;margin-top:16px}
.ps-modal-actions button{flex:1;padding:12px;border:0;border-radius:9px;cursor:pointer;font-weight:700;font-size:14px}
.ps-modal-submit{background:var(--sf-success,#14804a);color:#fff}
.ps-modal-cancel{background:var(--sf-surface-2);color:var(--sf-text)}
.ps-modal-feedback{margin-top:10px;font-size:14px;min-height:1.4em}

@media(max-width:860px){
    .ps-grid{grid-template-columns:1fr}
    .ps-gallery{position:static}
}
@media(max-width:520px){
    .ps-thumbs{grid-template-columns:repeat(4,1fr)}
    .ps-trust{grid-template-columns:1fr}
}
</style>

<div class="ps-wrap">

    {{-- ─── Breadcrumb ─────────────────────────────────── --}}
    <nav class="ps-crumb" aria-label="مسار التنقل">
        <a href="{{ url('/') }}" data-i18n-ar="الرئيسية" data-i18n-en="Home">الرئيسية</a>
        <span>‹</span>
        <a href="{{ route('products.index') }}" data-i18n-ar="المنتجات" data-i18n-en="Products">المنتجات</a>
        @if($product->category)
            <span>‹</span>
            <span>{{ $product->category->name_ar ?? '' }}</span>
        @endif
        <span>‹</span>
        <span>{{ $product->name_ar ?? '' }}</span>
    </nav>

    {{-- ─── Product Grid ────────────────────────────────── --}}
    <div class="ps-grid">

        {{-- Gallery --}}
        <div class="ps-gallery">
            @php
                $mainImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                $imagePath = null;
                if ($mainImage && !empty($mainImage->image)) {
                    $imagePath = str_starts_with($mainImage->image, 'http')
                        ? $mainImage->image
                        : asset('storage/' . ltrim($mainImage->image, '/'));
                }
            @endphp

            <div class="ps-main-img" id="psMainImageBox" @if($imagePath) onclick="psOpenLightbox('{{ $imagePath }}')" @endif>
                @if($imagePath)
                    <img id="psMainImg" src="{{ $imagePath }}" alt="{{ $product->name_ar }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                @else
                    <div class="ps-placeholder">🛍️</div>
                @endif

                {{-- Custom product badges --}}
                @php
                    $badgeAssignments = collect($productBadgeAssignments ?? []);
                    $badgePositions = ['top_right','top_left','bottom_right','bottom_left'];
                @endphp
                @foreach($badgePositions as $bp)
                    @php $posAsgn = $badgeAssignments->filter(fn($a) => $a->badge && $a->badge->position === $bp); @endphp
                    @if($posAsgn->isNotEmpty())
                        <div class="ps-badge-stack ps-badge-stack--{{ str_replace('_','-',$bp) }}">
                            @foreach($posAsgn as $asgn)
                                @php $b = $asgn->badge; $bShape = in_array($b->shape,['pill','rounded','square','corner','ribbon','slanted','hexagon','burst','ticket','outline'],true) ? $b->shape : 'pill'; @endphp
                                <span class="product-custom-badge product-custom-badge--{{ $bShape }}"
                                      data-product-badge
                                      data-variant-id="{{ $asgn->product_variant_id ?? '' }}"
                                      style="background-color:{{ $b->background_color }};color:{{ $b->text_color }}"
                                      @if($asgn->product_variant_id) hidden @endif>
                                    @if(!empty($b->icon))<span>{{ $b->icon }}</span>@endif
                                    <span>{{ $b->name_ar }}</span>
                                </span>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </div>

            @if($product->images->count() > 1)
                <div class="ps-thumbs">
                    @foreach($product->images as $idx => $img)
                        @if(!empty($img->image))
                            @php $tp = str_starts_with($img->image,'http') ? $img->image : asset('storage/'.ltrim($img->image,'/')); @endphp
                            <button class="ps-thumb {{ $idx===0?'active':'' }}" type="button"
                                    data-image="{{ $tp }}"
                                    onclick="psSwitchImage(this,'{{ $tp }}')">
                                <img src="{{ $tp }}" alt="{{ $product->name_ar }}" loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                            </button>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Details --}}
        <div class="ps-details">

            @if($product->category)
                <p class="ps-category">{{ $product->category->name_ar ?? '' }}</p>
            @endif

            <h1 class="ps-title" id="psProductName" data-i18n-ar="{{ $product->name_ar }}" data-i18n-en="{{ $product->name_en ?: $product->name_ar }}">{{ $product->name_ar ?? '' }}</h1>

            <p class="ps-sku">SKU: <span id="psSku">{{ $product->sku ?? '—' }}</span></p>

            {{-- Price --}}
            <div class="ps-price-row">
                <span class="ps-price" id="psPrice" data-omr-price="{{ $product->price ?? 0 }}"></span>
                @if(!empty($product->compare_price) && $product->compare_price > $product->price)
                    <span class="ps-compare" data-omr-price="{{ $product->compare_price }}"></span>
                    <span class="ps-badge-sale">خصم</span>
                @endif
                @php
                    $__showStock = (int) $product->variants->where('is_active', true)->sum('stock_quantity');
                    $__showNew = !empty($product->is_new) || ($product->created_at && $product->created_at->gt(now()->subDays((int) (config('storefront.storefront.new_days') ?: 30))));
                @endphp
                @if($__showStock <= 0)
                    <span class="ps-badge-new" style="background:#6b6b6b">سولد أوت</span>
                @elseif($__showNew)
                    <span class="ps-badge-new">جديد</span>
                @endif
            </div>

            {{-- Description --}}
            @if(!empty($product->description_ar))
                <div class="ps-desc" id="psDesc">
                    {!! nl2br(e($product->description_ar)) !!}
                </div>
                <button class="ps-desc-toggle" id="psDescToggle" onclick="psToggleDesc()">عرض المزيد ↓</button>
            @endif

            {{-- Variants --}}
            @php
                $activeVariants = $product->variants->where('is_active', true)->values();
                $colors = $activeVariants->filter(fn($v)=>!empty($v->color_name_ar))->unique('color_name_ar')->values();
                $sizes  = $activeVariants->filter(fn($v)=>!empty($v->size))->pluck('size')->unique()->values();
            @endphp

            @if($colors->count())
                <div class="ps-option">
                    <div class="ps-option-label">
                        <span data-i18n-ar="اللون" data-i18n-en="Color">اللون</span>
                        <small id="psColorLabel"></small>
                    </div>
                    <div class="ps-choices" id="psColorChoices">
                        @foreach($colors as $color)
                            @php
                                $ci = $color->image ?? null;
                                $ciUrl = $ci ? (str_starts_with($ci,'http') ? $ci : asset('storage/'.ltrim($ci,'/'))) : null;
                            @endphp
                            <button type="button" class="ps-choice ps-color-choice" data-color="{{ $color->color_name_ar }}">
                                @if($ciUrl)
                                    <img class="ps-color-thumb" src="{{ $ciUrl }}" alt="{{ $color->color_name_ar }}" loading="lazy" decoding="async"
                                         onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                                @elseif(!empty($color->color_code))
                                    <span class="ps-dot" style="background:{{ $color->color_code }}"></span>
                                @else
                                    <span class="ps-dot" style="background:#d8d8d8"></span>
                                @endif
                                <span>{{ $color->color_name_ar }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($sizes->count())
                <div class="ps-option">
                    <div class="ps-option-label">
                        <span data-i18n-ar="المقاس" data-i18n-en="Size">المقاس</span>
                        <small id="psSizeLabel"></small>
                    </div>
                    <div class="ps-choices" id="psSizeChoices">
                        @foreach($sizes as $size)
                            <button type="button" class="ps-choice" data-size="{{ $size }}">{{ $size }}</button>
                        @endforeach
                    </div>
                    <a href="{{ url('/guide/shoes') }}" style="display:inline-block;margin-top:10px;padding:6px 0;font-size:14px;text-decoration:underline" data-i18n-ar="كيف أختار مقاسي؟" data-i18n-en="How do I choose my size?">كيف أختار مقاسي؟</a>
                </div>
            @endif

            <p class="ps-summary" id="psSummary">اختاري الخيارات المتاحة.</p>

            <div class="ps-stock" id="psStock">اختاري اللون والمقاس لمعرفة التوفر.</div>

            {{-- Quantity + Actions --}}
            <form id="psForm" novalidate>
                @csrf
                <input type="hidden" id="psVariantId" name="product_variant_id" value="">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <div class="ps-qty-row" style="margin-bottom:12px">
                    <span class="ps-qty-label" data-i18n-ar="الكمية" data-i18n-en="Qty">الكمية</span>
                    <div class="ps-qty-ctrl">
                        <button type="button" onclick="psQtyChange(-1)" aria-label="تقليل">−</button>
                        <input type="number" id="psQty" name="quantity" value="1" min="1" max="99" readonly>
                        <button type="button" onclick="psQtyChange(1)" aria-label="زيادة">+</button>
                    </div>
                </div>

                <div class="ps-actions">
                    <button class="ps-btn-cart" id="psAddCart" type="button" disabled onclick="psAddToCart()">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 8V6a5 5 0 0 1 10 0v2h2a1 1 0 0 1 1 1l-1 11a1 1 0 0 1-1 .9H6A1 1 0 0 1 5 20L4 9a1 1 0 0 1 1-1h2Z"/></svg>
                        <span data-i18n-ar="أضيفي للسلة" data-i18n-en="Add to cart">أضيفي للسلة</span>
                    </button>

                    @if(config('storefront.storefront.enable_product_reservations', false))
                        <button class="ps-btn-reserve" id="psReserveBtn" type="button" disabled onclick="psOpenModal()">
                            <span data-i18n-ar="احجزي المنتج" data-i18n-en="Reserve">احجزي المنتج</span>
                        </button>
                    @endif

                    <button class="ps-btn-wish {{ auth()->check() && (auth()->user()->wishlists()->where('product_id',$product->id)->exists()) ? 'active' : '' }}"
                            id="psWishBtn" type="button" onclick="psToggleWish()"
                            aria-label="{{ auth()->check() && (auth()->user()->wishlists()->where('product_id',$product->id)->exists()) ? 'إزالة من المفضلة' : 'إضافة للمفضلة' }}">
                        {{ auth()->check() && (auth()->user()->wishlists()->where('product_id',$product->id)->exists()) ? '♥' : '♡' }}
                    </button>
                </div>

                <div class="ps-msg" id="psMsg" role="status" aria-live="polite"></div>
            </form>

            {{-- Trust --}}
            <div class="ps-trust">
                <div class="ps-trust-item"><span>🔒</span><strong data-i18n-ar="دفع آمن" data-i18n-en="Secure">دفع آمن</strong><span style="font-size:12px" data-i18n-ar="تشفير كامل" data-i18n-en="Fully encrypted">تشفير كامل</span></div>
                <div class="ps-trust-item"><span>🚚</span><strong data-i18n-ar="توصيل سريع" data-i18n-en="Fast delivery">توصيل سريع</strong><span style="font-size:12px" data-i18n-ar="لجميع المحافظات" data-i18n-en="All governorates">لجميع المحافظات</span></div>
                <div class="ps-trust-item"><span>↩️</span><strong data-i18n-ar="الإرجاع والاستبدال" data-i18n-en="Returns">الإرجاع والاستبدال</strong><span style="font-size:12px" data-i18n-ar="خلال 7 أيام حسب السياسة" data-i18n-en="Within 7 days, per policy">خلال 7 أيام حسب السياسة</span></div>
            </div>

        </div>{{-- /details --}}
    </div>{{-- /grid --}}

</div>{{-- /wrap --}}

{{-- Lightbox --}}
<div class="ps-lightbox" id="psLightbox" onclick="psCloseLightbox()">
    <button class="ps-lightbox-close" onclick="psCloseLightbox()" aria-label="إغلاق">✕</button>
    <img id="psLightboxImg" src="" alt="{{ $product->name_ar }}" onclick="event.stopPropagation()">
</div>

{{-- Reservation Modal --}}
@if(config('storefront.storefront.enable_product_reservations', false))
<div class="ps-modal" id="psModal" aria-hidden="true" onclick="if(event.target===this)psCloseModal()">
    <div class="ps-modal-box" role="dialog" aria-modal="true" aria-labelledby="psModalTitle">
        <h3 id="psModalTitle" data-i18n-ar="طلب حجز المنتج" data-i18n-en="Reserve Product">طلب حجز المنتج</h3>
        <p style="font-size:13px;color:var(--sf-muted);margin-bottom:16px" data-i18n-ar="سيتم إرسال طلبك للإدارة لمراجعته وتأكيده." data-i18n-en="Your request will be reviewed and confirmed by our team.">سيتم إرسال طلبك للإدارة لمراجعته وتأكيده.</p>
        <div class="ps-modal-field">
            <label for="psResName" data-i18n-ar="الاسم الكامل" data-i18n-en="Full name">الاسم الكامل</label>
            <input id="psResName" maxlength="200" autocomplete="name" required placeholder="الاسم الكامل">
        </div>
        <div class="ps-modal-field">
            <label for="psResPhone" data-i18n-ar="رقم الجوال" data-i18n-en="Phone number">رقم الجوال</label>
            <input id="psResPhone" maxlength="30" autocomplete="tel" inputmode="tel" required placeholder="+968 9X XXX XXX">
        </div>
        <div class="ps-modal-field">
            <label for="psResEmail" data-i18n-ar="البريد الإلكتروني (اختياري)" data-i18n-en="Email (optional)">البريد الإلكتروني (اختياري)</label>
            <input id="psResEmail" type="email" maxlength="255" autocomplete="email" placeholder="example@email.com">
        </div>
        <div class="ps-modal-actions">
            <button type="button" class="ps-modal-cancel" onclick="psCloseModal()" data-i18n-ar="إغلاق" data-i18n-en="Cancel">إغلاق</button>
            <button type="button" class="ps-modal-submit" id="psResSubmit" onclick="psSubmitReservation()" data-i18n-ar="إرسال طلب الحجز" data-i18n-en="Send reservation">إرسال طلب الحجز</button>
        </div>
        <div class="ps-modal-feedback" id="psResFeedback" role="status" aria-live="polite"></div>
    </div>
</div>
@endif

@endsection

@push('scripts')
@php
    $variantPayload = $activeVariants->map(function ($v) {
        $img = null;
        if (!empty($v->image)) {
            $img = str_starts_with($v->image, 'http') ? $v->image : asset('storage/' . ltrim($v->image, '/'));
        }
        return ['id'=>$v->id,'color'=>$v->color_name_ar,'size'=>$v->size,'stock'=>(int)($v->stock_quantity??0),'price'=>$v->price,'sku'=>$v->sku,'image'=>$img];
    })->values()->all();
@endphp
<script>
(function(){
    const variants   = {!! json_encode($variantPayload, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!};
    const productId  = @json($product->id);
    const basePrice  = Number(@json((float)($product->price ?? 0)));
    const hasVars    = variants.length > 0;
    const cartUrl    = @json(route('cart.add'));
    const wishUrl    = @json(route('account.wishlist.toggle', $product->id));
    const resUrl     = @json(config('storefront.storefront.enable_product_reservations', false) ? route('product-reservations.store') : '');
    const csrf       = document.querySelector('meta[name="csrf-token"]')?.content || '';

    let selColor = null, selSize = null, selVariant = null;
    const colorBtns = [...document.querySelectorAll('[data-color]')];
    const sizeBtns  = [...document.querySelectorAll('[data-size]')];
    const badges    = [...document.querySelectorAll('[data-product-badge]')];

    // ── UI refs ──
    const $stock    = document.getElementById('psStock');
    const $addCart  = document.getElementById('psAddCart');
    const $varId    = document.getElementById('psVariantId');
    const $qty      = document.getElementById('psQty');
    const $price    = document.getElementById('psPrice');
    const $sku      = document.getElementById('psSku');
    const $summary  = document.getElementById('psSummary');
    const $msg      = document.getElementById('psMsg');
    const $reserveBtn = document.getElementById('psReserveBtn');
    const $wishBtn  = document.getElementById('psWishBtn');

    // ── Qty controls ──
    window.psQtyChange = (d) => {
        const v = Math.max(1, Math.min(99, parseInt($qty.value||1) + d));
        $qty.value = v;
    };

    // ── Thumbnail switch ──
    window.psSwitchImage = (btn, src) => {
        document.querySelectorAll('.ps-thumb').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const img = document.getElementById('psMainImg');
        if (img) { img.src = src; img.onclick = () => psOpenLightbox(src); }
    };

    // ── Lightbox ──
    window.psOpenLightbox = (src) => {
        const lb = document.getElementById('psLightbox');
        if (!lb) return;
        document.getElementById('psLightboxImg').src = src;
        lb.classList.add('open');
        document.body.style.overflow = 'hidden';
    };
    window.psCloseLightbox = () => {
        document.getElementById('psLightbox')?.classList.remove('open');
        document.body.style.overflow = '';
    };
    document.addEventListener('keydown', e => { if (e.key === 'Escape') { psCloseLightbox(); psCloseModal?.(); } });

    // ── Description toggle ──
    // Hide "show more" when the whole description already fits
    const psDescEl = document.getElementById('psDesc'), psDescBtn = document.getElementById('psDescToggle');
    if (psDescEl && psDescBtn && psDescEl.scrollHeight <= psDescEl.clientHeight + 2) psDescBtn.style.display = 'none';
    window.psToggleDesc = () => {
        const d = document.getElementById('psDesc');
        const t = document.getElementById('psDescToggle');
        const exp = d.classList.toggle('expanded');
        t.textContent = exp ? 'إخفاء ↑' : 'عرض المزيد ↓';
    };

    // ── Badge visibility ──
    function updateBadges(varId) {
        badges.forEach(b => {
            const bvid = b.dataset.variantId || '';
            b.hidden = bvid !== '' && String(bvid) !== String(varId ?? '');
        });
    }

    // ── Variant logic ──
    function findVariant() {
        const needColor = colorBtns.length > 0;
        const needSize  = sizeBtns.length > 0;
        if ((needColor && !selColor) || (needSize && !selSize)) {
            selVariant = null; updateAvail(); return;
        }
        selVariant = variants.find(v => {
            const cm = !needColor || v.color === selColor;
            const sm = !needSize  || String(v.size) === String(selSize);
            return cm && sm;
        }) || null;
        updateAvail();
    }

    function updateAvail() {
        if (!selVariant) {
            updateBadges(null);
            $stock.className = 'ps-stock';
            $stock.textContent = 'اختاري الخيارات لمعرفة التوفر.';
            $addCart.disabled = true;
            if ($reserveBtn) $reserveBtn.disabled = true;
            $varId.value = '';
            $summary.textContent = 'اختاري اللون والمقاس المطلوبين.';
            return;
        }
        const stock = Number(selVariant.stock || 0);
        const price = Number(selVariant.price ?? basePrice);
        updateBadges(selVariant.id);
        $varId.value = selVariant.id;
        $qty.max = Math.max(stock, 1);
        if ($price) $price.dataset.omrPrice = price;
        if ($sku) $sku.textContent = selVariant.sku || '—';
        const parts = [];
        if (selVariant.color) parts.push('اللون: ' + selVariant.color);
        if (selVariant.size)  parts.push('المقاس: ' + selVariant.size);
        $summary.textContent = parts.length ? 'تم اختيار ' + parts.join(' • ') : 'تم اختيار المنتج';
        if (selVariant.image) {
            const img = document.getElementById('psMainImg');
            if (img) { img.src = selVariant.image; img.onclick = () => psOpenLightbox(selVariant.image); }
        }
        if (stock <= 0) {
            $stock.className = 'ps-stock out'; $stock.textContent = 'هذا الخيار نافد من المخزون.';
            $addCart.disabled = true; if ($reserveBtn) $reserveBtn.disabled = true;
        } else if (stock <= 5) {
            $stock.className = 'ps-stock low'; $stock.textContent = `متبقي ${stock} قطعة فقط!`;
            $addCart.disabled = false; if ($reserveBtn) $reserveBtn.disabled = false;
        } else {
            $stock.className = 'ps-stock ok'; $stock.textContent = 'متوفر في المخزون ✓';
            $addCart.disabled = false; if ($reserveBtn) $reserveBtn.disabled = false;
        }
        // Trigger OMR symbol refresh if available
        if (window.renderOmrPrices) window.renderOmrPrices();
    }

    function refreshSizeAvail() {
        sizeBtns.forEach(btn => {
            const sz = btn.dataset.size;
            const avail = variants.some(v => {
                const cm = selColor === null || v.color === selColor;
                return cm && String(v.size) === String(sz) && Number(v.stock||0) > 0;
            });
            btn.classList.toggle('unavail', !avail);
            if (!avail && btn.classList.contains('active')) {
                btn.classList.remove('active'); selSize = null;
            }
        });
    }

    colorBtns.forEach(btn => btn.addEventListener('click', () => {
        colorBtns.forEach(b => b.classList.remove('active')); btn.classList.add('active');
        selColor = btn.dataset.color;
        const lbl = document.getElementById('psColorLabel'); if (lbl) lbl.textContent = selColor;
        refreshSizeAvail(); findVariant();
    }));
    sizeBtns.forEach(btn => btn.addEventListener('click', () => {
        if (btn.classList.contains('unavail')) return;
        sizeBtns.forEach(b => b.classList.remove('active')); btn.classList.add('active');
        selSize = btn.dataset.size;
        const lbl = document.getElementById('psSizeLabel'); if (lbl) lbl.textContent = selSize;
        findVariant();
    }));

    // Auto-select if only one option
    if (colorBtns.length === 1) colorBtns[0].click();
    if (sizeBtns.length === 1 && !sizeBtns[0].classList.contains('unavail')) sizeBtns[0].click();
    if (!hasVars && variants.length === 1) { selVariant = variants[0]; updateAvail(); }
    if (!hasVars && variants.length === 0 && $reserveBtn && basePrice > 0) $reserveBtn.disabled = false;

    // ── AJAX Add to Cart ──
    window.psAddToCart = async () => {
        if (!selVariant || Number(selVariant.stock||0) <= 0) {
            showMsg('اختاري الخيارات المتاحة أولاً.', 'error'); return;
        }
        const qty = parseInt($qty.value || 1);
        $addCart.disabled = true;
        $addCart.querySelector('span').textContent = '…';
        try {
            const res = await fetch(cartUrl, {
                method: 'POST',
                headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
                body: JSON.stringify({product_variant_id: selVariant.id, quantity: qty})
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'تعذرت الإضافة.');
            showMsg('تمت الإضافة للسلة ✓', 'success');
            // Update cart count in the layout header
            document.querySelectorAll('[data-cart-count]').forEach(el => {
                el.textContent = data.cart_count ?? (parseInt(el.textContent||0) + qty);
            });
        } catch(e) {
            showMsg(e.message || 'تعذرت الإضافة، حاولي مرة أخرى.', 'error');
        } finally {
            $addCart.disabled = false;
            $addCart.querySelector('span').textContent = window.StorefrontConfig?.language === 'en' ? 'Add to cart' : 'أضيفي للسلة';
        }
    };

    function showMsg(text, type) {
        $msg.textContent = text;
        $msg.className = `ps-msg ${type}`;
        clearTimeout(window._psMsgTimer);
        window._psMsgTimer = setTimeout(() => { $msg.className = 'ps-msg'; $msg.textContent = ''; }, 4000);
    }

    // ── Wishlist toggle ──
    window.psToggleWish = async () => {
        try {
            const res = await fetch(wishUrl, {
                method: 'POST',
                headers: {'Accept':'application/json','X-CSRF-TOKEN':csrf,'Content-Type':'application/json'}
            });
            if (res.status === 401) { location.href = @json(route('login')); return; }
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || '');
            const inWish = data.in_wishlist ?? false;
            $wishBtn.classList.toggle('active', inWish);
            $wishBtn.textContent = inWish ? '♥' : '♡';
            $wishBtn.setAttribute('aria-label', inWish ? 'إزالة من المفضلة' : 'إضافة للمفضلة');
        } catch(e) {
            if (e.message) showMsg(e.message, 'error');
        }
    };

    // ── Reservation Modal ──
    window.psOpenModal  = () => { const m = document.getElementById('psModal'); if (m) { m.classList.add('open'); m.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; } };
    window.psCloseModal = () => { const m = document.getElementById('psModal'); if (m) { m.classList.remove('open'); m.setAttribute('aria-hidden','true'); document.body.style.overflow=''; } };

    window.psSubmitReservation = async () => {
        const fb = document.getElementById('psResFeedback');
        const sub = document.getElementById('psResSubmit');
        const name = document.getElementById('psResName')?.value.trim();
        const phone = document.getElementById('psResPhone')?.value.trim();
        const email = document.getElementById('psResEmail')?.value.trim();
        const qty = Math.max(1, parseInt($qty.value || 1));
        if (!name || !phone) { fb.textContent = 'يرجى إدخال الاسم ورقم الجوال.'; return; }
        if (hasVars && !selVariant) { fb.textContent = 'يرجى اختيار الخيارات أولاً.'; return; }
        sub.disabled = true; fb.textContent = 'جارٍ إرسال الطلب…';
        try {
            const res = await fetch(resUrl, {
                method: 'POST',
                headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
                body: JSON.stringify({product_id:productId,product_variant_id:selVariant?.id||null,quantity:qty,customer_name:name,customer_phone:phone,customer_email:email||null})
            });
            const data = await res.json();
            if (!res.ok) throw new Error(Object.values(data.errors||{}).flat().join(' ') || data.message || 'تعذر الإرسال.');
            fb.textContent = `تم استلام طلبك. رقم الحجز: ${data.reservation_number}`;
            sub.textContent = 'تم الإرسال ✓';
        } catch(e) { fb.textContent = e.message || 'خطأ، حاولي مرة أخرى.'; sub.disabled = false; }
    };

    // Initial price render
    if (window.renderOmrPrices) window.renderOmrPrices();
})();
</script>
@endpush
