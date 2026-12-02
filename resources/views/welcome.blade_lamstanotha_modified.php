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
/* Luxury black/red storefront refresh — additive and non-destructive. */
.home-hero{padding:18px 0 12px}.hero-box{min-height:510px;border-radius:18px!important;background:radial-gradient(circle at 18% 30%,rgba(194,26,20,.28),transparent 34%),linear-gradient(115deg,#050505 0%,#0c0c0c 58%,#260704 100%)!important;border-color:#2d1715;box-shadow:0 22px 70px rgba(0,0,0,.42)}.hero-copy{padding:68px}.hero-kicker{width:max-content;padding:9px 14px;border:1px solid #4c2723;border-radius:999px;color:#f3dad7!important;background:rgba(0,0,0,.42)}.hero-copy h1{color:#e43a2d}.hero-copy p{color:#d0c9c7;line-height:1.9}.hero-visual{background:radial-gradient(circle,rgba(226,27,35,.28),transparent 62%)}.hero-visual span{font-size:180px;filter:drop-shadow(0 25px 30px rgba(0,0,0,.45))}.hero-visual img{filter:drop-shadow(0 25px 30px rgba(0,0,0,.45))}.category-card,.product-card,.value-card{border-color:#2f2928;background:linear-gradient(155deg,var(--sf-surface),rgba(86,16,12,.13));transition:transform .25s,border-color .25s,box-shadow .25s}.category-card:hover,.product-card:hover{transform:translateY(-5px);border-color:#8d2923;box-shadow:0 16px 34px rgba(0,0,0,.28)}.category-card span,.price{color:#e74438}.product-image{background:linear-gradient(145deg,#171313,#090909)}.value-card{position:relative;padding-inline-start:72px}.value-card:before{content:'✓';position:absolute;inset-inline-start:22px;top:50%;translate:0 -50%;width:34px;height:34px;display:grid;place-items:center;border-radius:50%;color:#fff;background:#b51c16;box-shadow:0 0 0 7px rgba(181,28,22,.12)}.gift-box{background:linear-gradient(115deg,#8d110d,#d32b20 55%,#5e0b08);box-shadow:0 18px 42px rgba(142,18,13,.24)}.promo-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.promo-card{position:relative;min-height:230px;display:flex;align-items:flex-end;padding:30px;border:1px solid #38201e;border-radius:18px;overflow:hidden;color:#fff;background:radial-gradient(circle at 18% 22%,rgba(216,49,38,.38),transparent 35%),linear-gradient(125deg,#090909,#24100e)}.promo-card:nth-child(2){background:radial-gradient(circle at 80% 20%,rgba(216,49,38,.34),transparent 38%),linear-gradient(125deg,#160a09,#050505)}.promo-card__icon{position:absolute;inset-inline-end:28px;top:20px;font-size:100px;opacity:.82;filter:drop-shadow(0 18px 20px rgba(0,0,0,.42))}.promo-card__copy{position:relative;z-index:1}.promo-card h3{font-size:30px;margin:0 0 8px}.promo-card p{margin:0 0 17px;color:#d5cecc}.promo-card .sf-button{background:#b91f18;color:#fff;border-color:#d53a30}@media(max-width:620px){.hero-copy{padding:38px 22px}.promo-grid{grid-template-columns:1fr}.promo-card{min-height:190px}.promo-card__icon{font-size:72px}.value-card{padding-inline-start:66px}}
</style>
@endpush

@section('content')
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
                       data-i18n-ar="تسوقي الآن" data-i18n-en="Shop now">تسوقي الآن</a>
                    <a class="sf-button sf-button--secondary" href="{{ route('products.index', ['sort' => 'newest']) }}"
                       data-i18n-ar="وصل حديثًا" data-i18n-en="New arrivals">وصل حديثًا</a>
                </div>
            </div>
            <div class="hero-visual">
    <img src="{{ asset('images/home/shop-woman.png') }}" alt="امرأة تتسوق" style="max-width:100%;height:auto;object-fit:contain;"><img src="{{ asset('images/home/hero-fashion.webp') }}" alt="متسوقة لمسة أنوثة"></div>
        </div>
    </div>
</section>

<section class="section" aria-label="مختارات المتجر">
    <div class="sf-container promo-grid">
        <a class="promo-card" href="{{ route('products.index', ['category' => 'bags']) }}">
            <span class="promo-card__icon" aria-hidden="true">👜</span>
            <div class="promo-card__copy"><h3>الحقائب</h3><p>موديلات عملية وفاخرة لكل إطلالة.</p><span class="sf-button">تسوقي الآن</span></div>
        </a>
        <a class="promo-card" href="{{ route('products.index', ['category' => 'shoes']) }}">
            <span class="promo-card__icon" aria-hidden="true">👠</span>
            <div class="promo-card__copy"><h3>الأحذية</h3><p>أناقة وراحة في كل خطوة.</p><span class="sf-button">تسوقي الآن</span></div>
        </a>
    </div>
</section>

@if($categories->isNotEmpty())
<section class="section" id="new-arrivals">
    <div class="sf-container">
        <div class="section-head">
            <div>
                <h2 data-i18n-ar="تسوقي حسب القسم" data-i18n-en="Shop by category">تسوقي حسب القسم</h2>
                <p data-i18n-ar="وصول أسرع لما تبحثين عنه." data-i18n-en="A faster way to find what you want.">وصول أسرع لما تبحثين عنه.</p>
            </div>
        </div>

        <div class="category-grid">
            @foreach($categories as $category)
                <a class="category-card" href="{{ route('products.index', ['category' => $category->id]) }}">
                    <span>◇</span>
                    <strong>{{ $category->name_ar ?? 'قسم' }}</strong>
                    @if(!empty($category->name_en))
                        <small>{{ $category->name_en }}</small>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section">
    <div class="sf-container">
        <div class="section-head">
            <div>
                <h2 data-i18n-ar="وصل حديثًا" data-i18n-en="New arrivals">وصل حديثًا</h2>
                <p data-i18n-ar="أحدث المنتجات المضافة للمتجر." data-i18n-en="The newest products added to the store.">
                    أحدث المنتجات المضافة للمتجر.
                </p>
            </div>
            <a class="sf-button sf-button--secondary" href="{{ route('products.index') }}"
               data-i18n-ar="عرض الكل" data-i18n-en="View all">عرض الكل</a>
        </div>

        <div class="product-grid">
            @forelse($featuredProducts as $product)
                @php
                    $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                    $image = $primary?->image;
                    $imageUrl = $image ? (str_starts_with($image, 'http') ? $image : asset('storage/' . ltrim($image, '/'))) : null;
                    $variant = $product->variants->where('is_active', true)->first() ?? $product->variants->first();
                    $price = $variant?->price !== null ? (float)$variant->price : (float)($product->price ?? 0);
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
                            <h3>{{ $product->name_ar ?? 'منتج' }}</h3>
                            @if($product->name_en)<div class="en">{{ $product->name_en }}</div>@endif
                        </a>
                        <div class="product-row">
                            <span class="price">{{ number_format($price, 3) }} ر.ع</span>
                            <span class="stock">{{ $stock > 0 ? 'متوفر' : 'غير متوفر' }}</span>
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


<section class="section">
    <div class="sf-container">
        <div class="payment-badges" style="display:flex;gap:18px;align-items:center;flex-wrap:wrap;justify-content:center;">
            <img src="{{ asset('images/payments/maal-reference.jpeg') }}" alt="National Debit Card" style="height:42px;">
            <img src="{{ asset('images/payments/mastercard.png') }}" alt="Mastercard" style="height:42px;">
            <img src="{{ asset('images/payment/oman-net.png') }}" alt="عمان نت" style="height:42px;">
        </div>
    </div>
</section>

<section class="section">
    <div class="sf-container">
        <div class="gift-box">
            <div>
                <h2 data-i18n-ar="هدية بلا حيرة 🎁" data-i18n-en="A gift without the guesswork 🎁">هدية بلا حيرة 🎁</h2>
                <p data-i18n-ar="بطاقات الهدايا تبدأ من 5 ر.ع، مع إمكانية اختيار مبلغ مخصص."
                   data-i18n-en="Gift cards start from OMR 5, with a custom amount option.">
                    بطاقات الهدايا تبدأ من 5 ر.ع، مع إمكانية اختيار مبلغ مخصص.
                </p>
            </div>
            <a class="sf-button" href="{{ route('products.index') }}">استكشفي المتجر</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('js/lamset-experience.js') }}?v=20260905"></script>
@endpush
