<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name_ar ?? 'تفاصيل المنتج' }} | لمسة أنوثة</title>

    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($product->description_ar ?? ''), 155) }}">

    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">

    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        :root{
            --red:#e21b23;
            --red-dark:#b91018;
            --bg:#f4f5f7;
            --card:#ffffff;
            --text:#171717;
            --muted:#777;
            --border:#e2e4e7;
            --green:#14804a;
            --orange:#e88900;
            --shadow:0 10px 32px rgba(0,0,0,.08);
        }

        body.dark{
            --bg:#101010;
            --card:#191919;
            --text:#f5f5f5;
            --muted:#aaa;
            --border:#303030;
            --shadow:0 14px 40px rgba(0,0,0,.35);
        }

        body{
            font-family:Arial,"Segoe UI",sans-serif;
            background:var(--bg);
            color:var(--text);
            min-height:100vh;
        }

        a{
            color:inherit;
            text-decoration:none;
        }

        button,select{
            font:inherit;
        }

        .topbar{
            position:sticky;
            top:0;
            z-index:50;
            background:var(--card);
            border-bottom:1px solid var(--border);
        }

        .nav{
            width:min(1180px,94%);
            margin:auto;
            min-height:76px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .brand img{
            width:122px;
            height:58px;
            object-fit:contain;
        }

        .nav-links{
            display:flex;
            align-items:center;
            gap:16px;
            font-size:14px;
        }

        .nav-tools{
            display:flex;
            gap:8px;
        }

        .tool{
            height:40px;
            padding:0 12px;
            border:1px solid var(--border);
            border-radius:9px;
            background:var(--card);
            color:var(--text);
            cursor:pointer;
        }

        .container{
            width:min(1180px,94%);
            margin:24px auto 60px;
        }

        .breadcrumb{
            display:flex;
            gap:8px;
            align-items:center;
            color:var(--muted);
            font-size:13px;
            margin-bottom:18px;
            flex-wrap:wrap;
        }

        .product-layout{
            display:grid;
            grid-template-columns:1.05fr .95fr;
            gap:26px;
            align-items:start;
        }

        .gallery,
        .details{
            background:var(--card);
            border:1px solid var(--border);
            border-radius:18px;
            box-shadow:var(--shadow);
        }

        .gallery{
            padding:18px;
        }

        .main-image{
            width:100%;
            aspect-ratio:1/1;
            background:var(--bg);
            border-radius:14px;
            overflow:hidden;
            display:grid;
            place-items:center;
            position:relative;
        }

        .main-image img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .placeholder{
            color:var(--muted);
            font-size:64px;
        }

        .product-badge-stack{
            position:absolute;
            z-index:3;
            display:flex;
            flex-direction:column;
            gap:8px;
            max-width:calc(100% - 28px);
            pointer-events:none;
        }

        .product-badge-stack--top-right{top:14px;right:14px;align-items:flex-end}
        .product-badge-stack--top-left{top:14px;left:14px;align-items:flex-start}
        .product-badge-stack--bottom-right{bottom:14px;right:14px;align-items:flex-end}
        .product-badge-stack--bottom-left{bottom:14px;left:14px;align-items:flex-start}

        .product-custom-badge{
            display:inline-flex;
            align-items:center;
            gap:5px;
            padding:7px 11px;
            font-size:12px;
            font-weight:700;
            line-height:1.2;
            box-shadow:0 5px 16px rgba(0,0,0,.16);
        }

        .product-custom-badge--pill{border-radius:999px}
        .product-custom-badge--rounded{border-radius:10px}
        .product-custom-badge--square{border-radius:0}
        .product-custom-badge--corner{border-radius:13px 2px 13px 2px}
        .product-custom-badge--ribbon{
            border-radius:4px;
            padding-inline:19px;
            clip-path:polygon(0 0,100% 0,91% 50%,100% 100%,0 100%,9% 50%);
        }
        .product-custom-badge--slanted{
            border-radius:4px;
            padding-inline:17px;
            clip-path:polygon(9% 0,100% 0,91% 100%,0 100%);
        }
        .product-custom-badge--hexagon{
            padding-inline:19px;
            clip-path:polygon(10% 0,90% 0,100% 50%,90% 100%,10% 100%,0 50%);
        }
        .product-custom-badge--burst{
            min-width:82px;
            min-height:58px;
            justify-content:center;
            text-align:center;
            clip-path:polygon(50% 0,61% 18%,79% 7%,82% 29%,100% 34%,86% 50%,100% 66%,82% 71%,79% 93%,61% 82%,50% 100%,39% 82%,21% 93%,18% 71%,0 66%,14% 50%,0 34%,18% 29%,21% 7%,39% 18%);
        }
        .product-custom-badge--ticket{
            border-radius:7px;
            padding-inline:17px;
            clip-path:polygon(0 0,100% 0,100% 35%,94% 50%,100% 65%,100% 100%,0 100%,0 65%,6% 50%,0 35%);
        }
        .product-custom-badge--outline{
            border:2px solid currentColor;
            border-radius:10px;
            background:transparent!important;
        }
        .product-custom-badge[hidden]{display:none!important}

        .thumbs{
            margin-top:12px;
            display:grid;
            grid-template-columns:repeat(5,1fr);
            gap:9px;
        }

        .thumb{
            border:1px solid var(--border);
            background:var(--card);
            border-radius:10px;
            overflow:hidden;
            aspect-ratio:1/1;
            cursor:pointer;
        }

        .thumb.active{
            border:2px solid var(--red);
        }

        .thumb img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .details{
            padding:24px;
        }

        .category{
            color:var(--red);
            font-size:13px;
            margin-bottom:8px;
        }

        .title{
            font-size:30px;
            line-height:1.35;
            margin-bottom:10px;
        }

        .sku{
            color:var(--muted);
            font-size:12px;
            margin-bottom:18px;
        }

        .price-row{
            display:flex;
            align-items:end;
            gap:11px;
            flex-wrap:wrap;
            margin-bottom:18px;
        }

        .price{
            font-size:30px;
            font-weight:700;
            color:var(--red);
        }

        .compare{
            color:var(--muted);
            text-decoration:line-through;
            font-size:16px;
        }

        .badge{
            padding:6px 10px;
            border-radius:20px;
            font-size:11px;
            background:rgba(226,27,35,.1);
            color:var(--red);
        }

        .description{
            line-height:1.9;
            color:var(--muted);
            font-size:14px;
            padding:16px 0;
            border-top:1px solid var(--border);
            border-bottom:1px solid var(--border);
        }

        .option-block{
            margin-top:18px;
        }

        .option-title{
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:10px;
            font-size:13px;
            font-weight:700;
        }

        .choices{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .choice{
            min-width:46px;
            height:42px;
            padding:0 12px;
            border:1px solid var(--border);
            border-radius:9px;
            background:var(--card);
            color:var(--text);
            cursor:pointer;
        }

        .choice.active{
            border-color:var(--red);
            background:var(--red);
            color:#fff;
        }

        .choice.disabled{
            opacity:.35;
            cursor:not-allowed;
            text-decoration:line-through;
        }

        .color-choice{
            display:flex;
            align-items:center;
            gap:9px;
            min-height:48px;
            padding:5px 12px 5px 8px;
        }

        .dot{
            width:22px;
            height:22px;
            border-radius:50%;
            border:1px solid var(--border);
            display:inline-block;
            flex:0 0 22px;
        }

        .color-thumb{
            width:34px;
            height:34px;
            border-radius:50%;
            object-fit:cover;
            border:1px solid var(--border);
            flex:0 0 34px;
            background:var(--bg);
        }

        .selection-summary{
            margin-top:14px;
            padding:12px 14px;
            border:1px dashed var(--border);
            border-radius:10px;
            color:var(--muted);
            font-size:13px;
        }

        .purchase-form{margin-top:14px}
        .qty-line{display:flex;align-items:end;gap:10px;flex-wrap:wrap}
        .qty-field label{display:block;font-size:12px;font-weight:700;margin-bottom:7px}
        .qty-field input{
            width:96px;height:44px;padding:0 10px;border:1px solid var(--border);
            border-radius:9px;background:var(--card);color:var(--text)
        }

        .stock-box{
            margin-top:18px;
            padding:13px 15px;
            border-radius:10px;
            background:var(--bg);
            font-size:13px;
        }

        .stock-ok{color:var(--green)}
        .stock-low{color:var(--orange)}
        .stock-out{color:var(--red)}

        .actions{
            display:grid;
            grid-template-columns:1fr auto;
            gap:10px;
            margin-top:18px;
        }

        .add-cart{
            height:48px;
            border:0;
            border-radius:10px;
            background:var(--red);
            color:#fff;
            font-weight:700;
            cursor:pointer;
        }

        .add-cart:hover{
            background:var(--red-dark);
        }

        .add-cart:disabled{
            opacity:.45;
            cursor:not-allowed;
        }

        .wish{
            width:50px;
            height:48px;
            border:1px solid var(--border);
            border-radius:10px;
            background:var(--card);
            color:var(--text);
            font-size:20px;
            cursor:pointer;
        }

        .message{
            display:none;
            margin-top:12px;
            padding:12px;
            border-radius:9px;
            background:rgba(226,27,35,.08);
            color:var(--red);
            font-size:13px;
        }

        .info-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:10px;
            margin-top:18px;
        }

        .info{
            padding:13px;
            background:var(--bg);
            border-radius:10px;
            text-align:center;
            font-size:12px;
            color:var(--muted);
        }

        .info strong{
            display:block;
            color:var(--text);
            margin-bottom:5px;
        }

        .related-note{
            margin-top:26px;
            color:var(--muted);
            font-size:13px;
        }

        @media(max-width:900px){
            .product-layout{
                grid-template-columns:1fr;
            }

            .nav-links{
                display:none;
            }
        }

        @media(max-width:560px){
            .container{
                width:92%;
            }

            .details,
            .gallery{
                padding:15px;
            }

            .title{
                font-size:23px;
            }

            .price{
                font-size:25px;
            }

            .thumbs{
                grid-template-columns:repeat(4,1fr);
            }

            .info-grid{
                grid-template-columns:1fr;
            }
        }

        .reservation-btn{background:#14804a;color:#fff;border:0;border-radius:10px;padding:13px 18px;font-weight:700;cursor:pointer;min-height:46px}
        .reservation-btn:disabled{opacity:.45;cursor:not-allowed}
        .reservation-modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.58);z-index:9999;align-items:center;justify-content:center;padding:16px}
        .reservation-modal.open{display:flex}
        .reservation-dialog{background:var(--card);color:var(--text);width:min(100%,460px);border-radius:18px;padding:22px;box-shadow:var(--shadow);max-height:90vh;overflow:auto}
        .reservation-dialog h3{margin-bottom:14px}
        .reservation-dialog label{display:block;margin:10px 0 5px;font-size:14px}
        .reservation-dialog input{width:100%;padding:12px;border:1px solid var(--border);border-radius:9px;background:var(--bg);color:var(--text)}
        .reservation-dialog-actions{display:flex;gap:9px;margin-top:16px}
        .reservation-dialog-actions button{flex:1;padding:12px;border:0;border-radius:9px;cursor:pointer;font-weight:700}
        .reservation-submit{background:#14804a;color:#fff}
        .reservation-cancel{background:var(--border);color:var(--text)}
        .reservation-feedback{margin-top:12px;font-size:14px}
    </style>
@include('partials.national-day-theme')
</head>

<body>
<header class="topbar">
    <div class="nav">
        <a class="brand" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.jpeg') }}" alt="لمسة أنوثة">
        </a>

        <nav class="nav-links">
            <a href="{{ url('/') }}">الرئيسية</a>
            <a href="{{ route('products.index') }}">المنتجات</a>
            <a href="{{ route('account.index') }}">حسابي</a>
            <a href="{{ route('cart.index') }}">السلة</a>
        </nav>

        <div class="nav-tools">
            <button class="tool" id="theme">☾</button>
            <button class="tool" id="language">English</button>
        </div>
    </div>
</header>

<main class="container">

    <div class="breadcrumb">
        <a href="{{ url('/') }}">الرئيسية</a>
        <span>/</span>
        <a href="{{ route('products.index') }}">المنتجات</a>

        @if($product->category)
            <span>/</span>
            <span>{{ $product->category->name_ar ?? '' }}</span>
        @endif

        <span>/</span>
        <span>{{ $product->name_ar ?? 'المنتج' }}</span>
    </div>

    <section class="product-layout">

        <div class="gallery">

            @php
                $mainImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();

                $imagePath = null;

                if ($mainImage && !empty($mainImage->image)) {
                    $imagePath = str_starts_with($mainImage->image, 'http')
                        ? $mainImage->image
                        : asset('storage/' . ltrim($mainImage->image, '/'));
                }
            @endphp

            <div class="main-image" id="mainImageBox">
                @if($imagePath)
                    <img id="mainImage" src="{{ $imagePath }}" alt="{{ $product->name_ar }}" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                @else
                    <div class="placeholder">🛍️</div>
                @endif

                @php
                    $badgeAssignments = collect($productBadgeAssignments ?? []);
                    $badgePositions = [
                        'top_right',
                        'top_left',
                        'bottom_right',
                        'bottom_left',
                    ];
                @endphp

                @foreach($badgePositions as $badgePosition)
                    @php
                        $positionAssignments = $badgeAssignments
                            ->filter(function ($assignment) use ($badgePosition) {
                                return $assignment->badge
                                    && $assignment->badge->position === $badgePosition;
                            });
                    @endphp

                    @if($positionAssignments->isNotEmpty())
                        <div class="product-badge-stack product-badge-stack--{{ str_replace('_', '-', $badgePosition) }}">
                            @foreach($positionAssignments as $assignment)
                                @php
                                    $customBadge = $assignment->badge;
                                    $badgeShape = in_array(
                                        $customBadge->shape,
                                        [
                                            'pill',
                                            'rounded',
                                            'square',
                                            'corner',
                                            'ribbon',
                                            'slanted',
                                            'hexagon',
                                            'burst',
                                            'ticket',
                                            'outline',
                                        ],
                                        true
                                    ) ? $customBadge->shape : 'pill';
                                @endphp

                                <span
                                    class="product-custom-badge product-custom-badge--{{ $badgeShape }}"
                                    data-product-badge
                                    data-variant-id="{{ $assignment->product_variant_id ?? '' }}"
                                    style="background-color:{{ $customBadge->background_color }};color:{{ $customBadge->text_color }}"
                                    @if($assignment->product_variant_id) hidden @endif
                                >
                                    @if(!empty($customBadge->icon))
                                        <span>{{ $customBadge->icon }}</span>
                                    @endif
                                    <span>{{ $customBadge->name_ar }}</span>
                                </span>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </div>

            @if($product->images->count() > 1)
                <div class="thumbs">
                    @foreach($product->images as $index => $image)
                        @php
                            $thumbPath = str_starts_with($image->image ?? '', 'http')
                                ? $image->image
                                : asset('storage/' . ltrim($image->image ?? '', '/'));
                        @endphp

                        @if(!empty($image->image))
                            <button
                                class="thumb {{ $index === 0 ? 'active' : '' }}"
                                type="button"
                                data-image="{{ $thumbPath }}"
                            >
                                <img src="{{ $thumbPath }}" alt="{{ $product->name_ar }}" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                            </button>
                        @endif
                    @endforeach
                </div>
            @endif

        </div>

        <div class="details">

            @if($product->category)
                <div class="category">
                    {{ $product->category->name_ar ?? '' }}
                </div>
            @endif

            <h1 class="title" id="productName">
                {{ $product->name_ar ?? '' }}
            </h1>

            <div class="sku">SKU: <span id="displaySku">{{ $product->sku ?? '-' }}</span></div>

            <div class="price-row">
                <div class="price" id="displayPrice" data-omr-price="{{ $product->price ?? 0 }}"></div>

                @if(!empty($product->compare_price) && $product->compare_price > $product->price)
                    <div class="compare" data-omr-price="{{ $product->compare_price }}"></div>

                    <span class="badge">خصم</span>
                @endif

                @if(!empty($product->is_new))
                    <span class="badge">جديد</span>
                @endif

                @if(!empty($product->is_featured))
                    <span class="badge">مميز</span>
                @endif
            </div>

            <div class="description" id="productDescription">
                {!! nl2br(e($product->description_ar ?? '')) !!}
            </div>

            @php
                $activeVariants = $product->variants
                    ->where('is_active', true)
                    ->values();

                $colors = $activeVariants
                    ->filter(fn($v) => !empty($v->color_name_ar))
                    ->unique('color_name_ar')
                    ->values();

                $sizes = $activeVariants
                    ->filter(fn($v) => !empty($v->size))
                    ->pluck('size')
                    ->unique()
                    ->values();
            @endphp

            @if($colors->count())
                <div class="option-block">
                    <div class="option-title">
                        <span>اللون</span>
                        <small id="selectedColorLabel"></small>
                    </div>

                    <div class="choices" id="colorChoices">
                        @foreach($colors as $color)
                            <button
                                type="button"
                                class="choice color-choice"
                                data-color="{{ $color->color_name_ar }}"
                            >
                                @php
                                    $colorImage = $color->image ?? null;
                                    $colorImageUrl = $colorImage
                                        ? (str_starts_with($colorImage, 'http')
                                            ? $colorImage
                                            : asset('storage/' . ltrim($colorImage, '/')))
                                        : null;
                                @endphp

                                @if($colorImageUrl)
                                    <img class="color-thumb" src="{{ $colorImageUrl }}" alt="{{ $color->color_name_ar }}" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
                                @elseif(!empty($color->color_code))
                                    <span class="dot" style="background:{{ $color->color_code }}"></span>
                                @else
                                    <span class="dot" style="background:#d8d8d8"></span>
                                @endif

                                <span>{{ $color->color_name_ar }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($sizes->count())
                <div class="option-block">
                    <div class="option-title">
                        <span>المقاس</span>
                        <small id="selectedSizeLabel"></small>
                    </div>

                    <div class="choices" id="sizeChoices">
                        @foreach($sizes as $size)
                            <button
                                type="button"
                                class="choice"
                                data-size="{{ $size }}"
                            >
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="selection-summary" id="selectionSummary">
                اختاري اللون والمقاس المطلوبين.
            </div>

            <div class="stock-box" id="stockBox">
                اختاري اللون والمقاس لمعرفة التوفر.
            </div>

            <form class="purchase-form" method="POST" action="{{ route('cart.add') }}" id="addToCartForm">
                @csrf
                <input type="hidden" name="product_variant_id" id="selectedVariantId" value="">

                <div class="qty-line">
                    <div class="qty-field">
                        <label for="quantityInput">الكمية</label>
                        <input type="number" name="quantity" id="quantityInput" value="1" min="1">
                    </div>
                </div>

                <div class="actions">
                    <button class="add-cart" id="addToCart" type="submit" disabled>
                        أضيفي للسلة
                    </button>

                    @if(config('storefront.storefront.enable_product_reservations', false))
                        <button class="reservation-btn" id="openReservation" type="button" disabled>احجزي المنتج</button>
                    @endif

                    <button class="wish" id="wishlistButton" type="button" title="المفضلة">
                        ♡
                    </button>
                </div>
            </form>

            <div class="message" id="message"></div>

            @if(config('storefront.storefront.enable_product_reservations', false))
                <div class="reservation-modal" id="reservationModal" aria-hidden="true">
                    <div class="reservation-dialog" role="dialog" aria-modal="true" aria-labelledby="reservationTitle">
                        <h3 id="reservationTitle">طلب حجز المنتج</h3>
                        <p class="muted">سيتم إرسال طلبك للإدارة لمراجعته وتأكيده.</p>
                        <label for="reservationCustomerName">الاسم الكامل</label>
                        <input id="reservationCustomerName" maxlength="200" autocomplete="name" required>
                        <label for="reservationCustomerPhone">رقم الجوال</label>
                        <input id="reservationCustomerPhone" maxlength="30" autocomplete="tel" inputmode="tel" required>
                        <label for="reservationCustomerEmail">البريد الإلكتروني (اختياري)</label>
                        <input id="reservationCustomerEmail" type="email" maxlength="255" autocomplete="email">
                        <div class="reservation-dialog-actions">
                            <button type="button" class="reservation-cancel" id="closeReservation">إغلاق</button>
                            <button type="button" class="reservation-submit" id="submitReservation">إرسال طلب الحجز</button>
                        </div>
                        <div class="reservation-feedback" id="reservationFeedback" role="status"></div>
                    </div>
                </div>
            @endif

            <div class="info-grid">
                <div class="info">
                    <strong>الدفع</strong>
                    خيارات دفع متعددة
                </div>

                <div class="info">
                    <strong>الشحن</strong>
                    حسب المحافظة والمنطقة
                </div>

                <div class="info">
                    <strong>الاستبدال</strong>
                    حسب سياسة المتجر
                </div>
            </div>

        </div>

    </section>


</main>

@php
    /*
     * تجهيز البيانات خارج @json يمنع Blade من تفسير أقواس
     * الـ Closure بصورة خاطئة وإظهار خطأ Unclosed '['.
     */
    $variantPayload = $activeVariants
        ->map(function ($variant) {
            $variantImageUrl = null;

            if (!empty($variant->image)) {
                $variantImageUrl = str_starts_with($variant->image, 'http')
                    ? $variant->image
                    : asset('storage/' . ltrim($variant->image, '/'));
            }

            return [
                'id' => $variant->id,
                'color' => $variant->color_name_ar,
                'size' => $variant->size,
                'stock' => (int) ($variant->stock_quantity ?? 0),
                'price' => $variant->price,
                'sku' => $variant->sku,
                'image' => $variantImageUrl,
            ];
        })
        ->values()
        ->all();
@endphp

<script>
    const variants = {!! json_encode(
        $variantPayload,
        JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES
        | JSON_HEX_TAG
        | JSON_HEX_AMP
        | JSON_HEX_APOS
        | JSON_HEX_QUOT
    ) !!};

    let selectedColor = null;
    let selectedSize = null;
    let selectedVariant = null;

    const colorButtons = [...document.querySelectorAll('[data-color]')];
    const sizeButtons = [...document.querySelectorAll('[data-size]')];

    const stockBox = document.getElementById('stockBox');
    const addToCart = document.getElementById('addToCart');
    const message = document.getElementById('message');
    const selectedVariantId = document.getElementById('selectedVariantId');
    const quantityInput = document.getElementById('quantityInput');
    const displayPrice = document.getElementById('displayPrice');
    const displaySku = document.getElementById('displaySku');
    const selectionSummary = document.getElementById('selectionSummary');
    const productBadges = [...document.querySelectorAll('[data-product-badge]')];
    const reservationButton = document.getElementById('openReservation');
    const reservationModal = document.getElementById('reservationModal');
    const hasVariants = variants.length > 0;
    const productId = @json($product->id);
    const productName = @json($product->name_ar ?? '');
    const baseProductPrice = Number(@json((float) ($product->price ?? 0)));

    function openReservationModal() {
        if (!reservationModal) return;
        reservationModal.classList.add('open');
        reservationModal.setAttribute('aria-hidden', 'false');
        document.getElementById('reservationFeedback').textContent = '';
    }
    function closeReservationModal() {
        if (!reservationModal) return;
        reservationModal.classList.remove('open');
        reservationModal.setAttribute('aria-hidden', 'true');
    }
    if (reservationButton) reservationButton.addEventListener('click', openReservationModal);
    if (document.getElementById('closeReservation')) document.getElementById('closeReservation').addEventListener('click', closeReservationModal);
    if (reservationModal) reservationModal.addEventListener('click', e => { if (e.target === reservationModal) closeReservationModal(); });

    async function submitProductReservation() {
        const feedback = document.getElementById('reservationFeedback');
        const submit = document.getElementById('submitReservation');
        const name = document.getElementById('reservationCustomerName').value.trim();
        const phone = document.getElementById('reservationCustomerPhone').value.trim();
        const email = document.getElementById('reservationCustomerEmail').value.trim();
        const quantity = Math.max(1, Number(quantityInput.value || 1));
        if (!name || !phone) { feedback.textContent = 'يرجى إدخال الاسم ورقم الجوال.'; return; }
        if (hasVariants && !selectedVariant) { feedback.textContent = 'يرجى اختيار اللون والمقاس أولاً.'; return; }
        if (selectedVariant && quantity > Number(selectedVariant.stock || 0)) { feedback.textContent = 'الكمية المطلوبة غير متوفرة.'; return; }
        submit.disabled = true;
        feedback.textContent = 'جارٍ إرسال طلب الحجز…';
        try {
            const response = await fetch(@json(route('product-reservations.store')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                body: JSON.stringify({ product_id: productId, product_variant_id: selectedVariant?.id || null, quantity, customer_name: name, customer_phone: phone, customer_email: email || null })
            });
            const result = await response.json();
            if (!response.ok) {
                const errors = result.errors ? Object.values(result.errors).flat().join(' ') : (result.message || 'تعذر إرسال الحجز.');
                throw new Error(errors);
            }
            feedback.textContent = `تم استلام طلبك. رقم الحجز: ${result.reservation_number}`;
            submit.textContent = 'تم الإرسال';
        } catch (error) {
            feedback.textContent = error.message || 'حدث خطأ، يرجى المحاولة مرة أخرى.';
            submit.disabled = false;
        }
    }
    if (document.getElementById('submitReservation')) document.getElementById('submitReservation').addEventListener('click', submitProductReservation);

    function updateProductBadges(variantId = null) {
        productBadges.forEach(badge => {
            const badgeVariantId = badge.dataset.variantId || '';
            badge.hidden = badgeVariantId !== ''
                && String(badgeVariantId) !== String(variantId ?? '');
        });
    }

    function findVariant() {
        const needsColor = colorButtons.length > 0;
        const needsSize = sizeButtons.length > 0;

        if ((needsColor && selectedColor === null) || (needsSize && selectedSize === null)) {
            selectedVariant = null;
            updateAvailability();
            return;
        }

        selectedVariant = variants.find(v => {
            const colorMatches = !needsColor || v.color === selectedColor;
            const sizeMatches = !needsSize || String(v.size) === String(selectedSize);
            return colorMatches && sizeMatches;
        }) || null;

        updateAvailability();
    }

    function updateAvailability() {
        if (!selectedVariant) {
            updateProductBadges(null);
            stockBox.className = 'stock-box';
            stockBox.textContent = 'اختاري الخيارات المتاحة لمعرفة التوفر.';
            addToCart.disabled = true;
            if (reservationButton) reservationButton.disabled = hasVariants || baseProductPrice <= 0;
            selectedVariantId.value = '';
            selectionSummary.textContent = 'اختاري اللون والمقاس المطلوبين.';
            return;
        }

        const stock = Number(selectedVariant.stock || 0);
        const price = Number(selectedVariant.price ?? {{ (float)($product->price ?? 0) }});

        updateProductBadges(selectedVariant.id);

        selectedVariantId.value = selectedVariant.id;
        quantityInput.max = Math.max(stock, 1);
        displayPrice.dataset.omrPrice = price;
        displaySku.textContent = selectedVariant.sku || '{{ $product->sku ?? '-' }}';

        const parts = [];
        if (selectedVariant.color) parts.push('اللون: ' + selectedVariant.color);
        if (selectedVariant.size) parts.push('المقاس: ' + selectedVariant.size);
        selectionSummary.textContent = parts.length ? 'تم اختيار ' + parts.join(' • ') : 'تم اختيار المنتج';

        if (selectedVariant.image) {
            const image = document.getElementById('mainImage');
            if (image) image.src = selectedVariant.image;
        }

        if (stock <= 0) {
            stockBox.className = 'stock-box stock-out';
            stockBox.textContent = 'هذا الخيار نافد من المخزون.';
            addToCart.disabled = true;
            if (reservationButton) reservationButton.disabled = true;
        } else if (stock <= 5) {
            stockBox.className = 'stock-box stock-low';
            stockBox.textContent = `متبقي ${stock} فقط.`;
            addToCart.disabled = false;
            if (reservationButton) reservationButton.disabled = false;
        } else {
            stockBox.className = 'stock-box stock-ok';
            stockBox.textContent = 'متوفر في المخزون.';
            addToCart.disabled = false;
            if (reservationButton) reservationButton.disabled = false;
        }
    }

    colorButtons.forEach(button => {
        button.addEventListener('click', () => {
            colorButtons.forEach(b => b.classList.remove('active'));
            button.classList.add('active');

            selectedColor = button.dataset.color;
            document.getElementById('selectedColorLabel').textContent = selectedColor;

            refreshSizeAvailability();
            findVariant();
        });
    });

    sizeButtons.forEach(button => {
        button.addEventListener('click', () => {
            if (button.classList.contains('disabled')) return;

            sizeButtons.forEach(b => b.classList.remove('active'));
            button.classList.add('active');

            selectedSize = button.dataset.size;
            document.getElementById('selectedSizeLabel').textContent = selectedSize;

            findVariant();
        });
    });

    function refreshSizeAvailability() {
        sizeButtons.forEach(button => {
            const size = button.dataset.size;

            const matching = variants.some(v => {
                const colorMatches = selectedColor === null || v.color === selectedColor;

                return colorMatches
                    && String(v.size) === String(size)
                    && Number(v.stock || 0) > 0;
            });

            button.classList.toggle('disabled', !matching);

            if (!matching && button.classList.contains('active')) {
                button.classList.remove('active');
                selectedSize = null;
            }
        });
    }

    document.querySelectorAll('.thumb').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.thumb').forEach(b => b.classList.remove('active'));
            button.classList.add('active');

            const image = document.getElementById('mainImage');

            if (image) {
                image.src = button.dataset.image;
            }
        });
    });

    document.getElementById('addToCartForm').addEventListener('submit', (event) => {
        if (!selectedVariant || Number(selectedVariant.stock || 0) <= 0) {
            event.preventDefault();
            message.style.display = 'block';
            message.textContent = 'اختاري اللون والمقاس المتوفرين أولًا.';
        }
    });

    document.getElementById('wishlistButton').addEventListener('click', function () {
        this.textContent = this.textContent === '♡' ? '♥' : '♡';

        message.style.display = 'block';
        message.textContent = 'سيتم ربط المفضلة بحساب العميل في مرحلة الحساب والمفضلة.';
    });

    let theme = localStorage.siteTheme || 'light';

    function applyTheme() {
        document.body.classList.toggle('dark', theme === 'dark');
        document.getElementById('theme').textContent = theme === 'dark' ? '☀' : '☾';
    }

    document.getElementById('theme').addEventListener('click', () => {
        theme = theme === 'dark' ? 'light' : 'dark';
        localStorage.siteTheme = theme;
        applyTheme();
    });

    document.getElementById('language').addEventListener('click', () => {
        alert('سيتم ربط النصوص الإنجليزية الكاملة ببيانات المنتج في مرحلة توحيد الترجمة.');
    });

    applyTheme();

    if (colorButtons.length === 1) {
        colorButtons[0].click();
    }

    if (sizeButtons.length === 1 && !sizeButtons[0].classList.contains('disabled')) {
        sizeButtons[0].click();
    }

    if (colorButtons.length === 0 && sizeButtons.length === 0 && variants.length === 0 && reservationButton && baseProductPrice > 0) {
        reservationButton.disabled = false;
    }

    if (colorButtons.length === 0 && sizeButtons.length === 0 && variants.length === 1) {
        selectedVariant = variants[0];
        updateAvailability();
    }
</script>

</body>
</html>
