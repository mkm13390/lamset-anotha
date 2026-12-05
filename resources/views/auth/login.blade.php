@extends('layouts.store')

@section('title', 'تسجيل الدخول | لمسة أنوثة')
@section('meta_description', 'سجّلي الدخول إلى حسابك في لمسة أنوثة')

@section('content')
<style>
/* ═══════════════════════════════════
   صفحة تسجيل الدخول — Auth Page
   ═══════════════════════════════════ */
.auth-wrap{
    display:grid;
    grid-template-columns:1fr 1fr;
    min-height:calc(100vh - 160px);
}

/* Visual panel */
.auth-visual{
    position:relative;
    display:flex;
    align-items:center;
    padding:7%;
    overflow:hidden;
    background:linear-gradient(145deg,#070707,#2e0e12);
    color:#fff;
}
.auth-visual::before,.auth-visual::after{
    content:"";
    position:absolute;
    border-radius:50%;
    background:var(--sf-primary);
    filter:blur(80px);
    opacity:.12;
}
.auth-visual::before{width:420px;height:420px;top:-200px;right:-150px}
.auth-visual::after{ width:280px;height:280px;bottom:-130px;left:-80px}
.auth-vis-content{position:relative;z-index:1;max-width:460px}
.auth-eyebrow{color:#ff8b8f;font-size:14px;display:block;margin-bottom:12px}
.auth-vis-title{font-size:clamp(38px,5vw,64px);line-height:1.15;font-weight:800;margin:0 0 16px}
.auth-vis-title span{color:var(--sf-primary)}
.auth-vis-text{color:#ccc;line-height:1.9;font-size:14px;margin-bottom:28px}
.auth-benefits{display:grid;gap:11px}
.auth-benefit{display:flex;gap:11px;align-items:center;color:#eee;font-size:14px}
.auth-check{width:24px;height:24px;min-width:24px;display:grid;place-items:center;border-radius:50%;background:var(--sf-primary);font-size:11px}

/* Form panel */
.auth-form-side{
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px 6%;
    background:var(--sf-bg);
}
.auth-box{
    width:min(460px,100%);
    background:var(--sf-surface);
    border:1px solid var(--sf-border);
    border-radius:18px;
    padding:28px;
    box-shadow:var(--sf-shadow);
}

/* Tabs */
.auth-tabs{
    display:grid;
    grid-template-columns:1fr 1fr;
    background:var(--sf-surface-2,var(--sf-bg));
    border-radius:10px;
    padding:4px;
    margin-bottom:24px;
    gap:4px;
}
.auth-tab{
    height:43px;
    border:0;
    border-radius:8px;
    background:transparent;
    color:var(--sf-muted);
    cursor:pointer;
    font-size:14px;
    transition:.18s;
}
.auth-tab.active{
    background:var(--sf-surface);
    color:var(--sf-primary);
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    font-weight:700;
}

.auth-form{display:none}
.auth-form.active{display:block}

.auth-intro{margin-bottom:20px}
.auth-intro h2{font-size:22px;font-weight:700;margin:0 0 6px}
.auth-intro p{font-size:13px;color:var(--sf-muted)}

/* Fields */
.auth-field{margin-bottom:14px}
.auth-field label{display:block;font-size:13px;font-weight:500;margin-bottom:6px}
.auth-input-wrap{position:relative}
.auth-input{
    width:100%;
    height:46px;
    padding:0 44px 0 14px;
    border:1.5px solid var(--sf-border);
    border-radius:9px;
    background:var(--sf-surface-2,var(--sf-bg));
    color:var(--sf-text);
    font-size:14px;
    outline:0;
    transition:.15s;
}
[dir="ltr"] .auth-input{padding:0 14px 0 44px}
.auth-input:focus{border-color:var(--sf-primary)}
.auth-eye{
    position:absolute;
    inset-inline-end:10px;
    top:50%;
    transform:translateY(-50%);
    width:32px;height:32px;
    border:0;background:transparent;cursor:pointer;
    color:var(--sf-muted);font-size:17px;
    display:flex;align-items:center;justify-content:center;
}

/* Remember / forgot */
.auth-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    font-size:12px;
    margin:4px 0 18px;
}
.auth-remember{display:flex;gap:7px;align-items:center;color:var(--sf-muted)}
.auth-remember input{accent-color:var(--sf-primary)}
.auth-forgot{color:var(--sf-primary);text-decoration:none}
.auth-forgot:hover{opacity:.8}

/* Submit */
.auth-submit{
    width:100%;
    height:48px;
    border:0;
    border-radius:10px;
    background:var(--sf-primary);
    color:#fff;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    transition:.2s;
}
.auth-submit:hover{opacity:.88}

/* Divider */
.auth-divider{
    display:flex;align-items:center;gap:12px;
    color:var(--sf-muted);font-size:12px;margin:20px 0;
}
.auth-divider::before,.auth-divider::after{content:"";height:1px;background:var(--sf-border);flex:1}

/* Social */
.auth-socials{display:grid;gap:9px}
.auth-social{
    position:relative;
    height:50px;
    border:1.5px solid var(--sf-border);
    border-radius:11px;
    background:var(--sf-surface);
    color:var(--sf-text);
    cursor:pointer;
    font-weight:600;
    font-size:14px;
    text-decoration:none;
    display:flex;align-items:center;justify-content:center;gap:10px;
    transition:.18s;
}
.auth-social:hover{border-color:var(--sf-primary);transform:translateY(-1px)}
.auth-social-icon{
    position:absolute;
    inset-inline-end:14px;
    width:28px;height:28px;
    display:grid;place-items:center;
    font:bold 16px Arial;direction:ltr;
}
.auth-social.google .auth-social-icon{color:#4285f4}
.auth-social.facebook .auth-social-icon{color:#1877f2}

/* Notices */
.auth-notice{
    padding:11px 14px;border-radius:9px;font-size:13px;
    margin:10px 0;line-height:1.6;
}
.auth-notice.error{background:color-mix(in srgb,var(--sf-primary) 10%,transparent);color:var(--sf-primary)}
.auth-notice.success{background:color-mix(in srgb,#14804a 12%,transparent);color:#14804a}

/* Terms */
.auth-terms{font-size:11px;color:var(--sf-muted);line-height:1.8;text-align:center;margin-top:14px}
.auth-terms a{color:var(--sf-primary)}

/* Consent */
.auth-consent{display:flex;gap:8px;align-items:flex-start;margin:8px 0;font-size:13px;line-height:1.75}
.auth-consent input{accent-color:var(--sf-primary);margin-top:4px;flex-shrink:0}
.auth-consent a{color:var(--sf-primary)}

@media(max-width:820px){
    .auth-wrap{grid-template-columns:1fr}
    .auth-visual{min-height:220px;text-align:center;justify-content:center;padding:36px 5%}
    .auth-benefits{display:none}
    .auth-vis-title{font-size:36px}
    .auth-form-side{padding:28px 4%}
}
@media(max-width:460px){
    .auth-box{padding:20px 16px}
}
</style>

<div class="auth-wrap">

    {{-- ─── Visual Panel ─────────────────────── --}}
    <section class="auth-visual" aria-hidden="true">
        <div class="auth-vis-content">
            <span class="auth-eyebrow" data-i18n-ar="مرحبًا بكِ في عالم الأناقة" data-i18n-en="Welcome to the world of elegance">مرحبًا بكِ في عالم الأناقة</span>
            <h2 class="auth-vis-title">
                <span data-i18n-ar="لمسة" data-i18n-en="Lamset">لمسة</span>
                <span data-i18n-ar=" أنوثة" data-i18n-en=" Anotha"> أنوثة</span>
            </h2>
            <p class="auth-vis-text" data-i18n-ar="أنشئي حسابك للاستمتاع بتجربة تسوق أسهل، وحفظ منتجاتك المفضلة، ومتابعة طلباتك في أي وقت." data-i18n-en="Create your account for easier shopping, saved favourites and order tracking anytime.">
                أنشئي حسابك للاستمتاع بتجربة تسوق أسهل، وحفظ منتجاتك المفضلة، ومتابعة طلباتك في أي وقت.
            </p>
            <div class="auth-benefits" aria-hidden="true">
                <div class="auth-benefit"><span class="auth-check">✓</span><span data-i18n-ar="متابعة حالة الطلب بسهولة" data-i18n-en="Track your orders easily">متابعة حالة الطلب بسهولة</span></div>
                <div class="auth-benefit"><span class="auth-check">✓</span><span data-i18n-ar="حفظ المنتجات في المفضلة" data-i18n-en="Save products to wishlist">حفظ المنتجات في المفضلة</span></div>
                <div class="auth-benefit"><span class="auth-check">✓</span><span data-i18n-ar="الاستفادة من نقاط لمسة والعروض" data-i18n-en="Enjoy Lamset points and offers">الاستفادة من نقاط لمسة والعروض</span></div>
            </div>
        </div>
    </section>

    {{-- ─── Form Panel ───────────────────────── --}}
    <section class="auth-form-side">
        <div class="auth-box">

            {{-- Tabs --}}
            <div class="auth-tabs" role="tablist">
                <button class="auth-tab {{ old('_form','login') === 'login' ? 'active' : '' }}"
                        data-show="auth-login" role="tab"
                        aria-selected="{{ old('_form','login') === 'login' ? 'true' : 'false' }}"
                        data-i18n-ar="تسجيل الدخول" data-i18n-en="Sign in">تسجيل الدخول</button>
                <button class="auth-tab {{ old('_form') === 'register' ? 'active' : '' }}"
                        data-show="auth-register" role="tab"
                        aria-selected="{{ old('_form') === 'register' ? 'true' : 'false' }}"
                        data-i18n-ar="إنشاء حساب" data-i18n-en="Create account">إنشاء حساب</button>
            </div>

            @if(session('success'))
                <div class="auth-notice success">{{ session('success') }}</div>
            @endif

            {{-- ── Login form ──────────────────── --}}
            <form class="auth-form {{ old('_form','login') === 'login' ? 'active' : '' }}"
                  id="auth-login" method="POST" action="{{ url('/login') }}">
                @csrf
                <input type="hidden" name="_form" value="login">

                <div class="auth-intro">
                    <h2 data-i18n-ar="أهلًا بعودتكِ" data-i18n-en="Welcome back">أهلًا بعودتكِ</h2>
                    <p data-i18n-ar="أدخلي بياناتك للوصول إلى حسابك." data-i18n-en="Enter your details to access your account.">أدخلي بياناتك للوصول إلى حسابك.</p>
                </div>

                <div class="auth-field">
                    <label data-i18n-ar="البريد الإلكتروني أو رقم الهاتف" data-i18n-en="Email or phone">البريد الإلكتروني أو رقم الهاتف</label>
                    <input class="auth-input" type="text" name="login"
                           value="{{ old('_form') === 'register' ? '' : old('login') }}"
                           autocomplete="username" required>
                </div>

                <div class="auth-field">
                    <label data-i18n-ar="كلمة المرور" data-i18n-en="Password">كلمة المرور</label>
                    <div class="auth-input-wrap">
                        <input class="auth-input" type="password" name="password" autocomplete="current-password" required>
                        <button class="auth-eye" type="button" aria-label="إظهار/إخفاء">👁</button>
                    </div>
                </div>

                <div class="auth-row">
                    <label class="auth-remember">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span data-i18n-ar="تذكريني" data-i18n-en="Remember me">تذكريني</span>
                    </label>
                    <a class="auth-forgot" href="{{ route('password.request') }}"
                       data-i18n-ar="نسيت كلمة المرور؟" data-i18n-en="Forgot password?">نسيت كلمة المرور؟</a>
                </div>

                <button class="auth-submit" type="submit" data-i18n-ar="تسجيل الدخول" data-i18n-en="Sign in">تسجيل الدخول</button>

                @if(old('_form','login') === 'login' && $errors->any())
                    <div class="auth-notice error">
                        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                @if(config('social.google.enabled') || config('social.facebook.enabled'))
                    <div class="auth-divider" data-i18n-ar="أو المتابعة عبر" data-i18n-en="Or continue with">أو المتابعة عبر</div>
                    <div class="auth-socials">
                        @if(config('social.google.enabled'))
                            <a class="auth-social google" href="{{ route('social.redirect',['provider'=>'google']) }}">
                                <span class="auth-social-icon">G</span>
                                <span data-i18n-ar="المتابعة من خلال Google" data-i18n-en="Continue with Google">المتابعة من خلال Google</span>
                            </a>
                        @endif
                        @if(config('social.facebook.enabled'))
                            <a class="auth-social facebook" href="{{ route('social.redirect',['provider'=>'facebook']) }}">
                                <span class="auth-social-icon">f</span>
                                <span data-i18n-ar="المتابعة من خلال فيسبوك" data-i18n-en="Continue with Facebook">المتابعة من خلال فيسبوك</span>
                            </a>
                        @endif
                    </div>
                @endif
            </form>

            {{-- ── Register form ───────────────── --}}
            <form class="auth-form {{ old('_form') === 'register' ? 'active' : '' }}"
                  id="auth-register" method="POST" action="{{ url('/register') }}">
                @csrf
                <input type="hidden" name="_form" value="register">

                <div class="auth-intro">
                    <h2 data-i18n-ar="إنشاء حساب جديد" data-i18n-en="Create a new account">إنشاء حساب جديد</h2>
                    <p data-i18n-ar="أنشئي حسابك خلال ثوانٍ." data-i18n-en="Create your account in seconds.">أنشئي حسابك خلال ثوانٍ.</p>
                </div>

                <div class="auth-field">
                    <label data-i18n-ar="الاسم الكامل" data-i18n-en="Full name">الاسم الكامل</label>
                    <input class="auth-input" type="text" name="name"
                           value="{{ old('_form') === 'register' ? old('name') : '' }}"
                           autocomplete="name" required>
                </div>

                <div class="auth-field">
                    <label data-i18n-ar="رقم الهاتف" data-i18n-en="Phone number">رقم الهاتف</label>
                    <input class="auth-input" type="tel" name="phone" inputmode="numeric"
                           placeholder="9XXXXXXX"
                           value="{{ old('_form') === 'register' ? old('phone') : '' }}"
                           autocomplete="tel" required>
                </div>

                <div class="auth-field">
                    <label data-i18n-ar="البريد الإلكتروني" data-i18n-en="Email address">البريد الإلكتروني</label>
                    <input class="auth-input" type="email" name="email"
                           placeholder="name@example.com"
                           value="{{ old('_form') === 'register' ? old('email') : '' }}"
                           autocomplete="email" required>
                </div>

                <div class="auth-field">
                    <label data-i18n-ar="كلمة المرور" data-i18n-en="Password">كلمة المرور</label>
                    <div class="auth-input-wrap">
                        <input class="auth-input" type="password" name="password" minlength="8" autocomplete="new-password" required>
                        <button class="auth-eye" type="button" aria-label="إظهار/إخفاء">👁</button>
                    </div>
                </div>

                <div class="auth-field">
                    <label data-i18n-ar="تأكيد كلمة المرور" data-i18n-en="Confirm password">تأكيد كلمة المرور</label>
                    <div class="auth-input-wrap">
                        <input class="auth-input" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
                        <button class="auth-eye" type="button" aria-label="إظهار/إخفاء">👁</button>
                    </div>
                </div>

                <label class="auth-consent">
                    <input type="checkbox" name="accept_guardian_or_adult" value="1" required>
                    <span>أؤكد أنني 18 سنة فأكثر، أو أن ولي أمري يعلم بتسجيلي ويوافق عليه</span>
                </label>
                <label class="auth-consent">
                    <input type="checkbox" name="accept_terms" value="1" required>
                    <span>أوافق على <a href="{{ route('terms') }}" target="_blank">الشروط والأحكام</a> و<a href="{{ route('privacy') }}" target="_blank">سياسة الخصوصية</a></span>
                </label>

                <button class="auth-submit" type="submit" style="margin-top:14px" data-i18n-ar="إنشاء الحساب" data-i18n-en="Create account">إنشاء الحساب</button>

                @if(old('_form') === 'register' && $errors->any())
                    <div class="auth-notice error">
                        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                @if(config('social.google.enabled') || config('social.facebook.enabled'))
                    <div class="auth-divider" data-i18n-ar="أو التسجيل عبر" data-i18n-en="Or register with">أو التسجيل عبر</div>
                    <div class="auth-socials">
                        @if(config('social.google.enabled'))
                            <a class="auth-social google" href="{{ route('social.redirect',['provider'=>'google']) }}">
                                <span class="auth-social-icon">G</span>
                                <span data-i18n-ar="التسجيل من خلال Google" data-i18n-en="Register with Google">التسجيل من خلال Google</span>
                            </a>
                        @endif
                        @if(config('social.facebook.enabled'))
                            <a class="auth-social facebook" href="{{ route('social.redirect',['provider'=>'facebook']) }}">
                                <span class="auth-social-icon">f</span>
                                <span data-i18n-ar="التسجيل من خلال فيسبوك" data-i18n-en="Register with Facebook">التسجيل من خلال فيسبوك</span>
                            </a>
                        @endif
                    </div>
                @endif

                <p class="auth-terms">بإنشاء الحساب، أنتِ توافقين على <a href="{{ route('terms') }}" target="_blank">الشروط والأحكام</a> و<a href="{{ route('privacy') }}" target="_blank">سياسة الخصوصية</a>.</p>
            </form>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function(){
    // Tab switching
    document.querySelectorAll('.auth-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.auth-tab, .auth-form').forEach(x => {
                x.classList.remove('active');
                if (x.hasAttribute('aria-selected')) x.setAttribute('aria-selected','false');
            });
            btn.classList.add('active');
            btn.setAttribute('aria-selected','true');
            const target = document.getElementById(btn.dataset.show);
            if (target) target.classList.add('active');
        });
    });

    // Password eye toggle
    document.querySelectorAll('.auth-eye').forEach(btn => {
        btn.addEventListener('click', () => {
            const inp = btn.previousElementSibling;
            if (inp) inp.type = inp.type === 'password' ? 'text' : 'password';
        });
    });
})();
</script>
@endpush
