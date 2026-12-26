<!doctype html>
@php
    $storeSettingsFile = storage_path('app/store-settings.json');
    $storeSettingsData = is_file($storeSettingsFile)
        ? json_decode(file_get_contents($storeSettingsFile), true)
        : [];

$occasionToday = now('Asia/Muscat')->format('Y-m-d'); $occasionTheme = null; foreach (($storeSettingsData['occasions'] ?? config('storefront.storefront.occasions', [])) as $occasion) { if ($occasionToday >= $occasion['from'] && $occasionToday <= $occasion['to']) { $occasionTheme = $occasion['theme']; break; } } $activeStoreTheme = $occasionTheme ?? ($storeSettingsData['storefront']['default_theme'] ?? config('storefront.storefront.default_theme', 'dark'));
$allowedThemes = array_merge(['dark', 'light', 'oman', 'gold', 'ramadan', 'coming_soon'], (array) ($storeSettingsData['storefront']['available_themes'] ?? config('storefront.storefront.available_themes', [])));
if (!in_array($activeStoreTheme, $allowedThemes, true)) {
$activeStoreTheme = 'dark';
    }
@endphp

<html lang="{{ app()->getLocale() === 'en' ? 'en' : 'ar' }}"
      dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}"
      data-storefront data-theme="{{ $activeStoreTheme }}">
<head>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/icons/icon-192.png">
    <link rel="apple-touch-icon" href="/images/icons/apple-touch-icon.png">
    <meta name="theme-color" content="#ffffff">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('storefront.brand.name_ar', 'لمسة أنوثة'))</title>
    <meta name="description" content="@yield('meta_description', 'متجر لمسة أنوثة للحقائب والأحذية والإكسسوارات')">
    @yield('meta')
    {{-- seo-block (added 2026-12-19) --}}
    @php
        $seoPath = request()->getPathInfo();
        $seoCanonical = 'https://store.lamstanotha.com' . ($seoPath === '/' ? '' : $seoPath);
        if ($seoPath === '/products' && request()->filled('category') && ctype_digit((string) request('category'))) {
            $seoCanonical .= '?category=' . request('category');
        }
        $seoDesc = trim(strip_tags($__env->yieldContent('meta_description'))) ?: 'متجر لمسة أنوثة للحقائب والأحذية والإكسسوارات';
        $seoTitle = trim(strip_tags($__env->yieldContent('title'))) ?: 'لمسة أنوثة';
    @endphp
    <link rel="canonical" href="{{ $seoCanonical }}">
    {{-- seo-noindex --}}
    @if(request()->is('cart', 'checkout', 'login', 'register', 'forgot-password', 'reset-password/*', 'account', 'account/*', 'track-order', 'order-success', 'orders/*', 'auth/*', 'delete-account', 'admin', 'admin/*'))
    <meta name="robots" content="noindex, follow">
    @endif
    <meta property="og:site_name" content="لمسة أنوثة">
    <meta property="og:locale" content="ar_AR">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    @unless(View::hasSection('meta'))
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:image" content="https://store.lamstanotha.com/images/logo-header.png">
    @endunless
    <meta name="twitter:card" content="summary_large_image">
    @if($seoPath === '/')
    @php
        $seoOrg = ['@context' => 'https://schema.org', '@graph' => [['@type' => 'Organization', 'name' => 'لمسة أنوثة', 'url' => 'https://store.lamstanotha.com', 'logo' => 'https://store.lamstanotha.com/images/logo-header.png', 'sameAs' => ['https://www.instagram.com/mkm13390']], ['@type' => 'WebSite', 'name' => 'لمسة أنوثة', 'url' => 'https://store.lamstanotha.com', 'inLanguage' => 'ar']]];
    @endphp
    <script type="application/ld+json">{!! json_encode($seoOrg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endif
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}?v=20261220-skiplink">
    <link rel="stylesheet" href="{{ asset('css/store-theme-gold.css') }}?v=20261218b">
    <link rel="stylesheet" href="{{ asset('css/store-gold-maison.css') }}?v=20261218e">
    @if($activeStoreTheme === 'gold')
    <link rel="preload" href="/fonts/plex-400-ar.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/el-messiri-ar.woff2" as="font" type="font/woff2" crossorigin>
    <link id="gx-fonts" rel="stylesheet" href="{{ asset('css/fonts-local.css') }}?v=20261220">
    @endif
    <style>
    .la-mini-item{display:grid;grid-template-columns:54px 1fr auto;gap:10px;align-items:center;padding:10px 0;border-bottom:1px solid var(--sf-border)}.la-mini-item__image{width:54px;height:60px;border-radius:9px;overflow:hidden;background:var(--sf-surface-2);display:grid;place-items:center}.la-mini-item__image img{width:100%;height:100%;object-fit:cover}.la-mini-item strong{font-size:12px}.la-mini-item small{display:block;color:var(--sf-muted);margin-top:3px}.la-mini-item__price{font-size:12px;white-space:nowrap}.la-mini-total{display:flex;justify-content:space-between;padding:14px 0 4px;font-size:14px}
    .la-payment-trust{margin-top:0;margin-bottom:0}.la-payment-trust__card{display:flex;align-items:center;justify-content:center;display:flex;align-items:center;justify-content:space-between;gap:2px;padding:4px 8px;border:1px solid var(--sf-border);border-radius:18px;background:var(--sf-surface);box-shadow:var(--sf-shadow)}.la-payment-trust__brand{display:flex;align-items:center;gap:16px}.la-payment-trust__brand img{width:260px;height:60px;object-fit:contain;background:#fff;border-radius:12px;padding:9px}.la-payment-trust__copy strong{display:block;font-size:17px;margin-bottom:5px}.la-payment-trust__copy span{color:var(--sf-muted);font-size:13px}.la-payment-trust__cards{display:flex;gap:8px;flex-wrap:wrap}.la-payment-badge{display:inline-flex!important;flex:0 0 auto!important;align-items:center;justify-content:center;min-width:45px!important;height:28px!important;padding:0 12px;border:1px solid var(--sf-border);border-radius:9px;background:var(--sf-bg);font-weight:800;font-size:12px}.la-payment-badge--visa{color:#1434cb;font-size:16px;font-style:italic}.la-payment-badge--mastercard{color:#e65400}.la-payment-badge--type{color:var(--sf-muted);font-weight:700}.la-whatsapp-label{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
    /* LAMSET_FLOATING_CONTROLS_FIX_2026_09_09: keep WhatsApp separate from the theme control. */
    .sf-whatsapp{position:fixed!important;right:max(18px,env(safe-area-inset-right))!important;left:auto!important;bottom:calc(108px + env(safe-area-inset-bottom))!important;z-index:10020!important}
    @media(min-width:721px){.sf-whatsapp{right:24px!important;left:auto!important;bottom:24px!important}}
    @media(max-width:720px){.la-payment-trust__card{display:flex;align-items:center;justify-content:center;flex-direction:column;text-align:center;padding:18px 14px}.la-payment-trust__brand{flex-direction:column;gap:8px}.la-payment-trust__cards{justify-content:center}.la-payment-trust__copy strong{font-size:15px}}
    /* Store chrome refresh matching the black/red home design — dark theme only. */
html[data-theme="dark"] body{background:#000}
html[data-theme="dark"] .sf-announcement{background:linear-gradient(90deg,#8b0905,#df2e23,#8b0905);color:#fff}
html[data-theme="dark"] .sf-header{background:rgba(5,5,5,.94)!important;border-bottom-color:#261312!important;backdrop-filter:blur(14px)}
html[data-theme="dark"] .la-main-nav a{position:relative}
html[data-theme="dark"] .la-main-nav a:after{content:'';position:absolute;inset-inline:0;bottom:-9px;height:2px;background:#d82b21;transform:scaleX(0);transition:.2s}
html[data-theme="dark"] .la-main-nav a:hover:after,html[data-theme="dark"] .la-main-nav a.is-active:after{transform:scaleX(1)}
html[data-theme="dark"] .la-login{background:linear-gradient(135deg,#9e100b,#db3025)!important;color:#fff!important;border-color:#e04237!important;box-shadow:0 8px 22px rgba(197,31,23,.22)}
html[data-theme="dark"] .la-tool,html[data-theme="dark"] .la-currency__summary,html[data-theme="dark"] .la-cart{border-color:#34201e!important;background:#101010!important}
html[data-theme="dark"] .la-header-search{background:#101010!important;border-color:#30211f!important}
html[data-theme="dark"] .la-header-search:focus-within{border-color:#a62a23!important;box-shadow:0 0 0 3px rgba(166,42,35,.13)}
html[data-theme="dark"] .sf-footer{background:linear-gradient(180deg,#090909,#030303)!important;border-top-color:#321b19!important}
html[data-theme="dark"] .la-footer__logo img{filter:drop-shadow(0 10px 22px rgba(201,37,28,.16))}
html[data-theme="dark"] .la-socials a{border-color:#44201d!important}
html[data-theme="dark"] .la-socials a:hover{background:#b31e17!important;color:#fff!important}
html[data-theme="dark"] .sf-whatsapp{box-shadow:0 12px 30px rgba(0,0,0,.45)}
    .la-mastercard-symbol{display:block;width:62px;height:40px;flex:none}.la-payments>span:has(.la-mastercard-symbol){display:inline-flex;align-items:center;justify-content:center}

/* Display the supplied Maal logo; frame the central mark without altering the source. */
.la-payment-trust__cards .la-maal-logo,.la-payments .la-maal-logo{position:relative;display:inline-block;flex:0 0 96px;width:96px;height:44px;overflow:hidden;padding:0;border:1px solid var(--sf-border,#ddd);border-radius:9px;background:#fff;vertical-align:middle;box-sizing:content-box}
.la-maal-logo img{position:absolute;display:block;width:227px!important;max-width:none!important;height:auto!important;left:-76px;top:-40px;margin:0;padding:0;border:0;border-radius:0}

/* OMAN NATIONAL DAY 56: enforce white, Omani red and Omani green site-wide */
html[data-storefront][data-theme="oman"]{--sf-bg:#ffffff;--sf-surface:#ffffff;--sf-surface-2:#ffffff;--sf-text:#00843d;--sf-muted:#00843d;--sf-border:#00843d;--sf-primary:#c8102e;--sf-primary-text:#ffffff;--sf-success:#00843d;--sf-danger:#c8102e;--sf-shadow:none;color-scheme:light}
html[data-storefront][data-theme="oman"] body,html[data-storefront][data-theme="oman"] .sf-main{background:#fff!important;color:#00843d!important}
html[data-storefront][data-theme="oman"] .sf-header,html[data-storefront][data-theme="oman"] .sf-footer,html[data-storefront][data-theme="oman"] .sf-nav,html[data-storefront][data-theme="oman"] .sf-announcement{background:#fff!important;color:#00843d!important;border-color:#00843d!important}
html[data-storefront][data-theme="oman"] .sf-announcement{border-top:4px solid #c8102e!important;border-bottom:4px solid #00843d!important}
html[data-storefront][data-theme="oman"] .sf-header a,html[data-storefront][data-theme="oman"] .sf-nav a,html[data-storefront][data-theme="oman"] .sf-footer a,html[data-storefront][data-theme="oman"] .sf-header button{color:#00843d!important}
html[data-storefront][data-theme="oman"] .sf-button--primary,html[data-storefront][data-theme="oman"] .la-login,html[data-storefront][data-theme="oman"] .sf-search button{background:#c8102e!important;color:#fff!important;border:2px solid #c8102e!important;box-shadow:none!important}
html[data-storefront][data-theme="oman"] .sf-button--secondary,html[data-storefront][data-theme="oman"] .la-tool,html[data-storefront][data-theme="oman"] .la-cart,html[data-storefront][data-theme="oman"] .la-currency__summary{background:#00843d!important;color:#fff!important;border:2px solid #00843d!important}
html[data-storefront][data-theme="oman"] .sf-search,html[data-storefront][data-theme="oman"] .la-header-search,html[data-storefront][data-theme="oman"] .la-tool,html[data-storefront][data-theme="oman"] .la-cart,html[data-storefront][data-theme="oman"] .la-currency__summary,html[data-storefront][data-theme="oman"] .category-card,html[data-storefront][data-theme="oman"] .product-card,html[data-storefront][data-theme="oman"] .value-card,html[data-storefront][data-theme="oman"] .coupon-card,html[data-storefront][data-theme="oman"] .gift-box{background:#fff!important;color:#00843d!important;border:1px solid #00843d!important;box-shadow:none!important}
html[data-storefront][data-theme="oman"] .hero-box{background:#fff!important;border:2px solid #00843d!important;box-shadow:none!important}
html[data-storefront][data-theme="oman"] .hero-copy h1,html[data-storefront][data-theme="oman"] .section-head h2,html[data-storefront][data-theme="oman"] .product-body h3,html[data-storefront][data-theme="oman"] .price{color:#c8102e!important}
html[data-storefront][data-theme="oman"] .hero-copy p,html[data-storefront][data-theme="oman"] .hero-kicker,html[data-storefront][data-theme="oman"] .section-head p,html[data-storefront][data-theme="oman"] .stock,html[data-storefront][data-theme="oman"] .product-body .en{color:#00843d!important}
html[data-storefront][data-theme="oman"] .gift-box h2,html[data-storefront][data-theme="oman"] .gift-box p{color:#00843d!important}
html[data-storefront][data-theme="oman"] .gift-box .sf-button{background:#c8102e!important;color:#fff!important}
html[data-storefront][data-theme="oman"] input,html[data-storefront][data-theme="oman"] select,html[data-storefront][data-theme="oman"] textarea{background:#fff!important;color:#00843d!important;border-color:#00843d!important}
html[data-storefront][data-theme="oman"] .sf-whatsapp{background:#00843d!important;color:#fff!important;box-shadow:none!important}
html[data-storefront][data-theme="oman"] .sf-footer *,html[data-storefront][data-theme="oman"] .sf-announcement *{color:#00843d!important}
html[data-storefront][data-theme="oman"] .sf-footer a:hover,html[data-storefront][data-theme="oman"] .sf-nav a:hover{color:#c8102e!important}

/* ثيم "قريباً" — Coming Soon Theme: خلفية داكنة، كاونتر تنازلي، ومنع الدخول للصفحات العادية */
html[data-storefront][data-theme="coming_soon"]{--sf-bg:#0a0a0a;--sf-surface:#121212;--sf-surface-2:#1a1a1a;--sf-text:#e2e2e2;--sf-muted:#888;--sf-border:#333;--sf-primary:#ff4d4d;--sf-primary-text:#ffffff;--sf-success:#22c55e;--sf-danger:#ef4444;--sf-shadow:0 8px 24px rgba(0,0,0,.35);color-scheme:dark}
html[data-storefront][data-theme="coming_soon"] body,html[data-storefront][data-theme="coming_soon"] .sf-main{background:#0a0a0a!important;color:#e2e2e2!important}
html[data-storefront][data-theme="coming_soon"] .sf-header{background:rgba(10,10,10,.96)!important;border-bottom-color:#222!important;backdrop-filter:blur(14px)}
html[data-storefront][data-theme="coming_soon"] .sf-header a,html[data-storefront][data-theme="coming_soon"] .sf-nav a,html[data-storefront][data-theme="coming_soon"] .sf-footer a,html[data-storefront][data-theme="coming_soon"] .sf-header button{color:#e2e2e2!important}
html[data-storefront][data-theme="coming_soon"] .sf-header button{color:#e2e2e2!important;border-color:#333!important}
html[data-storefront][data-theme="coming_soon"] .sf-footer{background:#080808!important;border-top-color:#222!important}
html[data-storefront][data-theme="coming_soon"] .sf-footer *{color:#e2e2e2!important}
html[data-storefront][data-theme="coming_soon"] .sf-footer a:hover{color:#ff4d4d!important}
html[data-storefront][data-theme="coming_soon"] .la-main-nav a{color:#e2e2e2!important}
html[data-storefront][data-theme="coming_soon"] .la-main-nav a:after{background:#ff4d4d!important}
html[data-storefront][data-theme="coming_soon"] .la-login{background:#ff4d4d!important;color:#fff!important;border-color:#ff4d4d!important}
html[data-storefront][data-theme="coming_soon"] .la-tool,html[data-storefront][data-theme="coming_soon"] .la-cart,html[data-storefront][data-theme="coming_soon"] .la-currency__summary{background:#1a1a1a!important;border-color:#333!important;color:#e2e2e2!important}
html[data-storefront][data-theme="coming_soon"] .la-header-search{background:#121212!important;border-color:#333!important}
html[data-storefront][data-theme="coming_soon"] .la-theme{color:#e2e2e2!important}
html[data-storefront][data-theme="coming_soon"] .sf-button{background:#ff4d4d!important;color:#fff!important;border-color:#ff4d4d!important}
html[data-storefront][data-theme="coming_soon"] .sf-announcement{background:#ff4d4d!important;color:#fff!important}
html[data-storefront][data-theme="coming_soon"] .sf-announcement *{color:#fff!important}
html[data-storefront][data-theme="coming_soon"] .sf-whatsapp{background:#ff4d4d!important;color:#fff!important;box-shadow:none!important}
html[data-storefront][data-theme="coming_soon"] .la-currency img,html[data-storefront][data-theme="coming_soon"] .la-currency__menu img{filter:invert(1)!important}

/* إخفاء أزرار الشراء والسلة في وضع "قريباً" */
html[data-theme="coming_soon"] .la-cart{display:none!important}
html[data-theme="coming_soon"] .la-header-search{display:none!important}

/* رسالة قدوم المتجر */
html[data-theme="coming_soon"] .coming-soon-overlay{min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:40px 16px}
html[data-theme="coming_soon"] .coming-soon-title{font-size:clamp(2rem,5vw,3.5rem);font-weight:900;margin-bottom:16px;line-height:1.1;color:#e2e2e2}
html[data-theme="coming_soon"] .coming-soon-subtitle{font-size:1.25rem;margin-bottom:32px;color:#aaa;max-width:600px;line-height:1.5}
html[data-theme="coming_soon"] .coming-soon-countdown{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-bottom:32px}
html[data-theme="coming_soon"] .countdown-item{background:#121212;border:1px solid #333;border-radius:12px;padding:16px 12px;min-width:70px;text-align:center}
html[data-theme="coming_soon"] .countdown-value{font-size:clamp(1.5rem,4vw,2.5rem);font-weight:900;color:#ff4d4d;display:block}
html[data-theme="coming_soon"] .countdown-label{font-size:0.75rem;color:#888;text-transform:uppercase;letter-spacing:.06em}
html[data-theme="coming_soon"] .coming-soon-links a{color:#ff4d4d;text-decoration:none;margin:0 12px;font-weight:600}
html[data-theme="coming_soon"] .coming-soon-links a:hover{text-decoration:underline}

/* إخفاء المحتوى العادي للمتجر عند تفعيل ثيم "قريباً" */
html[data-theme="coming_soon"] .sf-main > :not(.coming-soon-overlay){display:none!important}
html[data-theme="coming_soon"] .sf-announcement{position:fixed!important;top:0;left:0;right:0;width:100%;z-index:99999}
</style>
</style>
<style>
.la-payments{background:var(--sf-surface) !important;
display:flex !important;
flex-direction:row !important;
justify-content:center !important;
align-items:center !important;
gap:6px !important;
flex-wrap:wrap !important;
}

.la-payment-badge,
.la-footer-payment{
background:transparent !important;
border:0 !important;
box-shadow:none !important;
padding:0 !important;
min-width:auto !important;
width:auto !important;
height:auto !important;
}

.la-payment-badge img,
.la-footer-payment img{
width:32px !important;
height:14px !important;
object-fit:contain !important;
}
</style>

    @stack('styles')

<style>
/* Header tools visibility fix */
.la-header-tools{
    display:flex!important;
    align-items:center!important;
    gap:8px!important;
    visibility:visible!important;
    opacity:1!important;
    position:relative!important;
    z-index:99999!important;
}
.la-tool,
.la-currency,
.la-currency__summary{
    display:flex!important;
    align-items:center!important;
    visibility:visible!important;
    opacity:1!important;
}
.la-currency img,
.la-currency__menu img{
    display:inline-block!important;
    width:26px!important;
    height:18px!important;
}
@media(max-width:768px){
    .la-header{
        display:flex!important;
        flex-wrap:nowrap!important;
    }
    .la-header-tools{
        display:flex!important;
    }
}
</style>

@include('partials.national-day-theme')
</head>
<body>
<a class="sf-skip" href="#main-content" data-i18n-ar="تخطَّ إلى المحتوى" data-i18n-en="Skip to content">تخطَّ إلى المحتوى</a>
@php
    $layoutCart = session('cart', []);
    $layoutCartCount = collect($layoutCart)->sum(fn ($item) => (int) ($item['quantity'] ?? 0));
    $layoutCartSubtotal = collect($layoutCart)->sum(fn ($item) => (float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 0));
    $brandName = config('storefront.brand.name_ar', 'لمسة أنوثة');
    $whatsapp = preg_replace('/\D+/', '', (string) config('storefront.brand.whatsapp', '96895426555'));
    $whatsappUrl = 'https://api.whatsapp.com/send?phone=' . rawurlencode($whatsapp)
        . '&text=' . rawurlencode('مرحباً، أريد الاستفسار من متجر لمسة أنوثة.');
    $instagram = config('storefront.brand.instagram', 'mkm13390');
    $instagramUrl = str_starts_with((string)$instagram, 'https://') ? $instagram : 'https://www.instagram.com/'.ltrim((string)$instagram, '@');
    $snapchat = config('storefront.brand.snapchat', 'lamstanotah');
    $snapchatUrl = str_starts_with((string)$snapchat, 'https://') ? $snapchat : 'https://www.snapchat.com/add/'.ltrim((string)$snapchat, '@');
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
            <a href="{{ route('products.index', ['new' => 1]) }}" data-i18n-ar="وصل حديثًا" data-i18n-en="New arrivals">وصل حديثًا</a>
            <a class="{{ request()->is('guide/bag') ? 'is-active' : '' }}" href="{{ url('/guide/bag') }}" data-i18n-ar="دليل الحقيبة" data-i18n-en="Bag guide">دليل الحقيبة</a>
            <a href="{{ url('/contact') }}" data-i18n-ar="تواصل معنا" data-i18n-en="Contact us">تواصل معنا</a>
        </nav>

        <form class="la-header-search" action="{{ route('products.index') }}" method="GET" role="search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m20.7 19.3-4.2-4.2a7 7 0 1 0-1.4 1.4l4.2 4.2 1.4-1.4ZM5 11a6 6 0 1 1 12 0 6 6 0 0 1-12 0Z"/></svg>
            <input name="q" value="{{ request('q') }}" autocomplete="off"
                   data-placeholder-ar="ابحثي عن منتج..." data-placeholder-en="Search products..." placeholder="ابحثي عن منتج...">
        </form>

        <div class="la-header-tools">
            <button class="la-tool la-theme" type="button" data-theme-toggle aria-label="تغيير المظهر">
    <span data-theme-icon>☀</span>
    <span class="theme-color-icons" aria-label="ألوان الثيمات">
        <span class="theme-color-item" style="background:#e91e63" data-color="#e91e63"></span>
        <span class="theme-color-item" style="background:#9c27b0" data-color="#9c27b0"></span>
        <span class="theme-color-item" style="background:#2196f3" data-color="#2196f3"></span>
        <span class="theme-color-item" style="background:#009688" data-color="#009688"></span>
        <span class="theme-color-item" style="background:#4caf50" data-color="#4caf50"></span>
        <span class="theme-color-item" style="background:#ff9800" data-color="#ff9800"></span>
    </span>
</button>
            <button class="la-tool la-language" type="button" data-language-toggle>English</button>

            <details class="la-currency" data-currency-picker>
                <summary class="la-tool la-currency__summary">
                    <span data-current-currency-code>ر.ع</span>
                    <img data-current-currency-flag src="{{ asset('images/flags/oman.svg') }}" alt="ر.ع" width="26" height="18">
                    <span class="la-caret">⌄</span>
                </summary>
                <div class="la-currency__menu" role="menu">
                    <button type="button" data-currency-select="OMR" data-flag="{{ asset('images/flags/oman.svg') }}"><img src="{{ asset('images/flags/oman.svg') }}" alt="" loading="lazy" decoding="async"> ر.ع</button>
                    <button type="button" data-currency-select="AED" data-flag="{{ asset('images/flags/uae.svg') }}"><img src="{{ asset('images/flags/uae.svg') }}" alt="" loading="lazy" decoding="async"> AED</button>
                    <button type="button" data-currency-select="SAR" data-flag="{{ asset('images/flags/saudi.svg') }}"><img src="{{ asset('images/flags/saudi.svg') }}" alt="" loading="lazy" decoding="async"> SAR</button>
                    <button type="button" data-currency-select="QAR" data-flag="{{ asset('images/flags/qatar.svg') }}"><img src="{{ asset('images/flags/qatar.svg') }}" alt="" loading="lazy" decoding="async"> QAR</button>
                    <button type="button" data-currency-select="KWD" data-flag="{{ asset('images/flags/kuwait.svg') }}"><img src="{{ asset('images/flags/kuwait.svg') }}" alt="" loading="lazy" decoding="async"> KWD</button>
                    <button type="button" data-currency-select="BHD" data-flag="{{ asset('images/flags/bahrain.svg') }}"><img src="{{ asset('images/flags/bahrain.svg') }}" alt="" loading="lazy" decoding="async"> BHD</button>
                    <button type="button" data-currency-select="USD" data-flag="{{ asset('images/flags/usa.svg') }}"><img src="{{ asset('images/flags/usa.svg') }}" alt="" loading="lazy" decoding="async"> USD</button>
                    <small data-i18n-ar="التحويل للعرض فقط، والدفع الأساسي بالريال العُماني." data-i18n-en="Display conversion only; checkout remains in ر.ع.">التحويل للعرض فقط، والدفع الأساسي بالريال العُماني.</small>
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

<main class="sf-main" id="main-content" tabindex="-1">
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
            @include('partials.payment-mark', ['mark' => 'thawani', 'label' => 'ثواني — Thawani'])
            <div class="la-payment-trust__copy">
                <strong data-i18n-ar="دفع آمن عبر ثواني" data-i18n-en="Secure payments with Thawani">دفع آمن عبر ثواني</strong>
                <span data-i18n-ar="نقبل بطاقات الائتمان والخصم المباشر" data-i18n-en="Credit and debit cards accepted">نقبل بطاقات الائتمان والخصم المباشر</span>
            </div>
        </div>
        <div class="la-payment-trust__cards" aria-label="بطاقات الدفع">
            @foreach(['visa' => 'Visa', 'mastercard' => 'Mastercard', 'apple' => 'Apple Pay', 'omannet' => 'عُمان نت — OmanNet', 'maal' => 'مال — Maal'] as $mark => $label)
                <span class="la-payment-badge">@include('partials.payment-mark', ['mark' => $mark, 'label' => $label])</span>
            @endforeach
            <span class="la-payment-badge la-payment-badge--type" lang="en">Debit</span>
        </div>
    </div>
</section>
@endif

<footer id="footer" class="sf-footer la-footer">
    <div class="sf-container la-footer__grid">
        <section class="la-footer__brand">
            <a class="sf-logo la-footer__logo" href="{{ url('/') }}"><img src="{{ asset('images/logo-header.png') }}" alt="{{ $brandName }}" width="184" height="82" loading="lazy" decoding="async"></a>
            <p data-i18n-ar="لمسة أنوثة وجهتك لأجمل المنتجات النسائية المختارة."
               data-i18n-en="Lamset Anotha, your destination for carefully selected women's products.">
                لمسة أنوثة وجهتك لأجمل المنتجات النسائية المختارة.
            </p>
            <div class="la-socials">
                @include('partials.social-links')
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp"
                   style="display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:999px;background:#25D366;flex-shrink:0;">
                    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                        <path fill="#ffffff" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.2c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.2-.6.8-.8 1-.1.2-.3.2-.5.1-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.4.1-.5.1-.1.2-.3.4-.4.1-.2.2-.3.2-.4.1-.2 0-.4 0-.5-.1-.1-.6-1.4-.8-1.9-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.2-.9.9-.9 2.1s.9 2.4 1.1 2.6c.1.2 1.9 2.9 4.6 4 .6.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/>
                    </svg>
                </a>
                @if(trim((string)$snapchat) !== '')
                <a href="{{ $snapchatUrl }}" target="_blank" rel="noopener" aria-label="Snapchat"
                   style="display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:999px;background:#FFFC00;flex-shrink:0;">
                    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                        <path fill="#000000" d="M12 2.5c2.6 0 4.2 2 4.3 4.2l.05 1.9c.01.3.03.5.5.6.5.1 1.2-.3 1.6-.3.4 0 .9.2.9.7 0 .5-.6.8-1.2 1.1-.3.1-.7.3-.7.6 0 .2.1.5.3.9.6 1.4 2 2.3 3.4 2.6.3.07.6.3.5.65-.15.6-1.2.85-2 1.02-.2.04-.3.2-.35.4-.05.25-.1.6-.2.85-.1.25-.35.3-.6.27-.4-.05-.9-.17-1.45-.17-.9 0-1.5.45-2.2 1-.85.65-1.8 1.4-3.35 1.4s-2.5-.75-3.35-1.4c-.7-.55-1.3-1-2.2-1-.55 0-1.05.12-1.45.17-.25.03-.5-.02-.6-.27-.1-.25-.15-.6-.2-.85-.05-.2-.15-.36-.35-.4-.8-.17-1.85-.42-2-1.02-.1-.35.2-.58.5-.65 1.4-.3 2.8-1.2 3.4-2.6.2-.4.3-.7.3-.9 0-.3-.4-.5-.7-.6-.6-.3-1.2-.6-1.2-1.1 0-.5.5-.7.9-.7.4 0 1.1.4 1.6.3.47-.1.49-.3.5-.6l.05-1.9C7.8 4.5 9.4 2.5 12 2.5Z"/>
                    </svg>
                </a>
                @endif
            </div>
        </section>

        <section class="la-footer__section" data-footer-section>
            <button class="la-footer__toggle" type="button" data-footer-toggle><span data-i18n-ar="روابط مهمة" data-i18n-en="Important links">روابط مهمة</span><b>＋</b></button>
            <div class="la-footer__links">
                <a href="{{ url('/about') }}" data-i18n-ar="من نحن" data-i18n-en="About us">من نحن</a>
                <a href="{{ url('/contact') }}" data-i18n-ar="تواصل معنا" data-i18n-en="Contact us">تواصل معنا</a>
                <a href="{{ url('/guide/bag') }}" data-i18n-ar="دليل اختيار الحقيبة" data-i18n-en="Bag buying guide">دليل اختيار الحقيبة</a>
                <a href="{{ url('/guide/shoes') }}" data-i18n-ar="دليل اختيار الحذاء" data-i18n-en="Shoe buying guide">دليل اختيار الحذاء</a>
                <a href="{{ route('orders.public.track') }}" data-i18n-ar="تتبع الطلب" data-i18n-en="Track order">تتبع الطلب</a>
                <a href="{{ url('/shipping') }}" data-i18n-ar="الشحن والتوصيل" data-i18n-en="Shipping & delivery">الشحن والتوصيل</a>
                <a href="{{ url('/returns') }}" data-i18n-ar="سياسة الاسترجاع" data-i18n-en="Returns policy">سياسة الاسترجاع</a>
                <a href="{{ route('privacy') }}" data-i18n-ar="سياسة الخصوصية" data-i18n-en="Privacy policy">سياسة الخصوصية</a>
                <a href="{{ route('terms') }}" data-i18n-ar="الشروط والأحكام" data-i18n-en="Terms & conditions">الشروط والأحكام</a>
                <a href="{{ route('cookies') }}" data-i18n-ar="سياسة الكوكيز" data-i18n-en="Cookie policy">سياسة الكوكيز</a>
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
                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener">Instagram</a>
                <form class="la-newsletter" data-newsletter data-whatsapp="{{ $whatsapp }}">
                    <label data-i18n-ar="اشتركي في نشرتنا" data-i18n-en="Join our newsletter">اشتركي في نشرتنا</label>
                    <div><input type="email" required autocomplete="email" data-placeholder-ar="بريدك الإلكتروني" data-placeholder-en="Your email" placeholder="بريدك الإلكتروني"><button type="submit" aria-label="اشتراك">←</button></div>
                    <small data-i18n-ar="سيُفتح واتساب لإرسال طلب الاشتراك." data-i18n-en="WhatsApp will open to send your subscription request.">سيُفتح واتساب لإرسال طلب الاشتراك.</small>
                </form>
            </div>
        </section>
    </div>

    <div class="sf-container la-footer__bottom">
        <div class="la-footer__copy" style="flex:0 0 auto">
        <p data-i18n-ar="© 2026 لمسة أنوثة. جميع الحقوق محفوظة." data-i18n-en="© 2026 Lamset Anotha. All rights reserved.">© 2026 لمسة أنوثة. جميع الحقوق محفوظة.</p>
        @php $lgCr = config('storefront.legal.commercial_registration'); $lgLic = config('storefront.legal.license_number'); @endphp
        @if($lgCr || $lgLic)
        <p class="la-footer__legal" style="margin:6px 0 0;font-size:12px">
            @if($lgCr)<span style="display:block" data-i18n-ar="السجل التجاري: {{ $lgCr }}" data-i18n-en="Commercial registration: {{ $lgCr }}">السجل التجاري: {{ $lgCr }}</span>@endif
            @if($lgLic)<span style="display:block" data-i18n-ar="رقم الترخيص: {{ $lgLic }}" data-i18n-en="License number: {{ $lgLic }}">رقم الترخيص: {{ $lgLic }}</span>@endif
        </p>
        @endif
        </div>
        <div class="la-payments" aria-label="وسائل الدفع">
    @foreach(['visa' => 'Visa', 'mastercard' => 'Mastercard', 'apple' => 'Apple Pay', 'omannet' => 'OmanNet', 'maal' => 'Maal'] as $mark => $label)
        <span class="la-footer-payment">@include('partials.payment-mark', ['mark' => $mark, 'label' => $label])</span>
    @endforeach
    <span>Debit</span>
</div>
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
        <a class="la-drawer-logo" href="{{ url('/') }}"><img src="{{ asset('images/logo-header.png') }}" alt="{{ $brandName }}" loading="lazy" decoding="async"></a>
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
                <img data-current-currency-flag src="{{ asset('images/flags/oman.svg') }}" alt="ر.ع">
                <small data-current-currency-code>ر.ع</small>
            </summary>
            <div class="la-drawer-currency__menu">
                <button type="button" data-currency-select="OMR" data-flag="{{ asset('images/flags/oman.svg') }}"><img src="{{ asset('images/flags/oman.svg') }}" alt="" loading="lazy" decoding="async">ر.ع</button>
                <button type="button" data-currency-select="AED" data-flag="{{ asset('images/flags/uae.svg') }}"><img src="{{ asset('images/flags/uae.svg') }}" alt="" loading="lazy" decoding="async">AED</button>
                <button type="button" data-currency-select="SAR" data-flag="{{ asset('images/flags/saudi.svg') }}"><img src="{{ asset('images/flags/saudi.svg') }}" alt="" loading="lazy" decoding="async">SAR</button>
                <button type="button" data-currency-select="QAR" data-flag="{{ asset('images/flags/qatar.svg') }}"><img src="{{ asset('images/flags/qatar.svg') }}" alt="" loading="lazy" decoding="async">QAR</button>
                <button type="button" data-currency-select="KWD" data-flag="{{ asset('images/flags/kuwait.svg') }}"><img src="{{ asset('images/flags/kuwait.svg') }}" alt="" loading="lazy" decoding="async">KWD</button>
                <button type="button" data-currency-select="BHD" data-flag="{{ asset('images/flags/bahrain.svg') }}"><img src="{{ asset('images/flags/bahrain.svg') }}" alt="" loading="lazy" decoding="async">BHD</button>
                <button type="button" data-currency-select="USD" data-flag="{{ asset('images/flags/usa.svg') }}"><img src="{{ asset('images/flags/usa.svg') }}" alt="" loading="lazy" decoding="async">USD</button>
            </div>
        </details>
    </div>

    <nav class="sf-drawer__links">
        <a href="{{ url('/') }}" data-i18n-ar="الرئيسية" data-i18n-en="Home">الرئيسية</a>
        <a href="{{ route('products.index') }}" data-i18n-ar="الأقسام" data-i18n-en="Categories">الأقسام</a>
        <a href="{{ route('products.index', ['new' => 1]) }}" data-i18n-ar="وصل حديثًا" data-i18n-en="New arrivals">وصل حديثًا</a>
        <a href="{{ url('/guide/bag') }}" data-i18n-ar="دليل الحقيبة" data-i18n-en="Bag guide">دليل الحقيبة</a>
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
                    <div class="la-mini-item__image">@if($miniImage)<img src="{{ $miniImage }}" alt="" loading="lazy" decoding="async">@else 👜 @endif</div>
                    <div><strong>{{ $miniItem['name_ar'] ?? 'منتج' }}</strong><small>الكمية: {{ $miniQty }} @if(!empty($miniItem['size'])) · {{ $miniItem['size'] }}@endif</small></div>
                    <b class="la-mini-item__price" data-omr-price="{{ $miniPrice * $miniQty }}">{{ number_format($miniPrice * $miniQty, 3) }} <x-omr-symbol /></b>
                </div>
            @endforeach
            <div class="la-mini-total"><span>المجموع</span><strong data-omr-price="{{ $layoutCartSubtotal }}">{{ number_format($layoutCartSubtotal, 3) }} <x-omr-symbol /></strong></div>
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
    theme: @json($activeStoreTheme),
    currencyRevision: @json(hash('sha256', (string) config('storefront.storefront.default_currency', 'OMR'))),
    currency: @json(config('storefront.storefront.default_currency', 'OMR')),
    ratesUrl: @json(route('currency.rates')),
    cartCount: {{ (int) $layoutCartCount }}
};
</script>
@include('partials.omr-assets')
<script src="{{ asset('js/storefront.js') }}?v=20261218-gold"></script>
@include('partials.cookie-banner')
@stack('scripts')
<script src="{{ asset('js/lamset-experience.js') }}?v=20261226-mobile"></script>
<script src="{{ asset('js/lamset-i18n-en.js') }}?v=20261220-names" defer></script>
<script>
@if(file_exists(public_path('service-worker.js')))
if ("serviceWorker" in navigator) {
    navigator.serviceWorker.register("/service-worker.js?v=4");
}
@endif
</script>
@include('partials.shopping-assistant')
</body>
</html>

<style>
.la-payments{background:#000 !important;
    background:#fff;
    border-radius:28px;
    padding:30px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:16px;
    flex-wrap:wrap;
    margin-top:25px;
}

.la-footer-payment,
.la-payment-badge{
    background:#fff;
    border:1px solid #ddd;
    border-radius:12px;
    min-width:150px;
    height:70px;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:10px;
}

.la-footer-payment img,
.la-payment-badge img{
    max-width:120px;
    max-height:45px;
    object-fit:contain;
}

.la-payments{background:#000 !important;display:flex;flex-direction:row;gap:6px;justify-content:center;align-items:center;flex-wrap:wrap;width:100%;overflow:hidden;}

.la-payments span:last-child{font-size:8px !important; padding:3px 6px !important;
    background:#f5f5f5;
    color:#777;
    border:1px solid #ddd;
    border-radius:12px;
    padding:20px 45px;
    font-weight:700;
}
</style>

