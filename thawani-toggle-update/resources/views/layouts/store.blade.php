<!doctype html>
<html lang="{{ app()->getLocale() === 'en' ? 'en' : 'ar' }}"
      dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}"
      data-storefront data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#080808">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('storefront.brand.name_ar', 'لمسة أنوثة'))</title>
    <meta name="description" content="@yield('meta_description', 'متجر لمسة أنوثة للحقائب والأحذية والإكسسوارات')">
    @yield('meta')
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}?v=20260831-auth-currency-social">
    <style>
    .la-mini-item{display:grid;grid-template-columns:54px 1fr auto;gap:10px;align-items:center;padding:10px 0;border-bottom:1px solid var(--sf-border)}.la-mini-item__image{width:54px;height:60px;border-radius:9px;overflow:hidden;background:var(--sf-surface-2);display:grid;place-items:center}.la-mini-item__image img{width:100%;height:100%;object-fit:cover}.la-mini-item strong{font-size:12px}.la-mini-item small{display:block;color:var(--sf-muted);margin-top:3px}.la-mini-item__price{font-size:12px;white-space:nowrap}.la-mini-total{display:flex;justify-content:space-between;padding:14px 0 4px;font-size:14px}
    .la-payment-trust{margin-top:28px;margin-bottom:28px}.la-payment-trust__card{display:flex;align-items:center;justify-content:space-between;gap:22px;padding:20px 24px;border:1px solid var(--sf-border);border-radius:18px;background:var(--sf-surface);box-shadow:var(--sf-shadow)}.la-payment-trust__brand{display:flex;align-items:center;gap:16px}.la-payment-trust__brand img{width:170px;height:58px;object-fit:contain;background:#fff;border-radius:12px;padding:9px}.la-payment-trust__copy strong{display:block;font-size:17px;margin-bottom:5px}.la-payment-trust__copy span{color:var(--sf-muted);font-size:13px}.la-payment-trust__cards{display:flex;gap:8px;flex-wrap:wrap}.la-payment-badge{display:inline-flex;align-items:center;justify-content:center;min-width:70px;height:38px;padding:0 12px;border:1px solid var(--sf-border);border-radius:9px;background:var(--sf-bg);font-weight:800;font-size:12px}.la-payment-badge--visa{color:#1434cb;font-size:16px;font-style:italic}.la-payment-badge--mastercard{color:#e65400}.la-payment-badge--type{color:var(--sf-muted);font-weight:700}.la-whatsapp-label{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
    /* LAMSET_FLOATING_CONTROLS_FIX_2026_09_09: keep WhatsApp separate from the theme control. */
    .sf-whatsapp{position:fixed!important;right:max(18px,env(safe-area-inset-right))!important;left:auto!important;bottom:calc(108px + env(safe-area-inset-bottom))!important;z-index:10020!important}
    @media(min-width:721px){.sf-whatsapp{right:24px!important;left:auto!important;bottom:24px!important}}
    @media(max-width:720px){.la-payment-trust__card{flex-direction:column;text-align:center;padding:18px 14px}.la-payment-trust__brand{flex-direction:column;gap:8px}.la-payment-trust__cards{justify-content:center}.la-payment-trust__copy strong{font-size:15px}}
    </style>
    @stack('styles')
</head>
<body>
@php
    $layoutCart = session('cart', []);
    $layoutCartCount = collect($layoutCart)->sum(fn ($item) => (int) ($item['quantity'] ?? 0));
    $layoutCartSubtotal = collect($layoutCart)->sum(fn ($item) => (float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 0));
    $brandName = config('storefront.brand.name_ar', 'لمسة أنوثة');
    $whatsapp = preg_replace('/\D+/', '', (string) config('storefront.brand.whatsapp', '96895426555'));
    $whatsappUrl = 'https://api.whatsapp.com/send?phone=' . rawurlencode($whatsapp)
        . '&text=' . rawurlencode('مرحباً، أريد الاستفسار من متجر لمسة أنوثة.');
    $instagram = config('storefront.brand.instagram', 'mkm13390');
    $isBackoffice = auth()->check() && in_array(auth()->user()->role, ['admin', 'staff'], true);
@endphp

<div class="sf-announcement" data-announcement>
    <div class="sf-container sf-announcement__inner">
        <span data-i18n-ar="توصيل إلى جميع محافظات سلطنة عمان • دفع آمن عبر ثواني وبطاقات الائتمان والخصم"
              data-i18n-en="Delivery across Oman • Secure payment with Thawani, credit and debit cards">
            توصيل إلى جميع محافظات سلطنة عمان • دفع آمن عبر ثواني وبطاقات الائتمان والخصم
        </span>
        <button class="sf-icon-button sf-announcement__close" type="button" data-close-announcement aria-label="إغلاق">×</button>
    </div>
</div>

<header class="sf-header">
    <div class="sf-container la-header">
        <button class="sf-icon-button la-mobile-menu" type="button" data-mobile-menu-open aria-label="القائمة">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v2H4V6Zm0 5h16v2H4v-2Zm0 5h16v2H4v-2Z"/></svg>
        </button>

        <a class="sf-logo la-logo" href="{{ url('/') }}" aria-label="{{ $brandName }}">
            <img src="{{ asset('images/logo-header.png') }}" alt="{{ $brandName }}" width="184" height="82">
        </a>

        <nav class="la-main-nav" aria-label="التنقل الرئيسي">
            <a class="{{ request()->is('/') ? 'is-active' : '' }}" href="{{ url('/') }}" data-i18n-ar="الرئيسية" data-i18n-en="Home">الرئيسية</a>
            <a href="{{ route('products.index') }}" data-i18n-ar="الأقسام" data-i18n-en="Categories">الأقسام</a>
            <a href="{{ url('/#new-arrivals') }}" data-i18n-ar="وصل حديثًا" data-i18n-en="New arrivals">وصل حديثًا</a>
            <a href="{{ url('/contact') }}" data-i18n-ar="تواصل معنا" data-i18n-en="Contact us">تواصل معنا</a>
        </nav>

        <form class="la-header-search" action="{{ route('products.index') }}" method="GET" role="search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m20.7 19.3-4.2-4.2a7 7 0 1 0-1.4 1.4l4.2 4.2 1.4-1.4ZM5 11a6 6 0 1 1 12 0 6 6 0 0 1-12 0Z"/></svg>
            <input name="q" value="{{ request('q') }}" autocomplete="off"
                   data-placeholder-ar="ابحثي عن منتج..." data-placeholder-en="Search products..." placeholder="ابحثي عن منتج...">
        </form>

        <div class="la-header-tools">
            <button class="la-tool la-theme" type="button" data-theme-toggle aria-label="تغيير المظهر"><span data-theme-icon>☀</span></button>
            <button class="la-tool la-language" type="button" data-language-toggle>English</button>

            <details class="la-currency" data-currency-picker>
                <summary class="la-tool la-currency__summary">
                    <span data-current-currency-code>OMR</span>
                    <img data-current-currency-flag src="{{ asset('images/flags/oman.svg') }}" alt="OMR" width="26" height="18">
                    <span class="la-caret">⌄</span>
                </summary>
                <div class="la-currency__menu" role="menu">
                    <button type="button" data-currency-select="OMR" data-flag="{{ asset('images/flags/oman.svg') }}"><img src="{{ asset('images/flags/oman.svg') }}" alt=""> OMR</button>
                    <button type="button" data-currency-select="AED" data-flag="{{ asset('images/flags/uae.svg') }}"><img src="{{ asset('images/flags/uae.svg') }}" alt=""> AED</button>
                    <button type="button" data-currency-select="SAR" data-flag="{{ asset('images/flags/saudi.svg') }}"><img src="{{ asset('images/flags/saudi.svg') }}" alt=""> SAR</button>
                    <button type="button" data-currency-select="QAR" data-flag="{{ asset('images/flags/qatar.svg') }}"><img src="{{ asset('images/flags/qatar.svg') }}" alt=""> QAR</button>
                    <button type="button" data-currency-select="KWD" data-flag="{{ asset('images/flags/kuwait.svg') }}"><img src="{{ asset('images/flags/kuwait.svg') }}" alt=""> KWD</button>
                    <button type="button" data-currency-select="BHD" data-flag="{{ asset('images/flags/bahrain.svg') }}"><img src="{{ asset('images/flags/bahrain.svg') }}" alt=""> BHD</button>
                    <button type="button" data-currency-select="USD" data-flag="{{ asset('images/flags/usa.svg') }}"><img src="{{ asset('images/flags/usa.svg') }}" alt=""> USD</button>
                    <small data-i18n-ar="التحويل للعرض فقط، والدفع الأساسي بالريال العُماني." data-i18n-en="Display conversion only; checkout remains in OMR.">التحويل للعرض فقط، والدفع الأساسي بالريال العُماني.</small>
                </div>
            </details>

            @auth
                @if($isBackoffice)
                    <a class="la-login" href="{{ route('admin.dashboard') }}" data-i18n-ar="لوحة الإدارة" data-i18n-en="Admin">لوحة الإدارة</a>
                @else
                    <a class="la-login" href="{{ route('account.index') }}" data-i18n-ar="حسابي" data-i18n-en="My account">حسابي</a>
                @endif
            @else
                <a class="la-login" href="{{ route('login') }}" data-i18n-ar="تسجيل الدخول" data-i18n-en="Login">تسجيل الدخول</a>
            @endauth

            <button class="la-cart" type="button" data-mini-cart-open aria-label="السلة">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V6a5 5 0 0 1 10 0v2h2a1 1 0 0 1 1 1l-1 11a1 1 0 0 1-1 .9H6A1 1 0 0 1 5 20L4 9a1 1 0 0 1 1-1h2Zm2 0h6V6a3 3 0 0 0-6 0v2Z"/></svg>
                <b data-cart-count>{{ $layoutCartCount }}</b>
            </button>
        </div>
    </div>
</header>

<main class="sf-main">
    @if(session('success'))
        <div class="sf-container"><div class="sf-notice sf-notice--success">{{ session('success') }}</div></div>
    @endif

    @if($errors->any())
        <div class="sf-container"><div class="sf-notice sf-notice--error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div></div>
    @endif

    @yield('content')
</main>

@if(app(\App\Services\ThawaniPaymentService::class)->enabled())
<section class="sf-container la-payment-trust" aria-label="وسائل الدفع المدعومة">
    <div class="la-payment-trust__card">
        <div class="la-payment-trust__brand">
            <img src="{{ asset('images/thawani-pay-official.png') }}?v=20260909" alt="Thawani Pay - ثواني" width="170" height="58">
            <div class="la-payment-trust__copy">
                <strong data-i18n-ar="دفع آمن عبر ثواني" data-i18n-en="Secure payments with Thawani Pay">دفع آمن عبر ثواني</strong>
                <span data-i18n-ar="نقبل بطاقات الائتمان والخصم المباشر" data-i18n-en="Credit and debit cards accepted">نقبل بطاقات الائتمان والخصم المباشر</span>
            </div>
        </div>
        <div class="la-payment-trust__cards" aria-label="بطاقات الدفع">
            <span class="la-payment-badge la-payment-badge--visa">VISA</span>
            <span class="la-payment-badge la-payment-badge--mastercard">Mastercard</span>
            <span class="la-payment-badge la-payment-badge--type">Credit</span>
            <span class="la-payment-badge la-payment-badge--type">Debit</span>
        </div>
    </div>
</section>
@endif

<footer id="footer" class="sf-footer la-footer">
    <div class="sf-container la-footer__grid">
        <section class="la-footer__brand">
            <a class="sf-logo la-footer__logo" href="{{ url('/') }}"><img src="{{ asset('images/logo-header.png') }}" alt="{{ $brandName }}" width="184" height="82"></a>
            <p data-i18n-ar="لمسة أنوثة وجهتك لأجمل المنتجات النسائية المختارة."
               data-i18n-en="Lamset Anotha, your destination for carefully selected women's products.">
                لمسة أنوثة وجهتك لأجمل المنتجات النسائية المختارة.
            </p>
            <div class="la-socials">
                <a href="https://www.instagram.com/{{ $instagram }}" target="_blank" rel="noopener" aria-label="Instagram">IG</a>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp">WA</a>
            </div>
        </section>

        <section class="la-footer__section" data-footer-section>
            <button class="la-footer__toggle" type="button" data-footer-toggle><span data-i18n-ar="روابط مهمة" data-i18n-en="Important links">روابط مهمة</span><b>＋</b></button>
            <div class="la-footer__links">
                <a href="{{ url('/about') }}" data-i18n-ar="من نحن" data-i18n-en="About us">من نحن</a>
                <a href="{{ url('/contact') }}" data-i18n-ar="تواصل معنا" data-i18n-en="Contact us">تواصل معنا</a>
                <a href="{{ url('/shipping') }}" data-i18n-ar="الشحن والتوصيل" data-i18n-en="Shipping & delivery">الشحن والتوصيل</a>
                <a href="{{ url('/returns') }}" data-i18n-ar="سياسة الاسترجاع" data-i18n-en="Returns policy">سياسة الاسترجاع</a>
                <a href="{{ route('privacy') }}" data-i18n-ar="سياسة الخصوصية" data-i18n-en="Privacy policy">سياسة الخصوصية</a>
                <a href="{{ route('terms') }}" data-i18n-ar="الشروط والأحكام" data-i18n-en="Terms & conditions">الشروط والأحكام</a>
            </div>
        </section>

        <section class="la-footer__section" data-footer-section>
            <button class="la-footer__toggle" type="button" data-footer-toggle><span data-i18n-ar="حسابي" data-i18n-en="My account">حسابي</span><b>＋</b></button>
            <div class="la-footer__links">
                @auth
                    @if($isBackoffice)
                        <a href="{{ route('admin.dashboard') }}" data-i18n-ar="لوحة الإدارة" data-i18n-en="Admin dashboard">لوحة الإدارة</a>
                    @else
                        <a href="{{ route('account.index') }}" data-i18n-ar="لوحة الحساب" data-i18n-en="Account dashboard">لوحة الحساب</a>
                        <a href="{{ route('account.wishlist.index') }}" data-i18n-ar="المفضلة" data-i18n-en="Wishlist">المفضلة</a>
                        <a href="{{ route('account.returns.index') }}" data-i18n-ar="الإرجاع والاستبدال" data-i18n-en="Returns">الإرجاع والاستبدال</a>
                    @endif
                    <form class="la-inline-logout" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" data-i18n-ar="تسجيل الخروج" data-i18n-en="Sign out">تسجيل الخروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" data-i18n-ar="تسجيل الدخول" data-i18n-en="Login">تسجيل الدخول</a>
                @endauth
                <a href="{{ route('cart.index') }}" data-i18n-ar="سلة التسوق" data-i18n-en="Shopping cart">سلة التسوق</a>
            </div>
        </section>

        <section class="la-footer__section la-footer__contact" data-footer-section>
            <button class="la-footer__toggle" type="button" data-footer-toggle><span data-i18n-ar="تواصلي معنا" data-i18n-en="Contact us">تواصلي معنا</span><b>＋</b></button>
            <div class="la-footer__links">
                <p data-i18n-ar="للاستفسار عن الطلبات والشحن، تواصلي معنا مباشرة."
                   data-i18n-en="For orders and delivery questions, contact us directly.">للاستفسار عن الطلبات والشحن، تواصلي معنا مباشرة.</p>
                <a class="la-footer__wa" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">WhatsApp</a>
                <a href="https://www.instagram.com/{{ $instagram }}" target="_blank" rel="noopener">Instagram</a>
                <form class="la-newsletter" data-newsletter data-whatsapp="{{ $whatsapp }}">
                    <label data-i18n-ar="اشتركي في نشرتنا" data-i18n-en="Join our newsletter">اشتركي في نشرتنا</label>
                    <div><input type="email" required autocomplete="email" data-placeholder-ar="بريدك الإلكتروني" data-placeholder-en="Your email" placeholder="بريدك الإلكتروني"><button type="submit" aria-label="اشتراك">←</button></div>
                    <small data-i18n-ar="سيُفتح واتساب لإرسال طلب الاشتراك." data-i18n-en="WhatsApp will open to send your subscription request.">سيُفتح واتساب لإرسال طلب الاشتراك.</small>
                </form>
            </div>
        </section>
    </div>

    <div class="sf-container la-footer__bottom">
        <p data-i18n-ar="© 2026 لمسة أنوثة. جميع الحقوق محفوظة." data-i18n-en="© 2026 Lamset Anotha. All rights reserved.">© 2026 لمسة أنوثة. جميع الحقوق محفوظة.</p>
        <div class="la-payments" aria-label="وسائل الدفع"><span>Thawani Pay</span><span>VISA</span><span>mastercard</span><span>Credit</span><span>Debit</span></div>
    </div>
</footer>

<a class="sf-whatsapp" href="{{ $whatsappUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a8.5 8.5 0 0 0-7.4 12.7L3.5 20.5l4.9-1.1A8.5 8.5 0 1 0 12 3Zm0 2a6.5 6.5 0 1 1-3.1 12.2l-.3-.2-2.5.6.6-2.4-.2-.4A6.5 6.5 0 0 1 12 5Zm-2.4 3.1c-.3 0-.7.1-.9.5-.3.4-1 1-.9 2.4.1 1.4 1 2.8 1.2 3 .2.2 1.8 2.9 4.5 3.8 2.2.8 2.7.6 3.2.5.5-.1 1.6-.7 1.8-1.4.2-.7.2-1.3.1-1.4-.1-.1-.3-.2-.7-.4l-1.7-.8c-.3-.1-.5-.2-.7.2l-.8 1c-.2.2-.4.2-.7.1-1-.4-1.8-.8-2.5-1.7-.6-.7-1-1.5-1.1-1.8-.1-.3 0-.4.1-.6l.5-.6c.2-.2.2-.4.3-.6.1-.2 0-.4 0-.6l-.8-1.9c-.2-.5-.4-.5-.7-.5h-.2Z"/></svg>
    <span class="la-whatsapp-label">تواصل عبر واتساب</span>
</a>

<div class="sf-toast" data-toast role="status" aria-live="polite" hidden><span data-toast-icon>✓</span><strong data-toast-text>تم</strong></div>

<div class="sf-drawer-overlay" data-mobile-menu-overlay hidden></div>
<aside class="sf-drawer sf-drawer--menu" data-mobile-menu hidden>
    <div class="sf-drawer__head">
        <a class="la-drawer-logo" href="{{ url('/') }}"><img src="{{ asset('images/logo-header.png') }}" alt="{{ $brandName }}"></a>
        <button class="sf-icon-button" type="button" data-mobile-menu-close aria-label="إغلاق">×</button>
    </div>

    <form class="la-drawer-search" action="{{ route('products.index') }}" method="GET">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m20.7 19.3-4.2-4.2a7 7 0 1 0-1.4 1.4l4.2 4.2 1.4-1.4ZM5 11a6 6 0 1 1 12 0 6 6 0 0 1-12 0Z"/></svg>
        <input name="q" data-placeholder-ar="ابحثي عن منتج..." data-placeholder-en="Search products..." placeholder="ابحثي عن منتج...">
        <button type="submit" data-i18n-ar="بحث" data-i18n-en="Search">بحث</button>
    </form>

    <div class="la-drawer-tools">
        <button class="la-drawer-tool" type="button" data-theme-toggle><span data-theme-icon>☀</span><small data-i18n-ar="المظهر" data-i18n-en="Theme">المظهر</small></button>
        <button class="la-drawer-tool" type="button" data-language-toggle>English</button>
        <details class="la-drawer-currency" data-currency-picker>
            <summary class="la-drawer-tool">
                <img data-current-currency-flag src="{{ asset('images/flags/oman.svg') }}" alt="OMR">
                <small data-current-currency-code>OMR</small>
            </summary>
            <div class="la-drawer-currency__menu">
                <button type="button" data-currency-select="OMR" data-flag="{{ asset('images/flags/oman.svg') }}"><img src="{{ asset('images/flags/oman.svg') }}" alt="">OMR</button>
                <button type="button" data-currency-select="AED" data-flag="{{ asset('images/flags/uae.svg') }}"><img src="{{ asset('images/flags/uae.svg') }}" alt="">AED</button>
                <button type="button" data-currency-select="SAR" data-flag="{{ asset('images/flags/saudi.svg') }}"><img src="{{ asset('images/flags/saudi.svg') }}" alt="">SAR</button>
                <button type="button" data-currency-select="QAR" data-flag="{{ asset('images/flags/qatar.svg') }}"><img src="{{ asset('images/flags/qatar.svg') }}" alt="">QAR</button>
                <button type="button" data-currency-select="KWD" data-flag="{{ asset('images/flags/kuwait.svg') }}"><img src="{{ asset('images/flags/kuwait.svg') }}" alt="">KWD</button>
                <button type="button" data-currency-select="BHD" data-flag="{{ asset('images/flags/bahrain.svg') }}"><img src="{{ asset('images/flags/bahrain.svg') }}" alt="">BHD</button>
                <button type="button" data-currency-select="USD" data-flag="{{ asset('images/flags/usa.svg') }}"><img src="{{ asset('images/flags/usa.svg') }}" alt="">USD</button>
            </div>
        </details>
    </div>

    <nav class="sf-drawer__links">
        <a href="{{ url('/') }}" data-i18n-ar="الرئيسية" data-i18n-en="Home">الرئيسية</a>
        <a href="{{ route('products.index') }}" data-i18n-ar="الأقسام" data-i18n-en="Categories">الأقسام</a>
        <a href="{{ url('/#new-arrivals') }}" data-i18n-ar="وصل حديثًا" data-i18n-en="New arrivals">وصل حديثًا</a>
        <a href="{{ url('/contact') }}" data-i18n-ar="تواصل معنا" data-i18n-en="Contact us">تواصل معنا</a>
        <a href="{{ route('cart.index') }}" data-i18n-ar="السلة" data-i18n-en="Cart">السلة</a>
        @auth
            @if($isBackoffice)
                <a href="{{ route('admin.dashboard') }}" data-i18n-ar="لوحة الإدارة" data-i18n-en="Admin dashboard">لوحة الإدارة</a>
            @else
                <a href="{{ route('account.index') }}" data-i18n-ar="حسابي" data-i18n-en="Account">حسابي</a>
                <a href="{{ route('account.wishlist.index') }}" data-i18n-ar="المفضلة" data-i18n-en="Wishlist">المفضلة</a>
            @endif
            <form class="la-drawer-logout" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" data-i18n-ar="تسجيل الخروج" data-i18n-en="Sign out">تسجيل الخروج</button>
            </form>
        @else
            <a href="{{ route('login') }}" data-i18n-ar="تسجيل الدخول" data-i18n-en="Login">تسجيل الدخول</a>
        @endauth
    </nav>
</aside>

<div class="sf-drawer-overlay" data-mini-cart-overlay hidden></div>
<aside class="sf-drawer sf-drawer--cart" data-mini-cart hidden>
    <div class="sf-drawer__head">
        <div><strong data-i18n-ar="سلة التسوق" data-i18n-en="Shopping cart">سلة التسوق</strong><div class="sf-muted"><span data-cart-count>{{ $layoutCartCount }}</span> <span data-i18n-ar="منتج" data-i18n-en="items">منتج</span></div></div>
        <button class="sf-icon-button" type="button" data-mini-cart-close>×</button>
    </div>
    <div class="sf-mini-cart__body">
        @if($layoutCartCount > 0)
            @foreach($layoutCart as $miniItem)
                @php
                    $miniQty = (int)($miniItem['quantity'] ?? 1);
                    $miniPrice = (float)($miniItem['price'] ?? 0);
                    $miniImage = !empty($miniItem['image']) ? (str_starts_with($miniItem['image'], 'http') ? $miniItem['image'] : asset('storage/'.ltrim($miniItem['image'], '/'))) : null;
                @endphp
                <div class="la-mini-item">
                    <div class="la-mini-item__image">@if($miniImage)<img src="{{ $miniImage }}" alt="">@else 👜 @endif</div>
                    <div><strong>{{ $miniItem['name_ar'] ?? 'منتج' }}</strong><small>الكمية: {{ $miniQty }} @if(!empty($miniItem['size'])) · {{ $miniItem['size'] }}@endif</small></div>
                    <b class="la-mini-item__price">{{ number_format($miniPrice * $miniQty, 3) }}</b>
                </div>
            @endforeach
            <div class="la-mini-total"><span>المجموع</span><strong>{{ number_format($layoutCartSubtotal, 3) }} OMR</strong></div>
        @else<div class="sf-empty"><div class="sf-empty__icon">▢</div><strong data-i18n-ar="سلتك فارغة" data-i18n-en="Your cart is empty">سلتك فارغة</strong></div>@endif
    </div>
    <div class="sf-mini-cart__footer">
        <a class="sf-button sf-button--secondary" href="{{ route('cart.index') }}" data-i18n-ar="عرض السلة" data-i18n-en="View cart">عرض السلة</a>
        @if($layoutCartCount > 0)<a class="sf-button sf-button--primary" href="{{ route('checkout.index') }}" data-i18n-ar="إتمام الطلب" data-i18n-en="Checkout">إتمام الطلب</a>@endif
    </div>
</aside>

<nav class="sf-mobile-bottom" aria-label="Mobile navigation">
    <a class="{{ request()->is('/') ? 'is-active' : '' }}" href="{{ url('/') }}"><svg viewBox="0 0 24 24"><path d="m3 11 9-8 9 8v10h-6v-6H9v6H3V11Z"/></svg><small data-i18n-ar="الرئيسية" data-i18n-en="Home">الرئيسية</small></a>
    <a href="{{ route('products.index') }}"><svg viewBox="0 0 24 24"><path d="m20.7 19.3-4.2-4.2a7 7 0 1 0-1.4 1.4l4.2 4.2 1.4-1.4ZM5 11a6 6 0 1 1 12 0 6 6 0 0 1-12 0Z"/></svg><small data-i18n-ar="تصفح" data-i18n-en="Browse">تصفح</small></a>
    @auth
        @if($isBackoffice)
            <a href="{{ route('admin.dashboard') }}"><svg viewBox="0 0 24 24"><path d="M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z"/></svg><small data-i18n-ar="الإدارة" data-i18n-en="Admin">الإدارة</small></a>
        @else
            <a href="{{ route('account.wishlist.index') }}"><svg viewBox="0 0 24 24"><path d="M12 21S3 16 3 9.5A4.5 4.5 0 0 1 12 8a4.5 4.5 0 0 1 9 1.5C21 16 12 21 12 21Z"/></svg><small data-i18n-ar="المفضلة" data-i18n-en="Wishlist">المفضلة</small></a>
        @endif
    @else
        <a href="{{ route('login') }}"><svg viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0H5Z"/></svg><small data-i18n-ar="دخول" data-i18n-en="Login">دخول</small></a>
    @endauth
    <button type="button" data-mini-cart-open><svg viewBox="0 0 24 24"><path d="M7 8V6a5 5 0 0 1 10 0v2h2a1 1 0 0 1 1 1l-1 11a1 1 0 0 1-1 .9H6A1 1 0 0 1 5 20L4 9a1 1 0 0 1 1-1h2Zm2 0h6V6a3 3 0 0 0-6 0v2Z"/></svg><small data-i18n-ar="السلة" data-i18n-en="Cart">السلة</small><b class="sf-mobile-count" data-cart-count>{{ $layoutCartCount }}</b></button>
</nav>

<script>
window.StorefrontConfig = {
    language: @json(config('storefront.storefront.default_language', 'ar')),
    theme: 'dark',
    currency: @json(config('storefront.storefront.default_currency', 'OMR')),
    ratesUrl: @json(route('currency.rates')),
    cartCount: {{ (int) $layoutCartCount }}
};
</script>
<script src="{{ asset('js/storefront.js') }}?v=20260831-auth-currency-social"></script>
@stack('scripts')
<script src="{{ asset('js/lamset-experience.js') }}?v=20260905"></script>
</body>
</html>
