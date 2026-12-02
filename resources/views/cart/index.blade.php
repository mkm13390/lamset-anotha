@extends('layouts.store')

@section('title', 'سلة التسوق | لمسة أنوثة')

@push('styles')
<style>
.cart-page{padding:34px 0 70px}
.cart-head{display:flex;justify-content:space-between;align-items:end;gap:16px;margin-bottom:18px}
.cart-head h1{margin:0;font-size:34px}.cart-head p{margin:5px 0 0;color:var(--sf-muted)}
.cart-layout{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(300px,.72fr);gap:22px}
.cart-panel,.summary{background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:18px}
.cart-panel-head{padding:18px 20px;border-bottom:1px solid var(--sf-border);display:flex;justify-content:space-between;gap:12px}
.cart-items{padding:0 20px}
.cart-item{display:grid;grid-template-columns:96px 1fr auto;gap:15px;align-items:center;padding:18px 0;border-bottom:1px solid var(--sf-border)}
.cart-item:last-child{border-bottom:0}.photo{width:96px;height:108px;border-radius:12px;background:var(--sf-surface-2);overflow:hidden;display:grid;place-items:center}
.photo img{width:100%;height:100%;object-fit:cover}.item-name{font-size:16px;font-weight:800}.meta{font-size:12px;color:var(--sf-muted);line-height:1.8;margin:5px 0}
.price{font-weight:800}.unit-price{display:block;margin-top:3px;font-size:11px;color:var(--sf-muted)}.item-actions{display:flex;flex-direction:column;align-items:end;gap:9px}.qty-form{display:grid;grid-template-columns:40px 52px 40px;align-items:center;border:1px solid var(--sf-border);border-radius:11px;overflow:hidden;background:var(--sf-bg)}
.qty-value{height:40px;display:grid;place-items:center;font-weight:800;border-inline:1px solid var(--sf-border)}.qty-btn{height:40px;border:0;background:var(--sf-surface);color:var(--sf-text);font-size:21px;cursor:pointer}.qty-btn:disabled{opacity:.35;cursor:not-allowed}
.stock-note{font-size:11px;color:var(--sf-muted)}.stock-warning{color:#a23737;font-weight:700}
.remove{border:0;background:transparent;color:#a23737;cursor:pointer;font-size:12px}
.summary{padding:20px;position:sticky;top:145px;height:max-content}.summary h2{margin:0 0 15px}.line{display:flex;justify-content:space-between;gap:10px;padding:10px 0;color:var(--sf-muted)}
.line strong{color:var(--sf-text)}.discount{color:#1f7a4d}.discount strong{color:#1f7a4d}.total{border-top:1px solid var(--sf-border);margin-top:8px;padding-top:15px;font-size:18px}
.total strong{font-size:22px}.coupon{display:grid;grid-template-columns:1fr auto;gap:7px;margin-top:15px}.coupon input{min-width:0;height:44px;border:1px solid var(--sf-border);border-radius:10px;background:var(--sf-bg);color:var(--sf-text);padding:0 12px}
.coupon button{border:0;border-radius:10px;background:var(--sf-primary);color:var(--sf-primary-text);padding:0 15px;cursor:pointer}.coupon-active{margin-top:12px;padding:11px;border:1px solid #b9ddca;border-radius:10px;color:#1f7a4d;display:flex;justify-content:space-between;gap:10px}
.cart-actions{display:grid;gap:9px;margin-top:16px}.cart-actions .sf-button{width:100%}.checkout-disabled{opacity:.55;cursor:not-allowed;pointer-events:none}.cart-notice{padding:12px 14px;border-radius:11px;margin-bottom:14px;font-size:13px}.cart-notice--error{background:#fff0f0;border:1px solid #efc3c3;color:#8b2525}.cart-notice--success{background:#effaf4;border:1px solid #b9ddca;color:#1f6d46}.field-error{margin-top:7px;color:#a23737;font-size:12px}.free-shipping{margin:14px 0;padding:12px;border-radius:11px;background:var(--sf-bg)}.free-shipping__bar{height:7px;border-radius:999px;background:var(--sf-border);overflow:hidden;margin-top:8px}.free-shipping__bar span{display:block;height:100%;background:#1f7a4d;border-radius:inherit}.empty-cart{text-align:center;padding:65px 20px}.empty-cart .icon{font-size:60px}
@media(max-width:850px){.cart-layout{grid-template-columns:1fr}.summary{position:static}}
@media(max-width:620px){.cart-item{grid-template-columns:76px 1fr}.photo{width:76px;height:88px}.item-actions{grid-column:1/-1;align-items:stretch}.qty-form{justify-content:space-between}.cart-head{align-items:flex-start;flex-direction:column}}
</style>
@endpush

@section('content')
@php
    $cartItems = $cart ?? [];
    $cartSubtotal = (float)($subtotal ?? 0);
    $cartDiscount = (float)($discount ?? 0);
    $cartTotal = (float)($total ?? max($cartSubtotal - $cartDiscount, 0));
    $cartCount = collect($cartItems)->sum(fn($item) => (int)($item['quantity'] ?? 0));
    $hasStockIssues = collect($cartItems)->contains(function ($item) {
        $quantity = (int)($item['quantity'] ?? 0);
        $available = (int)($item['stock_quantity'] ?? 0);
        return $available <= 0 || $quantity > $available;
    });
    $freeThreshold = (float)($freeShippingThreshold ?? 0);
    $freeRemaining = max($freeThreshold - $cartSubtotal, 0);
    $freeProgress = $freeThreshold > 0
        ? min(($cartSubtotal / $freeThreshold) * 100, 100)
        : 0;
@endphp

<section class="cart-page">
    <div class="sf-container">
        <div class="cart-head">
            <div>
                <h1 data-i18n-ar="سلة التسوق" data-i18n-en="Shopping cart">سلة التسوق</h1>
                <p>{{ $cartCount }} منتج في السلة</p>
            </div>
            <a class="sf-button sf-button--secondary" href="{{ route('products.index') }}">متابعة التسوق</a>
        </div>

        @if($hasStockIssues)
            <div class="cart-notice cart-notice--error">
                تغير مخزون أحد المنتجات. عدّلي الكمية أو احذفي المنتج قبل إتمام الطلب.
            </div>
        @endif

        @if(count($cartItems))
            <div class="cart-layout">
                <section class="cart-panel">
                    <div class="cart-panel-head">
                        <strong>منتجاتك</strong>
                        <span class="sf-muted">{{ $cartCount }} قطعة</span>
                    </div>

                    <div class="cart-items">
                        @foreach($cartItems as $item)
                            @php
                                $quantity = (int)($item['quantity'] ?? 1);
                                $availableStock = (int)($item['stock_quantity'] ?? 0);
                                $hasStockProblem = $availableStock <= 0 || $quantity > $availableStock;
                                $price = (float)($item['price'] ?? 0);
                                $lineTotal = $price * $quantity;
                                $imagePath = null;
                                if (!empty($item['image'])) {
                                    $imagePath = str_starts_with($item['image'], 'http')
                                        ? $item['image']
                                        : asset('storage/' . ltrim($item['image'], '/'));
                                }
                            @endphp

                            <article class="cart-item">
                                <div class="photo">
                                    @if($imagePath)
                                        <img src="{{ $imagePath }}" alt="{{ $item['name_ar'] ?? 'منتج' }}">
                                    @else
                                        👜
                                    @endif
                                </div>

                                <div>
                                    <a class="item-name" href="{{ route('products.show', $item['product_id']) }}">{{ $item['name_ar'] ?? 'منتج' }}</a>
                                    <div class="meta">
                                        @if(!empty($item['sku']))SKU: {{ $item['sku'] }}<br>@endif
                                        @if(!empty($item['color_name_ar']))اللون: {{ $item['color_name_ar'] }}<br>@endif
                                        @if(!empty($item['size']))المقاس: {{ $item['size'] }}@endif
                                    </div>
                                    <div class="price">{{ number_format($lineTotal,3) }} <x-omr-symbol /></div>
                                    <span class="unit-price">{{ number_format($price,3) }} <x-omr-symbol /> للقطعة</span>
                                </div>

                                <div class="item-actions">
                                    <form class="qty-form" method="POST" action="{{ route('cart.update', $item['product_variant_id']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="qty-btn" type="submit" name="quantity" value="{{ max(1, $quantity - 1) }}" aria-label="تقليل الكمية" @disabled($quantity <= 1)>−</button>
                                        <span class="qty-value">{{ $quantity }}</span>
                                        <button class="qty-btn" type="submit" name="quantity" value="{{ $quantity + 1 }}" aria-label="زيادة الكمية" @disabled($availableStock <= 0 || $quantity >= $availableStock)>+</button>
                                    </form>

                                    <div class="stock-note {{ $hasStockProblem ? 'stock-warning' : '' }}">
                                        {{ $availableStock > 0 ? 'المتوفر: '.$availableStock : 'نفد من المخزون' }}
                                    </div>

                                    <form method="POST" action="{{ route('cart.remove', $item['product_variant_id']) }}" onsubmit="return confirm('هل تريد حذف هذا المنتج من السلة؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="remove" type="submit">حذف من السلة</button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <aside class="summary">
                    <h2>ملخص الطلب</h2>

                    <div class="line">
                        <span>المجموع الفرعي</span>
                        <strong>{{ number_format($cartSubtotal,3) }} <x-omr-symbol /></strong>
                    </div>

                    @if($cartDiscount > 0)
                        <div class="line discount">
                            <span>الخصم</span>
                            <strong>-{{ number_format($cartDiscount,3) }} <x-omr-symbol /></strong>
                        </div>
                    @endif

                    <div class="line">
                        <span>الشحن</span>
                        <strong>يُحسب عند إتمام الطلب</strong>
                    </div>

                    <div class="line total">
                        <span>الإجمالي الحالي</span>
                        <strong>{{ number_format($cartTotal,3) }} <x-omr-symbol /></strong>
                    </div>

                    @if($freeThreshold > 0)
                        <div class="free-shipping">
                            @if($freeRemaining > 0)
                                أضيفي <strong>{{ number_format($freeRemaining,3) }} <x-omr-symbol /></strong> لاحتمال الحصول على الشحن المجاني حسب المنطقة.
                            @else
                                <strong>تهانينا!</strong> وصل الطلب إلى حد الشحن المجاني في المناطق المؤهلة.
                            @endif
                            <div class="free-shipping__bar"><span style="width:{{ $freeProgress }}%"></span></div>
                        </div>
                    @endif

                    @if($coupon)
                        <div class="coupon-active">
                            <span>الكوبون: <strong>{{ $coupon->code }}</strong></span>
                            <form method="POST" action="{{ route('cart.coupon.remove') }}">
                                @csrf
                                @method('DELETE')
                                <button class="remove" type="submit">إزالة</button>
                            </form>
                        </div>
                    @else
                        <form class="coupon" method="POST" action="{{ route('cart.coupon.apply') }}">
                            @csrf
                            <input name="coupon_code" placeholder="رمز الخصم" required>
                            <button type="submit">تطبيق</button>
                        </form>
                        @error('coupon_code')<div class="field-error">{{ $message }}</div>@enderror
                    @endif


@push('styles')
<style>
.available-coupons{margin-top:16px;padding:16px;background:var(--sf-surface);border:1px solid var(--sf-border);border-radius:14px}
.available-coupons__header{display:flex;justify-content:space-between;align-items:baseline;gap:10px;margin-bottom:8px}
.available-coupons__header span,.available-coupon__details small{font-size:12px;color:var(--sf-muted)}
.available-coupon{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--sf-border)}
.available-coupon:last-child{border-bottom:0}
.available-coupon__details{display:flex;flex-direction:column;gap:4px}
.available-coupon__details strong{font-size:15px}
.available-coupon__actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.available-coupon__actions form{margin:0}
.available-coupon__actions button{border:1px solid var(--sf-border);border-radius:9px;padding:9px 12px;font:inherit;font-size:13px;cursor:pointer;background:var(--sf-bg);color:var(--sf-text)}
.available-coupon__actions .available-coupon__apply{background:var(--sf-primary);color:var(--sf-primary-text);border-color:transparent}
.available-coupon__actions button:disabled{opacity:.65;cursor:default}
@media(max-width:620px){.available-coupons__header{align-items:flex-start;flex-direction:column;gap:4px}.available-coupon{align-items:flex-start;flex-direction:column}.available-coupon__actions{width:100%}}
</style>
@endpush

<div class="available-coupons">
    <div class="available-coupons__header">
        <strong>الكوبونات المتاحة</strong>
        <span>اختر كوبونًا لتطبيقه أو انسخ رمزه</span>
    </div>

    @forelse($availableCoupons as $availableCoupon)
        <div class="available-coupon">
            <div class="available-coupon__details">
                <strong>{{ $availableCoupon->code }}</strong>

                @if($availableCoupon->name)
                    <span>{{ $availableCoupon->name }}</span>
                @endif

                @if($availableCoupon->discount_type === 'percentage')
                    <span>خصم {{ number_format((float) $availableCoupon->discount_value, 2) }}%</span>
                @else
                    <span>خصم {{ number_format((float) $availableCoupon->discount_value, 3) }} <x-omr-symbol /></span>
                @endif

                @if((float) $availableCoupon->minimum_order_amount > 0)
                    <small>
                        الحد الأدنى للطلب:
                        {{ number_format((float) $availableCoupon->minimum_order_amount, 3) }}
                        <x-omr-symbol />
                    </small>
                @endif
            </div>

            <div class="available-coupon__actions">
                @if(($coupon?->code ?? null) === $availableCoupon->code)
                    <button type="button" class="available-coupon__apply" disabled>مطبق</button>
                @else
                    <form method="POST" action="{{ route('cart.coupon.apply') }}">
                        @csrf
                        <input type="hidden" name="coupon_code" value="{{ $availableCoupon->code }}">
                        <button type="submit" class="available-coupon__apply">تطبيق</button>
                    </form>
                @endif

                <button
                    type="button"
                    class="available-coupon__copy"
                    data-coupon-code="{{ $availableCoupon->code }}"
                    onclick="if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(this.dataset.couponCode).then(() => { this.textContent = 'تم النسخ'; }).catch(() => window.prompt('انسخ الكود:', this.dataset.couponCode)); } else { window.prompt('انسخ الكود:', this.dataset.couponCode); }"
                >نسخ الكود</button>
            </div>
        </div>
    @empty
        <p class="sf-muted">لا توجد كوبونات متاحة لهذا الطلب حاليًا.</p>
    @endforelse
</div>

                    <div class="cart-actions">
                        <a class="sf-button sf-button--primary {{ $hasStockIssues ? 'checkout-disabled' : '' }}" href="{{ $hasStockIssues ? '#' : route('checkout.index') }}" @if($hasStockIssues) aria-disabled="true" @endif>إتمام الطلب</a>

                        <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('هل تريد إفراغ السلة بالكامل؟')">
                            @csrf
                            @method('DELETE')
                            <button class="sf-button sf-button--secondary" type="submit">إفراغ السلة</button>
                        </form>
                    </div>

                    <div class="sf-muted" style="text-align:center;margin-top:12px">🔒 طلبك وبياناتك محمية داخل النظام</div>
                </aside>
            </div>
        @else
            <div class="cart-panel empty-cart">
                <div class="icon">🛍</div>
                <h2>سلتك فارغة حاليًا</h2>
                <p class="sf-muted">تصفحي المنتجات وأضيفي القطع التي أعجبتك.</p>
                <a class="sf-button sf-button--primary" href="{{ route('products.index') }}">تصفحي المنتجات</a>
            </div>
        @endif
    </div>
</section>
@endsection
