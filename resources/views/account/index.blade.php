@extends('layouts.store')

@section('title', 'حسابي | لمسة أنوثة')
@section('meta_description', 'إدارة طلباتك وحسابك ومفضلتك في لمسة أنوثة')

@section('content')
@php
    $actualWishlistCount = auth()->check()
        ? \App\Models\Wishlist::where('user_id', auth()->id())->count()
        : 0;

    $mainAddress = auth()->check()
        ? \App\Models\CustomerAddress::where('user_id', auth()->id())
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->latest()
            ->first()
        : null;
@endphp
<style>
/* ═══════════════════════════════════
   صفحة الحساب — Account Page
   ═══════════════════════════════════ */

/* Hero band */
.ac-hero{
    padding:36px 0;
    background:linear-gradient(135deg,#070707,#2b1013);
    color:#fff;
}
.ac-hero-row{
    display:flex;align-items:center;justify-content:space-between;
    gap:24px;
    width:min(1200px,92%);margin:auto;
}
.ac-welcome small{color:#ff8b8f;font-size:13px}
.ac-welcome h1{font-size:clamp(26px,4vw,42px);margin:8px 0;line-height:1.2}
.ac-welcome p{color:#bbb;font-size:14px}
.ac-points{
    min-width:220px;padding:16px 20px;
    border:1px solid #633;border-radius:14px;
    background:rgba(255,255,255,.06);
}
.ac-points span{display:block;color:#ccc;font-size:13px}
.ac-points strong{display:block;color:var(--sf-primary);font-size:28px;margin:6px 0}
.ac-points small{color:#aaa;font-size:12px}

/* Layout */
.ac-wrap{
    width:min(1200px,92%);margin:auto;
    padding:28px 0 70px;
    display:grid;
    grid-template-columns:235px 1fr;
    gap:22px;
}

/* Sidebar */
.ac-sidebar{
    background:var(--sf-surface);
    border:1px solid var(--sf-border);
    border-radius:15px;
    box-shadow:var(--sf-shadow);
    padding:12px;
    height:max-content;
    position:sticky;top:16px;
}
.ac-nav-btn{
    width:100%;
    display:flex;align-items:center;gap:10px;
    padding:13px 14px;
    border:0;border-radius:9px;
    background:transparent;
    color:var(--sf-text);
    cursor:pointer;text-align:start;
    font-size:14px;margin:2px 0;
    transition:.18s;
}
.ac-nav-btn:hover,.ac-nav-btn.active{background:var(--sf-primary);color:#fff}
.ac-logout-form{margin:0}
.ac-nav-btn.logout{
    color:var(--sf-primary);
    border-top:1px solid var(--sf-border);
    border-radius:0;margin-top:8px;
}
.ac-nav-btn.logout:hover{color:#fff;border-radius:9px;border-top-color:transparent}

/* Content */
.ac-content{min-width:0}
.ac-section{display:none}
.ac-section.active{display:block}

.ac-section-title{
    display:flex;justify-content:space-between;align-items:flex-end;
    margin-bottom:18px;gap:12px;
}
.ac-section-title h2{font-size:24px;margin:0}
.ac-section-title p{color:var(--sf-muted);font-size:13px;margin:5px 0 0}

/* Card */
.ac-card{
    background:var(--sf-surface);
    border:1px solid var(--sf-border);
    border-radius:15px;
    box-shadow:var(--sf-shadow);
    padding:22px;
}

/* Stats */
.ac-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:18px}
.ac-stat{padding:20px}
.ac-stat-icon{font-size:24px}
.ac-stat strong{display:block;font-size:26px;margin:10px 0 4px}
.ac-stat span{color:var(--sf-muted);font-size:13px}

/* Quick nav */
.ac-quick{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.ac-quick a{
    padding:16px;border:1px solid var(--sf-border);
    border-radius:11px;text-align:center;
    color:var(--sf-text);text-decoration:none;
    transition:.18s;
}
.ac-quick a:hover{border-color:var(--sf-primary);color:var(--sf-primary)}
.ac-quick span{display:block;font-size:24px;margin-bottom:8px}

/* Orders */
.ac-order{border:1px solid var(--sf-border);border-radius:12px;margin-bottom:12px;overflow:hidden}
.ac-order-head{
    display:flex;justify-content:space-between;gap:14px;
    padding:14px 16px;background:var(--sf-surface-2,var(--sf-bg));
}
.ac-order-head small{display:block;color:var(--sf-muted);margin-top:4px;font-size:12px}
.ac-order-status{
    height:max-content;padding:5px 10px;
    border-radius:20px;background:rgba(133,100,4,.12);
    color:#856404;font-size:11px;
}
.ac-order-body{
    display:flex;justify-content:space-between;align-items:center;
    gap:14px;padding:14px 16px;
}
.ac-order-body p{color:var(--sf-muted);font-size:13px;margin:0 0 4px}
.ac-order-body strong{color:var(--sf-primary)}

/* Outline btn */
.ac-outline{
    padding:9px 14px;border:1px solid var(--sf-primary);
    border-radius:8px;background:transparent;
    color:var(--sf-primary);cursor:pointer;
    font-size:13px;text-decoration:none;
    transition:.18s;white-space:nowrap;
}
.ac-outline:hover{background:var(--sf-primary);color:#fff}

/* Empty state */
.ac-empty{text-align:center;padding:44px 15px;color:var(--sf-muted)}
.ac-empty span{display:block;font-size:44px;margin-bottom:12px}

/* Forms */
.ac-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.ac-field.full{grid-column:1/-1}
.ac-field label{display:block;font-size:13px;font-weight:500;margin-bottom:6px}
.ac-field input{
    width:100%;height:46px;padding:0 12px;
    border:1.5px solid var(--sf-border);border-radius:9px;
    background:var(--sf-surface-2,var(--sf-bg));color:var(--sf-text);
    font-size:14px;outline:0;transition:.15s;
}
.ac-field input:focus{border-color:var(--sf-primary)}
.ac-save{
    padding:12px 26px;border:0;border-radius:9px;
    background:var(--sf-primary);color:#fff;cursor:pointer;
    font-size:14px;font-weight:600;transition:.2s;
}
.ac-save:hover{opacity:.88}

/* Address */
.ac-address{display:flex;justify-content:space-between;gap:14px;line-height:1.85}
.ac-address p{color:var(--sf-muted);font-size:14px;margin:4px 0 0}

/* Notice */
.ac-notice{
    margin:12px 0;padding:11px 14px;
    background:color-mix(in srgb,var(--sf-primary) 10%,transparent);
    color:var(--sf-primary);border-radius:9px;font-size:13px;line-height:1.6;
}
.ac-notice.ok{
    background:color-mix(in srgb,#14804a 12%,transparent);
    color:#14804a;
}

/* Responsive */
@media(max-width:860px){
    .ac-wrap{grid-template-columns:1fr}
    .ac-sidebar{
        position:static;
        display:flex;overflow-x:auto;
        gap:0;padding:8px;
    }
    .ac-nav-btn{white-space:nowrap;width:auto}
    .ac-nav-btn.logout{border-top:0;border-inline-start:1px solid var(--sf-border);border-radius:0;margin:2px}
    .ac-nav-btn.logout:hover{border-inline-start-color:transparent;border-radius:9px}
    .ac-stats,.ac-quick{grid-template-columns:1fr 1fr}
    .ac-hero-row{flex-direction:column;text-align:center}
    .ac-points{width:100%;text-align:center}
}
@media(max-width:560px){
    .ac-stats,.ac-quick,.ac-form-grid{grid-template-columns:1fr}
    .ac-field.full{grid-column:auto}
    .ac-order-body{flex-direction:column;align-items:flex-start}
    .ac-address{flex-direction:column}
}
</style>

{{-- ─── Account Hero ─────────────────────────── --}}
<section class="ac-hero" aria-label="معلومات الحساب">
    <div class="ac-hero-row">
        <div class="ac-welcome">
            <small>حسابي</small>
            <h1>مرحبًا، {{ optional(auth()->user())->name ?? 'عميلتنا الجميلة' }}</h1>
            <p>من هنا يمكنك إدارة طلباتك وحسابك ومفضّلتك.</p>
        </div>
        <div class="ac-points">
            <span>نقاط لمسة</span>
            <strong>{{ $points ?? 0 }}</strong>
            <small>اجمعي النقاط واستبدليها بخصومات</small>
        </div>
    </div>
</section>

{{-- ─── Main Layout ──────────────────────────── --}}
<div class="ac-wrap">

    {{-- Sidebar --}}
    <aside class="ac-sidebar" role="navigation" aria-label="قائمة الحساب">
        <button class="ac-nav-btn active" data-page="dashboard">⌂ نظرة عامة</button>
        <button class="ac-nav-btn" data-page="orders">▣ طلباتي</button>
        <button class="ac-nav-btn" data-page="tracking">⌖ تتبع الطلب</button>
        <button class="ac-nav-btn" data-page="wishlist">♡ المفضلة</button>
        <button class="ac-nav-btn" data-page="addresses">📍 العناوين</button>
        <button class="ac-nav-btn" data-page="profile">⚙ بيانات الحساب</button>
        <form class="ac-logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="ac-nav-btn logout" type="submit">↪ تسجيل الخروج</button>
        </form>
    </aside>

    {{-- Content --}}
    <div class="ac-content">

        {{-- Dashboard --}}
        <section class="ac-section active" id="dashboard" role="tabpanel">
            <div class="ac-section-title">
                <div><h2>نظرة عامة</h2><p>ملخص نشاط حسابك</p></div>
            </div>
            <div class="ac-stats">
                <div class="ac-card ac-stat">
                    <div class="ac-stat-icon">📦</div>
                    <strong>{{ $ordersCount ?? 0 }}</strong>
                    <span>إجمالي الطلبات</span>
                </div>
                <div class="ac-card ac-stat">
                    <div class="ac-stat-icon">♡</div>
                    <strong>{{ $actualWishlistCount }}</strong>
                    <span>منتجات محفوظة</span>
                </div>
                <div class="ac-card ac-stat">
                    <div class="ac-stat-icon">★</div>
                    <strong>{{ $points ?? 0 }}</strong>
                    <span>نقاط متاحة</span>
                </div>
            </div>
            <div class="ac-card">
                <div class="ac-section-title"><div><h2>وصول سريع</h2></div></div>
                <div class="ac-quick">
                    <a href="#" data-go="orders"><span>📦</span><b>طلباتي</b></a>
                    <a href="#" data-go="tracking"><span>⌖</span><b>تتبعي طلبك</b></a>
                    <a href="#" data-go="wishlist"><span>♡</span><b>المفضلة</b></a>
                </div>
            </div>
        </section>

        {{-- Orders --}}
        <section class="ac-section" id="orders" role="tabpanel">
            <div class="ac-section-title">
                <div><h2>طلباتي</h2><p>سجل جميع طلباتك</p></div>
            </div>
            <div class="ac-card">
                @forelse(($orders ?? []) as $order)
                    <div class="ac-order">
                        <div class="ac-order-head">
                            <div>
                                <b>#{{ $order->order_number }}</b>
                                <small>{{ $order->created_at?->format('Y-m-d') }}</small>
                            </div>
                            <span class="ac-order-status">{{ $order->status }}</span>
                        </div>
                        <div class="ac-order-body">
                            <div>
                                <p>إجمالي الطلب</p>
                                <strong>{{ number_format($order->total, 3) }} ر.ع</strong>
                            </div>
                            <button class="ac-outline" type="button">عرض التفاصيل</button>
                        </div>
                    </div>
                @empty
                    <div class="ac-empty"><span>📦</span><p>لا توجد طلبات حتى الآن</p></div>
                @endforelse
            </div>
        </section>

        {{-- Tracking --}}
        <section class="ac-section" id="tracking" role="tabpanel">
            <div class="ac-section-title">
                <div><h2>تتبع الطلب</h2><p>أدخلي رقم الطلب لمعرفة حالته</p></div>
            </div>
            <form class="ac-card" method="POST" action="{{ route('account.track') }}">
                @csrf
                <div class="ac-field" style="max-width:380px">
                    <label>رقم الطلب</label>
                    <input name="order_number" value="{{ old('order_number') }}" placeholder="LA-..." required>
                </div>
                <br>
                <button class="ac-save" type="submit">تتبع</button>

                @if(session('tracking_order'))
                    @php($tracked = session('tracking_order'))
                    <div class="ac-notice" style="margin-top:16px">
                        <b>#{{ $tracked['order_number'] }}</b><br>
                        الحالة: {{ $tracked['status'] }}<br>
                        حالة الدفع: {{ $tracked['payment_status'] }}<br>
                        الإجمالي: {{ number_format((float)$tracked['total'], 3) }} ر.ع
                    </div>
                @endif
                @error('order_number')
                    <div class="ac-notice">{{ $message }}</div>
                @enderror
            </form>
        </section>

        {{-- Wishlist --}}
        <section class="ac-section" id="wishlist" role="tabpanel">
            <div class="ac-section-title">
                <div><h2>المفضلة</h2><p>المنتجات التي أعجبتك</p></div>
                <a class="ac-outline" href="{{ route('account.wishlist.index') }}">فتح المفضلة</a>
            </div>
            <div class="ac-card">
                <div class="ac-stats" style="margin-bottom:0">
                    <div class="ac-stat">
                        <div class="ac-stat-icon">♡</div>
                        <strong>{{ $actualWishlistCount }}</strong>
                        <span>منتجات محفوظة</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Addresses --}}
        <section class="ac-section" id="addresses" role="tabpanel">
            <div class="ac-section-title">
                <div><h2>العناوين</h2><p>إدارة عناوين التوصيل</p></div>
                <a class="ac-outline" href="{{ route('account.addresses.index') }}">+ إدارة العناوين</a>
            </div>

            @if($mainAddress)
                <div class="ac-card ac-address">
                    <div>
                        <b>{{ $mainAddress->label ?: 'العنوان الرئيسي' }}</b>
                        <p>
                            {{ $mainAddress->governorate }}، {{ $mainAddress->wilayat }}
                            @if($mainAddress->area)، {{ $mainAddress->area }}@endif
                            <br>{{ $mainAddress->phone }}
                        </p>
                    </div>
                    <a class="ac-outline" href="{{ route('account.addresses.index') }}">تعديل</a>
                </div>
            @else
                <div class="ac-card ac-empty">
                    <span>📍</span>
                    <p>لم تتم إضافة عنوان بعد</p>
                    <br>
                    <a class="ac-outline" href="{{ route('account.addresses.index') }}">إضافة عنوان</a>
                </div>
            @endif
        </section>

        {{-- Profile --}}
        <section class="ac-section" id="profile" role="tabpanel">
            <div class="ac-section-title">
                <div><h2>بيانات الحساب</h2><p>تعديل معلوماتك الشخصية</p></div>
            </div>

            @if(session('success'))
                <div class="ac-notice ok">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="ac-notice">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            {{-- Profile info form --}}
            <form class="ac-card" method="POST" action="{{ route('account.profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="ac-form-grid">
                    <div class="ac-field">
                        <label>الاسم الكامل</label>
                        <input name="name" value="{{ old('name', optional(auth()->user())->name ?? '') }}" required>
                    </div>
                    <div class="ac-field">
                        <label>رقم الهاتف</label>
                        <input name="phone" type="tel" value="{{ old('phone', optional(auth()->user())->phone ?? '') }}" required>
                    </div>
                    <div class="ac-field full">
                        <label>البريد الإلكتروني</label>
                        <input name="email" type="email" value="{{ old('email', optional(auth()->user())->email ?? '') }}" required>
                    </div>
                </div>
                <br>
                <button class="ac-save" type="submit">حفظ التغييرات</button>
            </form>

            <br>

            {{-- Password form --}}
            <form class="ac-card" method="POST" action="{{ route('account.password.update') }}">
                @csrf
                @method('PATCH')
                <h3 style="margin:0 0 16px;font-size:16px">تغيير كلمة المرور</h3>
                <div class="ac-form-grid">
                    <div class="ac-field full">
                        <label>كلمة المرور الحالية</label>
                        <input name="current_password" type="password" required>
                    </div>
                    <div class="ac-field">
                        <label>كلمة مرور جديدة</label>
                        <input name="password" type="password" required>
                    </div>
                    <div class="ac-field">
                        <label>تأكيد كلمة المرور</label>
                        <input name="password_confirmation" type="password" required>
                    </div>
                </div>
                <br>
                <button class="ac-save" type="submit">تغيير كلمة المرور</button>
            </form>

            <br>

            {{-- Delete account form --}}
            <form class="ac-card" method="POST" action="{{ route('account.destroy') }}">
                @csrf
                @method('DELETE')
                <h3 style="margin:0 0 10px;font-size:16px;color:var(--sf-primary)">حذف الحساب</h3>
                <p style="font-size:13px;color:var(--sf-muted);line-height:1.75;margin:0 0 16px">
                    سيتم حذف عناوينك ومفضلتك وتقييماتك وبيانات حسابك نهائيًا. تبقى سجلات الطلبات والفواتير دون بيانات شخصية، حسب ما تقتضيه الأنظمة المحاسبية والضريبية.
                </p>
                <div class="ac-form-grid">
                    <div class="ac-field full">
                        <label>كلمة المرور الحالية</label>
                        <input name="current_password" type="password" required>
                    </div>
                </div>
                <label style="display:flex;gap:8px;align-items:center;margin:12px 0;font-size:13px;cursor:pointer">
                    <input type="checkbox" name="confirm_deletion" value="1" required style="accent-color:var(--sf-primary)">
                    أفهم أن الحذف نهائي ولا يمكن التراجع عنه
                </label>
                <button class="ac-save" type="submit" style="background:#a23737">حذف حسابي نهائيًا</button>
            </form>
        </section>

    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    // Tab switching
    const navBtns = document.querySelectorAll('.ac-nav-btn[data-page]');
    const sections = document.querySelectorAll('.ac-section');

    function showPage(id){
        navBtns.forEach(b => b.classList.toggle('active', b.dataset.page === id));
        sections.forEach(s => s.classList.toggle('active', s.id === id));
    }

    navBtns.forEach(btn => btn.addEventListener('click', () => showPage(btn.dataset.page)));

    document.querySelectorAll('[data-go]').forEach(a => {
        a.addEventListener('click', e => { e.preventDefault(); showPage(a.dataset.go); });
    });

    // If there are errors, show profile tab
    @if($errors->any())
        showPage('profile');
    @endif
})();
</script>
@endpush
