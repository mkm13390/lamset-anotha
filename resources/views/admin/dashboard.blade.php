@php
    $isAdmin = auth()->user()?->role === 'admin';
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>لوحة الإدارة | لمسة أنوثة</title>
<link rel="icon" href="{{ asset('images/logo.jpeg') }}">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
    --red:#ed1c24;--red2:#b90f16;--red-soft:#fff0f1;
    --bg:#f5f6f8;--surface:#fff;--surface2:#fafafa;--text:#171717;--muted:#7a7d84;
    --border:#e7e8eb;--sidebar:#0c0c0d;--sidebar2:#151516;
    --shadow:0 14px 38px rgba(22,22,28,.07);--radius:18px
}
body.dark{
    --bg:#0f0f10;--surface:#181819;--surface2:#141415;--text:#f5f5f5;--muted:#9b9da3;
    --border:#2b2b2e;--red-soft:#2b1416;--shadow:0 16px 40px rgba(0,0,0,.28)
}
html{scroll-behavior:smooth}
body{font-family:Arial,"Segoe UI",Tahoma,sans-serif;background:var(--bg);color:var(--text);transition:.2s}
a{color:inherit;text-decoration:none}
button{font:inherit}
.app{min-height:100vh;display:grid;grid-template-columns:286px minmax(0,1fr)}
.sidebar{
    height:100vh;position:sticky;top:0;overflow:auto;background:
    radial-gradient(circle at 50% -10%,rgba(237,28,36,.18),transparent 30%),var(--sidebar);
    color:#f5f5f5;padding:18px 14px;border-inline-end:1px solid #202024
}
.brand{height:98px;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #27272a;margin-bottom:12px}
.brand img{width:215px;height:84px;object-fit:contain}
.nav-group{margin-top:10px}
.nav-title{padding:12px 11px 7px;color:#a3a3ad;font-size:14px;font-weight:700;letter-spacing:.2px}
.nav-title[data-fold]{display:flex;align-items:center;cursor:pointer;user-select:none;border-radius:8px}
.nav-title[data-fold]:hover,.nav-title[data-fold]:focus-visible{color:#dedee2;outline:none}
.nav-title[data-fold]::after{content:"\25BE";margin-inline-start:auto;font-size:15px;transition:transform .18s}
.nav-group.is-collapsed>.nav-title::after{transform:rotate(90deg)}
.nav-group.is-collapsed>a{display:none}
.nav-title .nav-count{display:none;margin-inline-start:6px;background:#fff;color:var(--red);min-width:22px;height:22px;padding:0 6px;place-items:center;border-radius:20px;font-size:12px;font-weight:800}
.nav-group.is-collapsed>.nav-title .nav-count{display:grid}
.nav a{
    min-height:50px;display:flex;align-items:center;gap:11px;padding:10px 11px;
    border-radius:11px;margin:3px 0;color:#dedee2;font-size:16px;transition:.18s;border:1px solid transparent
}
.nav a:hover{background:#19191c;border-color:#2b2b2f;color:#fff}
.nav a.active{background:linear-gradient(135deg,var(--red),#c8171d);color:#fff;box-shadow:0 8px 22px rgba(237,28,36,.23)}
.nav a.important{border-color:rgba(237,28,36,.45);background:rgba(237,28,36,.06)}
.nav-icon{width:31px;height:31px;border-radius:9px;display:grid;place-items:center;background:#1b1b1e;flex:none;font-size:15px}
.nav a.active .nav-icon,.nav a:hover .nav-icon{background:rgba(255,255,255,.13)}
.nav .badge{margin-inline-start:auto;background:#fff;color:var(--red);min-width:25px;height:25px;padding:0 7px;display:grid;place-items:center;border-radius:20px;font-size:12px;font-weight:800}
.sidebar-bottom{margin-top:15px;padding-top:12px;border-top:1px solid #27272a}
.main{min-width:0}
.topbar{
    height:76px;position:sticky;top:0;z-index:40;background:color-mix(in srgb,var(--surface) 94%,transparent);
    backdrop-filter:blur(14px);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:15px;padding:0 3%
}
.top-start{display:flex;align-items:center;gap:12px}
.menu-btn{display:none;width:42px;height:42px;border:1px solid var(--border);border-radius:11px;background:var(--surface);color:var(--text);cursor:pointer;font-size:20px}
.page-title h1{font-size:20px}.page-title small{display:block;color:var(--muted);margin-top:4px;font-size:11px}
.top-tools{display:flex;align-items:center;gap:8px}
.tool{height:40px;border:1px solid var(--border);border-radius:10px;background:var(--surface);color:var(--text);padding:0 12px;cursor:pointer}
.tool:hover{border-color:#c9cbd0}
.logout{display:flex;align-items:center;gap:7px;color:#b91820}
.admin-chip{display:flex;align-items:center;gap:9px;padding-inline-start:5px}
.avatar{width:38px;height:38px;border-radius:12px;background:linear-gradient(135deg,var(--red),var(--red2));display:grid;place-items:center;color:#fff;font-weight:800}
.admin-chip small{display:block;color:var(--muted);font-size:10px;margin-top:2px}
.content{padding:25px 3% 58px;max-width:1550px;margin:auto}
.hero{
    border-radius:22px;padding:24px 25px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;gap:18px;
    color:#fff;background:
      radial-gradient(circle at 15% 10%,rgba(255,255,255,.13),transparent 24%),
      linear-gradient(135deg,#0c0c0d 0%,#1b1011 53%,#5e0a0e 100%);
    box-shadow:0 18px 44px rgba(61,5,8,.14)
}
.hero-kicker{display:inline-flex;align-items:center;gap:7px;font-size:11px;color:#ff9fa3;margin-bottom:8px}
.hero h2{font-size:27px;margin-bottom:7px}.hero p{color:#c8c8cb;font-size:13px;line-height:1.7}
.hero-actions{display:flex;gap:9px;flex-wrap:wrap}
.btn{height:44px;padding:0 16px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:700;font-size:12px}
.btn-red{background:var(--red);color:#fff}.btn-dark{background:#171719;color:#fff;border:1px solid #333337}.btn-light{background:#fff;color:#151515}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
.stat{padding:18px;position:relative;overflow:hidden}
.stat:after{content:"";position:absolute;width:85px;height:85px;border-radius:50%;background:var(--red-soft);inset-inline-end:-34px;top:-30px}
.stat-top{display:flex;align-items:center;justify-content:space-between;position:relative;z-index:1}
.stat-icon{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:var(--red-soft);color:var(--red);font-size:18px}
.stat-tag{font-size:10px;color:#23854d;background:#eaf7ef;padding:5px 8px;border-radius:20px}
body.dark .stat-tag{background:#153322;color:#6dd99a}
.stats a.card{transition:.18s;cursor:pointer}
.stats a.card:hover{transform:translateY(-2px);border-color:#d6a2a5;box-shadow:0 18px 40px rgba(61,5,8,.12)}
.stat strong{display:block;font-size:26px;margin:15px 0 4px;position:relative;z-index:1}
.stat .label{font-size:11px;color:var(--muted);position:relative;z-index:1}
.money{display:inline-flex;align-items:center;gap:5px;direction:ltr}
.omr{font-family:"Noto Sans Symbols 2","Segoe UI Symbol",Arial,sans-serif}
.omr-img{width:1em;height:1em;min-width:14px;min-height:14px;object-fit:contain;flex:none}
body.dark .omr-img{filter:invert(1)}
.omr-img-lg{width:22px;height:22px}
.hubs{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
.hub{padding:17px;display:flex;gap:13px;align-items:flex-start;transition:.18s}
.hub:hover{transform:translateY(-2px);border-color:#d6a2a5}
.hub-icon{width:47px;height:47px;border-radius:14px;background:var(--red-soft);color:var(--red);display:grid;place-items:center;font-size:21px;flex:none}
.hub h3{font-size:14px;margin-bottom:5px}.hub p{color:var(--muted);font-size:10px;line-height:1.6}.hub .go{display:inline-block;margin-top:8px;color:var(--red);font-size:10px;font-weight:800}
.section-grid{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(300px,.75fr);gap:17px}
.card-head{padding:17px 19px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:10px}
.card-head h3{font-size:15px}.card-head a{color:var(--red);font-size:10px;font-weight:700}
.table-wrap{overflow:auto}
table{width:100%;border-collapse:collapse;white-space:nowrap}th,td{text-align:start;padding:13px 16px;border-bottom:1px solid var(--border);font-size:12px}
th{font-size:10px;color:var(--muted);background:var(--surface2);font-weight:700}td strong{color:var(--red)}
.status{display:inline-block;padding:5px 8px;border-radius:20px;background:#fff1d6;color:#8b6511;font-size:9px}
body.dark .status{background:#3a2d13;color:#f5ce70}
.empty{text-align:center;padding:35px 15px;color:var(--muted)}.empty span{display:block;font-size:28px;margin-bottom:8px}
.quick{padding:14px;display:grid;grid-template-columns:1fr 1fr;gap:9px}
.quick a{padding:13px 8px;border:1px solid var(--border);border-radius:12px;background:var(--surface2);text-align:center;font-size:10px;transition:.18s}
.quick a:hover{border-color:var(--red);color:var(--red);background:var(--red-soft)}
.quick a span{font-size:20px;display:block;margin-bottom:7px}
.stock-item{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 17px;border-bottom:1px solid var(--border)}
.stock-item p{font-size:12px}.stock-item small{color:var(--muted);font-size:9px}.low{color:var(--red);font-weight:800}
.overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.58);z-index:80}
.divider-space{height:14px}
@media(max-width:1180px){.hubs{grid-template-columns:1fr 1fr}.stats{grid-template-columns:1fr 1fr}.section-grid{grid-template-columns:1fr}}
@media(max-width:790px){
    .app{grid-template-columns:1fr}.sidebar{position:fixed;z-index:100;inset-block:0;inset-inline-start:0;width:286px;transform:translateX(110%);transition:.22s}
    [dir=ltr] .sidebar{transform:translateX(-110%)}.sidebar.open{transform:translateX(0)!important}.overlay.open{display:block}
    .menu-btn{display:grid;place-items:center}.content{padding-inline:4%}.admin-chip>div:last-child{display:none}
    .hero{align-items:flex-start;flex-direction:column}.hero-actions{width:100%}.hero-actions .btn{flex:1}
}
@media(max-width:560px){
    .topbar{padding:0 12px}.page-title h1{font-size:16px}.tool{padding:0 10px}.logout span{display:none}
    .content{padding:15px 12px 48px}.hero{padding:20px}.hero h2{font-size:22px}.stats,.hubs{grid-template-columns:1fr 1fr;gap:10px}
    .stat{padding:15px}.stat strong{font-size:22px}.hub{padding:13px;display:block}.hub-icon{margin-bottom:10px;width:40px;height:40px}
    .quick{grid-template-columns:1fr 1fr}.btn{height:42px;padding:0 12px}.brand img{width:190px}
}
</style>
</head>
<body>
<div class="overlay" id="overlay"></div>

<div class="app">
<aside class="sidebar" id="sidebar">
    <a class="brand" href="{{ url('/') }}">
        <img src="{{ asset('images/logo.jpeg') }}" alt="لمسة أنوثة">
    </a>

    <nav class="nav">

        {{-- ══ الرئيسية ══ --}}
        <div class="nav-group">
            <div class="nav-title">الرئيسية</div>
            <a class="active" href="{{ route('admin.dashboard') }}">
                <span class="nav-icon">⌂</span><span>لوحة التحكم</span>
            </a>
        </div>

        {{-- ══ المبيعات ══ --}}
        <div class="nav-group">
            <div class="nav-title">المبيعات</div>
            <a class="important" href="{{ route('admin.sales.index') }}">
                <span class="nav-icon">💳</span><span>كل المبيعات والفواتير</span>
            </a>
            <a href="{{ route('admin.orders.index') }}">
                <span class="nav-icon">📋</span><span>الطلبات</span>
                @if(($pendingOrders ?? 0) > 0)<span class="badge">{{ $pendingOrders }}</span>@endif
            </a>
            <a class="important" href="{{ route('admin.pos.index') }}">
                <span class="nav-icon">🖥</span><span>نقطة البيع POS</span>
            </a>
            <a href="{{ route('admin.pos.shifts.index') }}">
                <span class="nav-icon">◷</span><span>ورديات الكاشير</span>
            </a>
            <a href="{{ route('admin.returns.index') }}">
                <span class="nav-icon">↩</span><span>المرتجعات</span>
            </a>
            @php($pendingReservationsCount = \App\Models\ProductReservation::where('status', 'pending_approval')->count())
            <a href="{{ route('admin.product-reservations.index') }}">
                <span class="nav-icon">🔖</span><span>حجوزات المنتجات</span>
                @if($pendingReservationsCount > 0)
                    <span class="badge">{{ $pendingReservationsCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.reports.index') }}">
                <span class="nav-icon">▥</span><span>تقارير المبيعات</span>
            </a>
            <a href="{{ route('admin.sales.summary') }}">
                <span class="nav-icon">◉</span><span>ملخص الحساب</span>
            </a>
        </div>

        {{-- ══ العملاء ══ --}}
        <div class="nav-group">
            <div class="nav-title">العملاء</div>
            <a href="{{ route('admin.customers.index') }}">
                <span class="nav-icon">♙</span><span>العملاء</span>
            </a>
        </div>

        {{-- ══ المنتجات ══ --}}
        <div class="nav-group">
            <div class="nav-title">المنتجات</div>
            <a href="{{ route('admin.products.create') }}">
                <span class="nav-icon">＋</span><span>إضافة منتج</span>
            </a>
            <a href="{{ route('admin.products.manage') }}">
                <span class="nav-icon">✎</span><span>تعديل المنتجات</span>
            </a>
            <a href="{{ route('admin.products.import.form') }}">
                <span class="nav-icon">⇧</span><span>استيراد المنتجات</span>
            </a>
            <a href="{{ route('admin.product-badges.index') }}">
                <span class="nav-icon">◆</span><span>وسوم المنتجات</span>
            </a>
            <a href="{{ route('admin.products.discounts.index') }}">
                <span class="nav-icon">٪</span><span>التخفيضات</span>
            </a>
        </div>

        {{-- ══ المخزون ══ --}}
        <div class="nav-group">
            <div class="nav-title">المخزون</div>
            <a href="{{ route('admin.inventory.index') }}">
                <span class="nav-icon">▦</span><span>نظرة عامة على المخزون</span>
            </a>
            <a href="{{ route('admin.inventory.stock.management') }}">
                <span class="nav-icon">▣</span><span>إدارة المخزون</span>
            </a>
            <a href="{{ route('admin.inventory.warehouses.index') }}">
                <span class="nav-icon">🏬</span><span>المخازن / المستودعات</span>
            </a>
            <a href="{{ route('admin.inventory.transfers.index') }}">
                <span class="nav-icon">⇄</span><span>التحويل بين المخازن</span>
            </a>
            <a href="{{ route('admin.inventory.counts.index') }}">
                <span class="nav-icon">✓</span><span>الجرد</span>
            </a>
            <a href="{{ route('admin.inventory.alerts.index') }}">
                <span class="nav-icon">🔔</span><span>تنبيهات إعادة الطلب</span>
            </a>
            <a href="{{ route('admin.inventory.damaged.index') }}">
                <span class="nav-icon">⚠</span><span>الإتلاف والإهلاك</span>
            </a>
            <a href="{{ route('admin.inventory.samples.index') }}">
                <span class="nav-icon">◇</span><span>العينات</span>
            </a>
        </div>

        {{-- ══ المشتريات ══ --}}
        <div class="nav-group">
            <div class="nav-title">المشتريات</div>
            <a href="{{ route('admin.purchases.index') }}">
                <span class="nav-icon">🧾</span><span>أوامر الشراء</span>
            </a>
            <a href="{{ route('admin.suppliers.index') }}">
                <span class="nav-icon">🏭</span><span>الموردون</span>
            </a>
            @if(app()->routesAreCached() || \Illuminate\Support\Facades\Route::has('admin.inventory.supplier-returns.index'))
            <a href="{{ route('admin.inventory.supplier-returns.index') }}">
                <span class="nav-icon">↪</span><span>مرتجعات للمورد</span>
            </a>
            @endif
        </div>
        @if($isAdmin)

        {{-- ══ التسويق ══ --}}
        <div class="nav-group">
            <div class="nav-title">التسويق</div>
            <a href="{{ route('admin.marketing.index') }}">
                <span class="nav-icon">✦</span><span>حملات التسويق</span>
            </a>
            <a href="{{ route('admin.coupons.index') }}">
                <span class="nav-icon">%</span><span>الكوبونات</span>
            </a>
            <a href="{{ route('admin.marketing.loyalty.index') }}">
                <span class="nav-icon">★</span><span>نقاط لمسة</span>
            </a>
            <a href="{{ route('admin.marketing.gift-cards.index') }}">
                <span class="nav-icon">🎁</span><span>بطاقات الهدايا</span>
            </a>
            <a href="{{ route('admin.marketing.bundles.index') }}">
                <span class="nav-icon">⊞</span><span>الباقات</span>
            </a>
        </div>

        {{-- ══ الحسابات والمالية ══ --}}
        <div class="nav-group">
            <div class="nav-title">الحسابات والمالية</div>
            <a href="{{ route('admin.finance.index') }}">
                <span class="nav-icon">◉</span><span>الحسابات والمالية</span>
            </a>
            <a href="{{ route('admin.finance.transfers.index') }}">
                <span class="nav-icon">⇄</span><span>تحويل بين الحسابات</span>
            </a>
            <a href="{{ route('admin.cash-registers.index') }}">
                <span class="nav-icon">▣</span><span>الخزائن</span>
            </a>
            <a href="{{ route('admin.expenses.index') }}">
                <span class="nav-icon">−</span><span>المصروفات</span>
            </a>
        </div>

        {{-- ══ الموظفون والرواتب ══ --}}
        <div class="nav-group">
            <div class="nav-title">الموظفون والرواتب</div>
            <a href="{{ route('admin.finance.employees.index') }}">
                <span class="nav-icon">♟</span><span>الموظفون</span>
            </a>
            <a href="{{ route('admin.finance.payroll.index') }}">
                <span class="nav-icon">≡</span><span>مسير الرواتب</span>
            </a>
            <a href="{{ route('admin.staff.index') }}">
                <span class="nav-icon">👤</span><span>موظفو المتجر</span>
            </a>
        </div>

        {{-- ══ الإعدادات والإدارة ══ --}}
        <div class="nav-group">
            <div class="nav-title">الإعدادات والإدارة</div>
            <a href="{{ route('admin.settings.index') }}">
                <span class="nav-icon">⚙</span><span>الإعدادات</span>
            </a>
            <a href="{{ route('admin.shipping.index') }}">
                <span class="nav-icon">🚚</span><span>الشحن والتوصيل</span>
            </a>
            <a href="{{ route('admin.approvals.index') }}">
                <span class="nav-icon">✅</span><span>الموافقات</span>
            </a>
            <a href="{{ route('admin.security.index') }}">
                <span class="nav-icon">🔒</span><span>الأمان</span>
            </a>
            <a href="{{ route('admin.ops.index') }}">
                <span class="nav-icon">◎</span><span>مركز التشغيل</span>
            </a>
            <a href="{{ route('admin.health.index') }}">
                <span class="nav-icon">💚</span><span>صحة النظام</span>
            </a>
            <a href="{{ route('admin.backups.index') }}">
                <span class="nav-icon">💾</span><span>النسخ الاحتياطي</span>
            </a>
        </div>
        @endif

    <div class="sidebar-bottom">
            <a href="{{ url('/') }}" target="_blank" rel="noopener">
                <span class="nav-icon">↗</span><span>عرض المتجر</span>
            </a>
        </div>
    </nav>
</aside>

<main class="main">
<header class="topbar">
    <div class="top-start">
        <button class="menu-btn" id="menu" type="button">☰</button>
        <div class="page-title">
            <h1 data-t="dashboard">لوحة التحكم</h1>
            <small id="today"></small>
        </div>
    </div>

    <div class="top-tools">
        <button class="tool" id="theme" type="button">☾</button>
        <button class="tool" id="language" type="button">English</button>
        <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button class="tool logout" type="submit" title="تسجيل الخروج"><b>↪</b><span data-t="logout">تسجيل الخروج</span></button>
        </form>
        <div class="admin-chip">
            <a class="avatar"
   href="{{ url('/') }}"
   aria-label="عرض المتجر"
   title="عرض المتجر"
   style="background:#e21b23;color:#fff;">
<svg width="23" height="23" viewBox="0 0 24 24"
     fill="none" stroke="#ffffff" stroke-width="2"
     stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true">
    <path d="M3 10h18"/>
    <path d="M5 10v10h14V10"/>
    <path d="M4 4h16l1 6H3l1-6Z"/>
    <path d="M9 20v-6h6v6"/>
</svg>
</a>
            <div>
                <b>{{ auth()->user()?->name ?? 'المدير' }}</b>
                <small>{{ auth()->user()?->role ?? 'admin' }}</small>
            </div>
        </div>
    </div>
</header>

<div class="content">
    <section class="hero">
        <div>
            <span class="hero-kicker" data-t="controlCenter">✦ مركز إدارة لمسة أنوثة</span>
            <h2 data-t="welcome">مرحبًا بك في لوحة الإدارة</h2>
            <p data-t="welcomeText">إدارة المبيعات والمنتجات والتسويق والحسابات من مكان واحد.</p>
        </div>
        <div class="hero-actions">
            <a class="btn btn-red" href="{{ route('admin.products.create') }}" data-t="addProducts">＋ إضافة منتج</a>
            <a class="btn btn-dark" href="{{ route('admin.pos.index') }}" data-t="openPos">▰ فتح نقطة البيع</a>
            @if($isAdmin)
            <a class="btn btn-light" href="{{ route('admin.finance.index') }}" data-t="openAccounts">◉ الحسابات</a>
            @endif
        </div>
    </section>

    <section class="stats">
        <a class="card stat" href="{{ route('admin.orders.index') }}" style="display:block">
            <div class="stat-top"><span class="stat-icon">▤</span><span class="stat-tag" data-t="today">اليوم</span></div>
            <strong>{{ $ordersToday ?? 0 }}</strong><span class="label" data-t="newOrders">طلبات اليوم</span>
        </a>
        <a class="card stat" href="{{ route('admin.reports.index') }}" style="display:block">
            <div class="stat-top"><span class="stat-icon"><img class="omr-img omr-img-lg" src="{{ file_exists(public_path('images/omr-symbol.svg')) ? asset('images/omr-symbol.svg') : 'https://upload.wikimedia.org/wikipedia/commons/1/1d/Omani_rial_black_medium.svg' }}" alt="ر.ع" width="16" height="16" onerror="this.replaceWith(document.createTextNode('ر.ع'))"></span><span class="stat-tag" data-t="today">اليوم</span></div>
            <strong class="money"><span>{{ number_format((float)($salesToday ?? 0),3) }}</span><img class="omr-img" src="{{ file_exists(public_path('images/omr-symbol.svg')) ? asset('images/omr-symbol.svg') : 'https://upload.wikimedia.org/wikipedia/commons/1/1d/Omani_rial_black_medium.svg' }}" alt="ر.ع" width="16" height="16" onerror="this.replaceWith(document.createTextNode('ر.ع'))"></strong>
            <span class="label" data-t="todaySales">مبيعات اليوم</span>
        </a>
        <a class="card stat" href="{{ route('admin.inventory.index') }}" style="display:block">
            <div class="stat-top"><span class="stat-icon">▦</span></div>
            <strong>{{ $productsCount ?? 0 }}</strong><span class="label" data-t="totalProducts">إجمالي المنتجات</span>
        </a>
        <a class="card stat" href="{{ route('admin.customers.index') }}" style="display:block">
            <div class="stat-top"><span class="stat-icon">♙</span></div>
            <strong>{{ $customersCount ?? 0 }}</strong><span class="label" data-t="totalCustomers">إجمالي العملاء</span>
        </a>
    </section>

    <section class="hubs">
        <a class="card hub" href="{{ route('admin.inventory.index') }}">
            <span class="hub-icon">▦</span><div><h3 data-t="productsHub">المنتجات والمخزون</h3><p data-t="productsHubText">المخزون، المخازن، التحويلات، الإهلاك، الإضافة اليدوية والاستيراد.</p><span class="go" data-t="open">فتح ←</span></div>
        </a>
        <a class="card hub" href="{{ route('admin.pos.index') }}">
            <span class="hub-icon">▰</span><div><h3 data-t="salesHub">المبيعات وPOS</h3><p data-t="salesHubText">نقطة البيع، الورديات ومتابعة المبيعات اليومية.</p><span class="go" data-t="open">فتح ←</span></div>
        </a>
        @if($isAdmin)
        <a class="card hub" href="{{ route('admin.marketing.index') }}">
            <span class="hub-icon">✦</span><div><h3 data-t="marketingHub">التسويق</h3><p data-t="marketingHubText">الحملات والعروض والباقات والكوبونات ونقاط لمسة.</p><span class="go" data-t="open">فتح ←</span></div>
        </a>
        <a class="card hub" href="{{ route('admin.finance.index') }}">
            <span class="hub-icon">◉</span><div><h3 data-t="accountsHub">الحسابات والمالية</h3><p data-t="accountsHubText">الحسابات والحركات والخزائن والمصروفات والرواتب.</p><span class="go" data-t="open">فتح ←</span></div>
        </a>
        @endif
    </section>

    <div class="section-grid">
        <section class="card">
            <div class="card-head">
                <h3 data-t="latestOrders">أحدث الطلبات</h3>
                <a href="{{ route('admin.orders.index') }}" data-t="viewAll">عرض الكل</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th data-t="orderNo">رقم الطلب</th><th data-t="customer">العميل</th><th data-t="amount">المبلغ</th><th data-t="orderStatus">الحالة</th></tr></thead>
                    <tbody>
                    @forelse(($latestOrders ?? []) as $order)
                        <tr>
                            <td>{{ $order->order_number ?? ('#'.$order->id) }}</td>
                            <td>{{ optional($order->user)->name ?: (trim(($order->first_name ?? '').' '.($order->last_name ?? '')) ?: '—') }}</td>
                            <td><strong class="money"><span>{{ number_format((float)$order->total,3) }}</span><img class="omr-img" src="{{ file_exists(public_path('images/omr-symbol.svg')) ? asset('images/omr-symbol.svg') : 'https://upload.wikimedia.org/wikipedia/commons/1/1d/Omani_rial_black_medium.svg' }}" alt="ر.ع" width="16" height="16" onerror="this.replaceWith(document.createTextNode('ر.ع'))"></strong></td>
                            <td><span class="status">{{ $order->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty"><span>▤</span><p data-t="noOrders">لا توجد طلبات حتى الآن</p></div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside>
            <section class="card">
                <div class="card-head"><h3 data-t="quickActions">إجراءات سريعة</h3></div>
                <div class="quick">
                    <a href="{{ route('admin.products.create') }}"><span>＋</span><b data-t="manualAdd">إضافة منتج يدويًا</b></a>
                    <a href="{{ route('admin.product-badges.index') }}"><span>◆</span><b data-t="productBadges">وسوم المنتجات</b></a>
                    <a href="{{ route('admin.products.import.form') }}"><span>⇧</span><b data-t="import">استيراد المنتجات</b></a>
                    <a href="{{ route('admin.orders.index') }}"><span>▤</span><b data-t="orders">الطلبات</b></a>
                    <a href="{{ route('admin.pos.index') }}"><span>▰</span><b data-t="posShort">نقطة البيع</b></a>
                    @if($isAdmin)
                    <a href="{{ route('admin.inventory.warehouses.index') }}"><span>▤</span><b data-t="warehouses">المخازن / المستودعات</b></a>
                    <a href="{{ route('admin.inventory.transfers.index') }}"><span>⇄</span><b data-t="stockTransfers">التحويل بين المخازن</b></a>
<a href="{{ route('admin.inventory.stock.management') }}"><span class="nav-icon">▣</span><b>إدارة المخزون المتقدم</b></a>
<a href="{{ route('admin.inventory.damaged.index') }}"><span class="nav-icon">⚠</span><b data-t="writeOff">إتلاف وإهلاك المخزون</b></a>
                    <a href="{{ route('admin.marketing.index') }}"><span>✦</span><b data-t="marketing">التسويق</b></a>
                    <a href="{{ route('admin.finance.index') }}"><span>◉</span><b data-t="accounts">الحسابات والمالية</b></a>
                    <a href="{{ route('admin.cash-registers.index') }}"><span>▣</span><b data-t="cashRegisters">الخزائن</b></a>
                    <a href="{{ route('admin.expenses.index') }}"><span>−</span><b data-t="expenses">المصروفات</b></a>
                    @endif
                </div>
            </section>

            <div class="divider-space"></div>

            <section class="card">
                <div class="card-head">
                    <h3 data-t="stockAlerts">تنبيهات المخزون</h3>
                    <a href="{{ route('admin.inventory.index') }}" data-t="viewAll">عرض الكل</a>
                </div>
                @forelse(($lowStockProducts ?? []) as $variant)
                    <div class="stock-item">
                        <div><p>{{ optional($variant->product)->name_ar ?? 'منتج' }}</p><small>{{ $variant->sku ?? '—' }}</small></div>
                        <span class="low">{{ $variant->stock_quantity ?? 0 }}</span>
                    </div>
                @empty
                    <div class="empty"><span>✓</span><p data-t="stockGood">لا توجد تنبيهات حاليًا</p></div>
                @endforelse
            </section>
        </aside>
    </div>
</div>
</main>
</div>

<script>
const q=s=>document.querySelector(s),qa=s=>[...document.querySelectorAll(s)];
let lang=localStorage.adminLanguage||'ar',theme=localStorage.adminTheme||'light';
const tr={
ar:{
main:'الرئيسية',dashboard:'لوحة التحكم',store:'إدارة المتجر',inventory:'المنتجات والمخزون',reservations:'حجوزات المنتجات',warehouses:'المخازن / المستودعات',stockTransfers:'التحويل بين المخازن',writeOff:'إهلاك / تالف المخزون',manualAdd:'إضافة منتج يدويًا',productBadges:'وسوم المنتجات',import:'استيراد المنتجات',orders:'الطلبات',customers:'العملاء',
sales:'المبيعات',salesList:'المبيعات',accountSummary:'ملخص الحساب',pos:'نقطة البيع POS',posShort:'نقطة البيع',shifts:'ورديات الكاشير',
marketingGroup:'التسويق والعملاء',marketing:'التسويق',coupons:'الكوبونات',points:'نقاط لمسة',giftCards:'بطاقات الهدايا',bundles:'الباقات',
accountsGroup:'الحسابات والمالية',accounts:'الحسابات والمالية',cashRegisters:'الخزائن',expenses:'المصروفات',employees:'الموظفون',payroll:'مسير الرواتب',
adminTools:'الإدارة والتقارير',reports:'التقارير',settings:'الإعدادات',viewStore:'عرض المتجر',logout:'تسجيل الخروج',
controlCenter:'✦ مركز إدارة لمسة أنوثة',welcome:'مرحبًا بك في لوحة الإدارة',welcomeText:'إدارة المبيعات والمنتجات والتسويق والحسابات من مكان واحد.',
addProducts:'＋ إضافة منتج',openPos:'▰ فتح نقطة البيع',openAccounts:'◉ الحسابات',
today:'اليوم',newOrders:'طلبات اليوم',todaySales:'مبيعات اليوم',totalProducts:'إجمالي المنتجات',totalCustomers:'إجمالي العملاء',
productsHub:'المنتجات والمخزون',productsHubText:'المخزون، المخازن، التحويلات، الإهلاك، الإضافة اليدوية والاستيراد.',
salesHub:'المبيعات وPOS',salesHubText:'نقطة البيع، الورديات ومتابعة المبيعات اليومية.',
marketingHub:'التسويق',marketingHubText:'الحملات والعروض والباقات والكوبونات ونقاط لمسة.',
accountsHub:'الحسابات والمالية',accountsHubText:'الحسابات والحركات والخزائن والمصروفات والرواتب.',
open:'فتح ←',latestOrders:'أحدث الطلبات',viewAll:'عرض الكل',orderNo:'رقم الطلب',customer:'العميل',amount:'المبلغ',orderStatus:'الحالة',noOrders:'لا توجد طلبات حتى الآن',
quickActions:'إجراءات سريعة',stockAlerts:'تنبيهات المخزون',stockGood:'لا توجد تنبيهات حاليًا'
},
en:{
main:'Main',dashboard:'Dashboard',store:'Store Management',inventory:'Products & Inventory',reservations:'Product Reservations',warehouses:'Warehouses',stockTransfers:'Stock Transfers',writeOff:'Damaged / Write-off Stock',manualAdd:'Add Product Manually',productBadges:'Product Badges',import:'Import Products',orders:'Orders',customers:'Customers',
sales:'Sales',salesList:'Sales',accountSummary:'Account Summary',pos:'Point of Sale POS',posShort:'Point of Sale',shifts:'Cashier Shifts',
marketingGroup:'Marketing & Customers',marketing:'Marketing',coupons:'Coupons',points:'Lamset Points',giftCards:'Gift Cards',bundles:'Bundles',
accountsGroup:'Accounts & Finance',accounts:'Accounts & Finance',cashRegisters:'Cash Registers',expenses:'Expenses',employees:'Employees',payroll:'Payroll',
adminTools:'Admin & Reports',reports:'Reports',settings:'Settings',viewStore:'View Store',logout:'Sign out',
controlCenter:'✦ Lamset Anotha Control Center',welcome:'Welcome to the admin dashboard',welcomeText:'Manage sales, products, marketing and accounts from one place.',
addProducts:'＋ Add Product',openPos:'▰ Open POS',openAccounts:'◉ Accounts',
today:'Today',newOrders:"Today's orders",todaySales:'Today sales',totalProducts:'Total products',totalCustomers:'Total customers',
productsHub:'Products & Inventory',productsHubText:'Inventory, warehouses, transfers, damaged stock, manual entry and imports.',
salesHub:'Sales & POS',salesHubText:'Point of sale, cashier shifts and daily sales.',
marketingHub:'Marketing',marketingHubText:'Campaigns, promotions, bundles, coupons and Lamset Points.',
accountsHub:'Accounts & Finance',accountsHubText:'Accounts, transactions, cash registers, expenses and payroll.',
open:'Open →',latestOrders:'Latest orders',viewAll:'View all',orderNo:'Order no.',customer:'Customer',amount:'Amount',orderStatus:'Status',noOrders:'No orders yet',
quickActions:'Quick actions',stockAlerts:'Stock alerts',stockGood:'No alerts currently'
}};
function applyTheme(){
    document.body.classList.toggle('dark',theme==='dark');
    q('#theme').textContent=theme==='dark'?'☀':'☾';
}
function applyLang(){
    document.documentElement.lang=lang;
    document.documentElement.dir=lang==='ar'?'rtl':'ltr';
    q('#language').textContent=lang==='ar'?'English':'العربية';
    qa('[data-t]').forEach(e=>{const v=tr[lang][e.dataset.t];if(v)e.textContent=v});
    q('#today').textContent=new Intl.DateTimeFormat(lang==='ar'?'ar-OM':'en-GB',{dateStyle:'full'}).format(new Date());
}
q('#theme').onclick=()=>{theme=theme==='dark'?'light':'dark';localStorage.adminTheme=theme;applyTheme()};
q('#language').onclick=()=>{lang=lang==='ar'?'en':'ar';localStorage.adminLanguage=lang;applyLang()};
q('#menu').onclick=()=>{q('#sidebar').classList.toggle('open');q('#overlay').classList.toggle('open')};
q('#overlay').onclick=()=>{q('#sidebar').classList.remove('open');q('#overlay').classList.remove('open')};
qa('.nav a').forEach(a=>a.addEventListener('click',()=>{q('#sidebar').classList.remove('open');q('#overlay').classList.remove('open')}));
applyTheme();applyLang();
</script>

<style>
/* LAMSET ADMIN COLOR THEMES */
.lamset-admin-theme-btn{
    position:fixed;
    left:16px;
    bottom:22px;
    z-index:9998;
    width:54px;
    height:54px;
    border:0;
    border-radius:50%;
    background:var(--red);
    color:#fff;
    font-size:24px;
    box-shadow:0 8px 30px rgba(0,0,0,.25);
    cursor:pointer;
}
.lamset-admin-theme-box{
    position:fixed;
    left:16px;
    bottom:86px;
    z-index:9999;
    width:min(330px,calc(100vw - 32px));
    background:var(--card);
    color:var(--text);
    border:1px solid var(--border);
    border-radius:18px;
    padding:14px;
    box-shadow:0 15px 45px rgba(0,0,0,.25);
}
.lamset-admin-theme-box[hidden]{display:none}
.lamset-admin-theme-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:12px;
    font-weight:700;
}
.lamset-admin-theme-close{
    border:0;
    background:transparent;
    color:var(--text);
    font-size:22px;
}
.lamset-admin-theme-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:8px;
}
.lamset-admin-theme-item{
    border:1px solid var(--border);
    border-radius:12px;
    background:var(--bg);
    color:var(--text);
    padding:12px;
    cursor:pointer;
    text-align:center;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:6px;
    min-height:70px;
}

.lamset-admin-theme-item .theme-icon{
    font-size:24px;
    line-height:1;
}

.lamset-admin-theme-item span:last-child{
    font-weight:600;
}
.lamset-admin-theme-item.active{
    border:2px solid var(--red);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const themes = {
        official:{
            red:'#e21b23',
            bg:'#f4f5f7',
            card:'#ffffff',
            text:'#171717',
            muted:'#777777',
            border:'#e3e5e8',
            side:'#090909'
        },
        rose:{
            red:'#b95775',
            bg:'#fff7f9',
            card:'#ffffff',
            text:'#472f36',
            muted:'#8b6d76',
            border:'#efd9df',
            side:'#392a31'
        },
        lavender:{
            red:'#8d6caf',
            bg:'#faf7ff',
            card:'#ffffff',
            text:'#40364f',
            muted:'#81758e',
            border:'#e4d9f1',
            side:'#332a3e'
        },
        nude:{
            red:'#9a7359',
            bg:'#fbf7f1',
            card:'#fffdf9',
            text:'#493a31',
            muted:'#8a7769',
            border:'#e5d7c8',
            side:'#3b3029'
        },
        berry:{
            red:'#8f3657',
            bg:'#fff7fa',
            card:'#ffffff',
            text:'#492d39',
            muted:'#876a76',
            border:'#ebd4de',
            side:'#351e27'
        },
        sage:{
            red:'#788665',
            bg:'#fafbf6',
            card:'#ffffff',
            text:'#3f4539',
            muted:'#78806e',
            border:'#dde3d4',
            side:'#30362b'
        },
        peach:{
            red:'#d47e68',
            bg:'#fff9f5',
            card:'#ffffff',
            text:'#503a33',
            muted:'#8d7268',
            border:'#f0d9cd',
            side:'#402d28'
        },
        night:{
            red:'#d791aa',
            bg:'#111014',
            card:'#1c191d',
            text:'#f8eef2',
            muted:'#bba6af',
            border:'#393239',
            side:'#080708'
        }
    };

    const icons = {
 official:'🖤❤️',
 rose:'🌸',
 lavender:'💜',
 nude:'🤎',
 berry:'🍓',
 sage:'🌿',
 peach:'🍑',
 night:'✨'
};

const labels = {
        official:'🖤❤️ الرسمي الأصلي',
        rose:'🌸 وردي بودري',
        lavender:'💜 لافندر',
        nude:'🤎 بيج ناعم',
        berry:'🍓 توتي',
        sage:'🌿 سيج',
        peach:'🍑 خوخي',
        night:'✨ ليلي فاخر'
    };

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'lamset-admin-theme-btn';
    button.textContent = '🎨';

    const box = document.createElement('div');
    box.className = 'lamset-admin-theme-box';
    box.hidden = true;

    box.innerHTML = `
        <div class="lamset-admin-theme-head">
            <span>ألوان لوحة الإدارة 🎀</span>
            <button type="button" class="lamset-admin-theme-close">×</button>
        </div>
        <div class="lamset-admin-theme-grid">
            ${Object.keys(themes).map(id => `
                <button type="button"
                    class="lamset-admin-theme-item"
                    data-admin-theme="${id}">
                    <span class="theme-icon">${icons[id]}</span>
<span>${labels[id]}</span>
                </button>
            `).join('')}
        </div>
    `;

    document.body.appendChild(button);
    document.body.appendChild(box);

    function apply(id){
        const t = themes[id] || themes.rose;

        document.documentElement.style.setProperty('--red',t.red);
        document.documentElement.style.setProperty('--bg',t.bg);
        document.documentElement.style.setProperty('--card',t.card);
        document.documentElement.style.setProperty('--text',t.text);
        document.documentElement.style.setProperty('--muted',t.muted);
        document.documentElement.style.setProperty('--border',t.border);
        document.documentElement.style.setProperty('--side',t.side);

        document.body.classList.remove('dark');

        localStorage.setItem('adminColorTheme', id);

        box.querySelectorAll('[data-admin-theme]').forEach(el => {
            el.classList.toggle(
                'active',
                el.dataset.adminTheme === id
            );
        });
    }

    button.onclick = () => {
        box.hidden = !box.hidden;
    };

    box.querySelector('.lamset-admin-theme-close').onclick = () => {
        box.hidden = true;
    };

    box.querySelectorAll('[data-admin-theme]').forEach(el => {
        el.onclick = () => {
            apply(el.dataset.adminTheme);
            box.hidden = true;
        };
    });

    apply(localStorage.getItem('adminColorTheme') || 'official');
});
</script>

<script>
(function () {
    var KEY = 'adminNavOpen';
    var saved = null;
    try { saved = JSON.parse(localStorage.getItem(KEY) || 'null'); } catch (e) {}
    var groups = [].slice.call(document.querySelectorAll('.nav .nav-group'));
    function persist() {
        var open = [];
        groups.forEach(function (g) {
            var t = g.querySelector('.nav-title');
            if (t && t.hasAttribute('data-fold') && !g.classList.contains('is-collapsed')) open.push(t.getAttribute('data-name'));
        });
        try { localStorage.setItem(KEY, JSON.stringify(open)); } catch (e) {}
    }
    groups.forEach(function (g) {
        var t = g.querySelector('.nav-title');
        if (!t || g.querySelectorAll('a').length < 2) return;
        var name = t.textContent.trim();
        var open = !!g.querySelector('a.active') || (saved ? saved.indexOf(name) > -1 : name === 'المبيعات');
        var pending = 0;
        [].forEach.call(g.querySelectorAll('.badge'), function (b) { pending += parseInt(b.textContent, 10) || 0; });
        t.setAttribute('data-fold', '');
        t.setAttribute('data-name', name);
        t.setAttribute('role', 'button');
        t.setAttribute('tabindex', '0');
        if (pending > 0) {
            var c = document.createElement('span');
            c.className = 'nav-count';
            c.textContent = pending;
            t.appendChild(c);
        }
        g.classList.toggle('is-collapsed', !open);
        t.setAttribute('aria-expanded', open ? 'true' : 'false');
        var toggle = function () {
            var collapsed = g.classList.toggle('is-collapsed');
            t.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            persist();
        };
        t.addEventListener('click', toggle);
        t.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
        });
    });
})();
</script>
</body>
</html>
