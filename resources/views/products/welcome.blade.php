@extends('layouts.store')

@section('title', 'لمسة أنوثة | أناقة تعبّر عنك')
@section('meta_description', 'تسوقي الحقائب والأحذية والإكسسوارات والمنتجات النسائية المختارة من لمسة أنوثة داخل سلطنة عمان.')
@section('meta')
<meta property="og:title" content="لمسة أنوثة | أناقة تعبّر عنك">
<meta property="og:description" content="تشكيلة مختارة من الحقائب والأحذية والإكسسوارات بتفاصيل أنيقة.">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url('/') }}">
<meta property="og:image" content="{{ asset('images/home/hero-fashion.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
@endsection

@php
    $homeProducts = $featuredProducts ?? collect();
    $homeCategories = collect($categories ?? []);

    $categoryUrl = function (array $needles) use ($homeCategories) {
        $category = $homeCategories->first(function ($category) use ($needles) {
            $name = mb_strtolower(trim(($category->name_ar ?? '') . ' ' . ($category->name_en ?? '')));
            foreach ($needles as $needle) {
                if (str_contains($name, mb_strtolower($needle))) {
                    return true;
                }
            }
            return false;
        });

        return $category
            ? route('products.index', ['category' => $category->id])
            : route('products.index');
    };
@endphp

@section('content')
<section class="la-hero">
    <div class="sf-container">
        <div class="la-hero__panel" data-reveal>
            <div class="la-hero__copy">
                <span class="la-kicker" data-i18n-ar="✦ أناقة تعبّر عنك" data-i18n-en="✦ Elegance that speaks for you">✦ أناقة تعبّر عنك</span>

                <h1 data-i18n-ar="لمسة أنوثة" data-i18n-en="Lamset Anotha">لمسة أنوثة</h1>

                <p data-i18n-ar="تشكيلة مختارة من الحقائب والأحذية بتفاصيل أنيقة تمنح إطلالتك حضورًا مختلفًا."
                   data-i18n-en="A curated collection of bags and shoes with elegant details for a distinctive look.">
                    تشكيلة مختارة من الحقائب والأحذية بتفاصيل أنيقة تمنح إطلالتك حضورًا مختلفًا.
                </p>

                <div class="la-hero__actions">
                    <a class="la-cta" href="{{ route('products.index') }}">
                        <span data-i18n-ar="تسوقي الآن" data-i18n-en="Shop now">تسوقي الآن</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V6a5 5 0 0 1 10 0v2h2a1 1 0 0 1 1 1l-1 11a1 1 0 0 1-1 .9H6A1 1 0 0 1 5 20L4 9a1 1 0 0 1 1-1h2Zm2 0h6V6a3 3 0 0 0-6 0v2Z"/></svg>
                    </a>
                    <a class="la-cta la-cta--ghost" href="#new-arrivals" data-i18n-ar="شاهدي الجديد" data-i18n-en="See what's new">شاهدي الجديد</a>
                </div>
            </div>

            <div class="la-hero__media">
                <picture>
                    <source srcset="{{ asset('images/home/hero-fashion.webp') }}" type="image/webp">
                    <img src="{{ asset('images/home/hero-fashion.jpg') }}" alt="أزياء ولمسات نسائية أنيقة" fetchpriority="high" decoding="async">
                </picture>
            </div>
        </div>

        <div class="la-featured-categories" data-reveal>
            <a class="la-wide-card" href="{{ $categoryUrl(['حقيب','bag']) }}" aria-label="تسوقي الحقائب">
                <span class="la-wide-card__icon" aria-hidden="true">👜</span>
                <span class="la-wide-card__body">
                    <strong data-i18n-ar="الحقائب" data-i18n-en="Bags">الحقائب</strong>
                    <small data-i18n-ar="موديلات عملية وفاخرة لكل إطلالة." data-i18n-en="Practical, luxurious styles for every look.">موديلات عملية وفاخرة لكل إطلالة.</small>
                    <span class="la-wide-card__cta" data-i18n-ar="تسوقي الآن" data-i18n-en="Shop now">تسوقي الآن</span>
                </span>
            </a>

            <a class="la-wide-card" href="{{ $categoryUrl(['حذاء','أحذية','shoe']) }}" aria-label="تسوقي الأحذية">
                <span class="la-wide-card__icon" aria-hidden="true">👠</span>
                <span class="la-wide-card__body">
                    <strong data-i18n-ar="الأحذية" data-i18n-en="Shoes">الأحذية</strong>
                    <small data-i18n-ar="أناقة وراحة في كل خطوة." data-i18n-en="Elegance and comfort in every step.">أناقة وراحة في كل خطوة.</small>
                    <span class="la-wide-card__cta" data-i18n-ar="تسوقي الآن" data-i18n-en="Shop now">تسوقي الآن</span>
                </span>
            </a>
        </div>

        <div class="la-benefits" id="shipping" data-reveal>
            <div class="la-benefit">
                <span class="la-benefit__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h11v10H3V5Zm11 4h4l3 4v2h-7V9ZM7 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm11 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/></svg></span>
                <div><strong data-i18n-ar="توصيل داخل عمان" data-i18n-en="Delivery across Oman">توصيل داخل عمان</strong><small data-i18n-ar="إلى جميع المحافظات" data-i18n-en="To all governorates">إلى جميع المحافظات</small></div>
            </div>
            <div class="la-benefit">
                <span class="la-benefit__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 3 2 4 .5.5 4 2 3-2 3-.5 4-4 .5-3 2-3-2-4-.5-.5-4-2-3 2-3 .5-4 4-.5 3-2Zm-1.2 13.5 6-6-1.6-1.6-4.4 4.4-2-2-1.6 1.6 3.6 3.6Z"/></svg></span>
                <div><strong data-i18n-ar="جودة مختارة" data-i18n-en="Selected quality">جودة مختارة</strong><small data-i18n-ar="منتجات مختارة بعناية" data-i18n-en="Carefully selected products">منتجات مختارة بعناية</small></div>
            </div>
            <div class="la-benefit">
                <span class="la-benefit__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10V7a5 5 0 0 1 10 0v3h1a2 2 0 0 1 2 2v8H4v-8a2 2 0 0 1 2-2h1Zm2 0h6V7a3 3 0 0 0-6 0v3Zm3 3a2 2 0 0 0-1 3.7V18h2v-1.3a2 2 0 0 0-1-3.7Z"/></svg></span>
                <div><strong data-i18n-ar="تسوق آمن" data-i18n-en="Secure shopping">تسوق آمن</strong><small data-i18n-ar="تجربة سهلة ومحمية" data-i18n-en="Easy and protected experience">تجربة سهلة ومحمية</small></div>
            </div>
        </div>
    </div>
</section>

<section class="la-section" id="categories">
    <div class="sf-container">
        <div class="la-section__head" data-reveal>
            <div>
                <span class="la-eyebrow" data-i18n-ar="تسوقي حسب القسم" data-i18n-en="Shop by category">تسوقي حسب القسم</span>
                <h2 data-i18n-ar="اختاري ما يناسبك" data-i18n-en="Choose what suits you">اختاري ما يناسبك</h2>
            </div>
            <a href="{{ route('products.index') }}" class="la-view-all" data-i18n-ar="جميع الأقسام ‹" data-i18n-en="All categories ›">جميع الأقسام ‹</a>
        </div>

        <div class="la-category-grid">
            <a class="la-category-card" href="{{ $categoryUrl(['عطر','عطور','perfume']) }}" data-reveal>
                <picture><source srcset="{{ asset('images/home/cat-perfume.webp') }}" type="image/webp"><img src="{{ asset('images/home/cat-perfume.jpg') }}" alt="العطور" loading="lazy" decoding="async"></picture>
                <div><strong data-i18n-ar="العطور" data-i18n-en="Perfumes">العطور</strong><small data-i18n-ar="عطور مميزة" data-i18n-en="Distinctive scents">عطور مميزة</small></div>
            </a>
            <a class="la-category-card" href="{{ $categoryUrl(['ملابس','أزياء','clothes','fashion']) }}" data-reveal>
                <picture><source srcset="{{ asset('images/home/cat-clothes.webp') }}" type="image/webp"><img src="{{ asset('images/home/cat-clothes.jpg') }}" alt="الملابس" loading="lazy" decoding="async"></picture>
                <div><strong data-i18n-ar="الملابس" data-i18n-en="Clothing">الملابس</strong><small data-i18n-ar="أزياء عصرية" data-i18n-en="Modern fashion">أزياء عصرية</small></div>
            </a>
            <a class="la-category-card" href="{{ $categoryUrl(['إكسسوار','اكسسوار','accessor']) }}" data-reveal>
                <picture><source srcset="{{ asset('images/home/cat-accessories.webp') }}" type="image/webp"><img src="{{ asset('images/home/cat-accessories.jpg') }}" alt="الإكسسوارات" loading="lazy" decoding="async"></picture>
                <div><strong data-i18n-ar="الإكسسوارات" data-i18n-en="Accessories">الإكسسوارات</strong><small data-i18n-ar="تفاصيل تكمل إطلالتك" data-i18n-en="Finishing touches">تفاصيل تكمل إطلالتك</small></div>
            </a>
        </div>
    </div>
</section>

<section class="la-section la-section--arrivals" id="new-arrivals">
    <div class="sf-container">
        <div class="la-section__head" data-reveal>
            <div>
                <span class="la-eyebrow" data-i18n-ar="أضيفت حديثًا" data-i18n-en="Just added">أضيفت حديثًا</span>
                <h2 data-i18n-ar="وصل حديثًا" data-i18n-en="New arrivals">وصل حديثًا</h2>
            </div>
            <a href="{{ route('products.index', ['new' => 1]) }}" class="la-view-all" data-i18n-ar="عرض الكل ‹" data-i18n-en="View all ›">عرض الكل ‹</a>
        </div>

        <div class="la-products" data-horizontal-scroll>
            @forelse($homeProducts as $product)
                @php
                    $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                    $image = $primary?->image;
                    $imageUrl = $image
                        ? (str_starts_with($image, 'http') ? $image : asset('storage/' . ltrim($image, '/')))
                        : asset('images/home/product-bag.jpg');

                    $variant = $product->variants->where('is_active', true)->first() ?? $product->variants->first();
                    $price = $variant?->price !== null ? (float) $variant->price : (float) ($product->price ?? 0);
                    $stock = (int) $product->variants->where('is_active', true)->sum('stock_quantity');
                    $__autoNew = !empty($product->is_new) || ($product->created_at && $product->created_at->gt(now()->subDays((int) (config('storefront.storefront.new_days') ?: 30))));
                    $compare = (float) ($product->compare_price ?? 0);
                    $discount = ($compare > $price && $compare > 0) ? (int) round((($compare - $price) / $compare) * 100) : 0;
                    $badge = $stock <= 0 ? 'سولد أوت' : ($discount > 0 ? ('خصم ' . $discount . '%') : (($product->is_best_seller ?? false) ? 'الأكثر طلبًا' : ($__autoNew ? 'جديد' : '')));
                    $badgeEn = $stock <= 0 ? 'Sold out' : ($discount > 0 ? ('-' . $discount . '%') : (($product->is_best_seller ?? false) ? 'Best seller' : ($__autoNew ? 'New' : '')));
                    $nameAr = $product->name_ar ?? 'منتج';
                    $nameEn = $product->name_en ?: $nameAr;
                @endphp

                <article class="la-product" data-reveal>
                    <a class="la-product__image" href="{{ route('products.show', $product) }}">
                        <span class="la-image-skeleton" aria-hidden="true"></span>
                        <img src="{{ $imageUrl }}" alt="{{ $nameAr }}" loading="lazy" decoding="async" data-smart-image>
                        @if($badge !== '')<span class="la-product__badge {{ $stock <= 0 ? 'is-muted' : '' }}" data-i18n-ar="{{ $badge }}" data-i18n-en="{{ $badgeEn }}">{{ $badge }}</span>@endif
                    </a>

                    @auth
                        <form class="la-wishlist-form" method="POST" action="{{ route('account.wishlist.toggle', $product) }}" data-ajax-wishlist>
                            @csrf
                            <button class="la-product__heart" type="submit" aria-label="إضافة للمفضلة">♡</button>
                        </form>
                    @else
                        <a class="la-product__heart" href="{{ route('login') }}" aria-label="تسجيل الدخول لإضافة المنتج للمفضلة">♡</a>
                    @endauth

                    <div class="la-product__body">
                        <a href="{{ route('products.show', $product) }}"><h3 data-i18n-ar="{{ $nameAr }}" data-i18n-en="{{ $nameEn }}">{{ $nameAr }}</h3></a>

                        <div class="la-product__price-row">
                            <div class="la-product__price"><span data-omr-price="{{ $price }}"></span></div>
                            @if($compare > $price && $compare > 0)<del>{{ number_format($compare, 3) }}</del>@endif
                        </div>

                        <div class="la-product__availability {{ $stock > 0 ? 'is-in' : 'is-out' }}">
                            <span></span><b data-i18n-ar="{{ $stock > 0 ? 'متوفر' : 'غير متوفر' }}" data-i18n-en="{{ $stock > 0 ? 'In stock' : 'Out of stock' }}">{{ $stock > 0 ? 'متوفر' : 'غير متوفر' }}</b>
                        </div>

                        @if($variant && $stock > 0)
                            <form class="la-add-form" method="POST" action="{{ route('cart.add') }}" data-ajax-cart>
                                @csrf
                                <input type="hidden" name="product_variant_id" value="{{ $variant->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button class="la-product__button" type="submit">
                                    <span data-i18n-ar="أضيفي للسلة" data-i18n-en="Add to cart">أضيفي للسلة</span>
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V6a5 5 0 0 1 10 0v2h2a1 1 0 0 1 1 1l-1 11a1 1 0 0 1-1 .9H6A1 1 0 0 1 5 20L4 9a1 1 0 0 1 1-1h2Zm2 0h6V6a3 3 0 0 0-6 0v2Z"/></svg>
                                </button>
                            </form>
                        @else
                            <a class="la-product__button is-disabled" href="{{ route('products.show', $product) }}" data-i18n-ar="عرض التفاصيل" data-i18n-en="View details">عرض التفاصيل</a>
                        @endif
                    </div>
                </article>
            @empty
                @php
                    $demo = [
                        ['product-bag', 'حقيبة يد كلاسيك فاخرة', '18.000'],
                        ['product-wallet', 'حقيبة صغيرة بسلسلة', '8.500'],
                        ['product-heel', 'حذاء كعب مزهر', '12.000'],
                        ['product-sneaker', 'سنيكرز جلد أنيق', '10.000'],
                    ];
                @endphp
                @foreach($demo as [$img, $name, $demoPrice])
                    <article class="la-product" data-reveal>
                        <a class="la-product__image" href="{{ route('products.index') }}">
                            <span class="la-image-skeleton" aria-hidden="true"></span>
                            <picture><source srcset="{{ asset('images/home/'.$img.'.webp') }}" type="image/webp"><img src="{{ asset('images/home/'.$img.'.jpg') }}" alt="{{ $name }}" loading="lazy" decoding="async" data-smart-image></picture>
                            <span class="la-product__badge">جديد</span>
                        </a>
                        <a class="la-product__heart" href="{{ route('login') }}" aria-label="المفضلة">♡</a>
                        <div class="la-product__body">
                            <h3>{{ $name }}</h3>
                            <div class="la-product__price-row"><div class="la-product__price">{{ $demoPrice }} ر.ع</div></div>
                            <div class="la-product__availability is-in"><span></span><b data-i18n-ar="متوفر" data-i18n-en="In stock">متوفر</b></div>
                            <a class="la-product__button" href="{{ route('products.index') }}">تصفحي المنتجات</a>
                        </div>
                    </article>
                @endforeach
            @endforelse
        </div>
        <div class="la-swipe-hint" aria-hidden="true"><span>‹</span> اسحبي للمزيد <span>›</span></div>
    </div>
</section>
@endsection
