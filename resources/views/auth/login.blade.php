<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>تسجيل الدخول | لمسة أنوثة</title>
<link rel="icon" href="{{ asset('images/logo.jpeg') }}">

<style>
*{box-sizing:border-box;margin:0;padding:0}:root{--red:#e21b23;--bg:#f6f6f6;--card:#fff;--text:#171717;--muted:#777;--border:#e3e3e3;--shadow:0 18px 55px rgba(0,0,0,.1)}body.dark{--bg:#0f0f0f;--card:#191919;--text:#f6f6f6;--muted:#aaa;--border:#303030;--shadow:0 20px 60px rgba(0,0,0,.4)}body{font-family:Arial,"Segoe UI",sans-serif;background:var(--bg);color:var(--text);transition:.25s}a{color:inherit;text-decoration:none}button,input{font:inherit}.container{width:min(1180px,92%);margin:auto}
header{background:var(--card);border-bottom:1px solid var(--border)}.header-row{min-height:105px;display:flex;align-items:center;justify-content:space-between;gap:18px}.logo{width:225px;height:90px}.logo img{width:100%;height:100%;object-fit:contain}.back{font-size:14px;color:var(--muted)}.back:hover{color:var(--red)}.tools{display:flex;gap:8px}.tool{height:40px;padding:0 12px;border:1px solid var(--border);border-radius:9px;background:var(--card);color:var(--text);cursor:pointer}
main{min-height:calc(100vh - 105px);display:grid;grid-template-columns:1fr 1fr}.visual{position:relative;display:flex;align-items:center;padding:8%;overflow:hidden;background:linear-gradient(145deg,#070707,#321014);color:#fff}.visual:before,.visual:after{content:"";position:absolute;border-radius:50%;background:var(--red);filter:blur(2px);opacity:.18}.visual:before{width:420px;height:420px;top:-180px;left:-150px}.visual:after{width:300px;height:300px;bottom:-140px;right:-100px}.visual-content{position:relative;z-index:1;max-width:520px}.eyebrow{color:#ff8589;font-size:14px}.visual h1{font-size:clamp(42px,6vw,72px);line-height:1.15;margin:15px 0 20px}.visual h1 span{color:var(--red)}.visual p{color:#ccc;line-height:1.9}.benefits{display:grid;gap:12px;margin-top:30px}.benefit{display:flex;gap:11px;align-items:center;color:#eee}.check{width:25px;height:25px;display:grid;place-items:center;border-radius:50%;background:var(--red);font-size:12px}
.form-side{display:flex;align-items:center;justify-content:center;padding:45px 5%}.box{width:min(470px,100%);background:var(--card);border:1px solid var(--border);border-radius:18px;padding:28px;box-shadow:var(--shadow)}.tabs{display:grid;grid-template-columns:1fr 1fr;background:var(--bg);border-radius:10px;padding:4px;margin-bottom:25px}.tab{height:43px;border:0;border-radius:8px;background:transparent;color:var(--muted);cursor:pointer}.tab.active{background:var(--card);color:var(--red);box-shadow:0 3px 12px rgba(0,0,0,.08);font-weight:bold}.intro h2{font-size:25px;margin-bottom:7px}.intro p{color:var(--muted);font-size:13px;margin-bottom:22px}.form{display:none}.form.active{display:block}.field{margin-bottom:15px}.field label{display:block;font-size:13px;margin-bottom:7px}.input-wrap{position:relative}.field input{width:100%;height:47px;border:1px solid var(--border);border-radius:9px;background:var(--bg);color:var(--text);padding:0 13px;outline:0}.field input:focus{border-color:var(--red)}.eye{position:absolute;inset-inline-end:8px;top:7px;width:34px;height:33px;border:0;background:transparent;cursor:pointer;color:var(--muted)}.row{display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:12px;margin:2px 0 18px}.remember{display:flex;gap:7px;align-items:center;color:var(--muted)}.remember input{accent-color:var(--red)}.forgot{color:var(--red)}.submit{width:100%;height:48px;border:0;border-radius:9px;background:var(--red);color:#fff;font-weight:bold;cursor:pointer}.submit:hover{background:#b91017}.divider{display:flex;align-items:center;gap:12px;color:var(--muted);font-size:12px;margin:21px 0}.divider:before,.divider:after{content:"";height:1px;background:var(--border);flex:1}.socials{display:grid;grid-template-columns:1fr 1fr;gap:10px}.social{height:46px;border:1px solid var(--border);border-radius:9px;background:var(--card);color:var(--text);cursor:pointer;font-weight:bold;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:8px}.social:hover{border-color:var(--red)}.google{color:#4285f4}.facebook{color:#1877f2}.terms{font-size:11px;color:var(--muted);line-height:1.7;text-align:center;margin-top:17px}.terms a{color:var(--red)}.notice{margin-top:14px;padding:11px;border-radius:8px;font-size:12px;line-height:1.6}.notice.error{background:rgba(226,27,35,.1);color:var(--red)}.notice.success{background:rgba(22,131,75,.12);color:#16834b}
@media(max-width:880px){main{grid-template-columns:1fr}.visual{min-height:330px;text-align:center;justify-content:center}.benefits{display:none}.form-side{padding:30px 4%}}@media(max-width:560px){.header-row{flex-wrap:wrap;padding:8px 0}.logo{width:200px;height:80px}.back{order:3;width:100%;text-align:center;padding-bottom:9px}.box{padding:20px}.socials{grid-template-columns:1fr}.visual h1{font-size:40px}}
/* Social sign-in buttons: icon-led layout matching the requested design. */
.socials{grid-template-columns:1fr!important;gap:10px}.social{position:relative;height:52px;border-radius:12px;transition:.2s}.social:hover{transform:translateY(-1px);box-shadow:0 5px 16px rgba(0,0,0,.1)}.social__icon{position:absolute;inset-inline-end:13px;width:28px;height:28px;display:grid;place-items:center;font:bold 18px Arial;direction:ltr}.social__label{padding-inline:40px}.email-social .social__icon{color:var(--muted)}
</style>
@include('partials.national-day-theme')
</head>

<body>

<header>
<div class="container header-row">
    <a class="logo" href="{{ url('/') }}">
        <img src="{{ asset('images/logo.jpeg') }}" alt="لمسة أنوثة">
    </a>

    <a class="back" href="{{ url('/') }}" data-t="back">← العودة إلى المتجر</a>

    <div class="tools">
        <button class="tool" id="theme" type="button">☾</button>
        <button class="tool" id="language" type="button">English</button>
    </div>
</div>
</header>

<main>

<section class="visual">
<div class="visual-content">
    <span class="eyebrow" data-t="eyebrow">مرحبًا بكِ في عالم الأناقة</span>
    <h1><span data-t="touch">لمسة</span> <span data-t="femininity">أنوثة</span></h1>
    <p data-t="visualText">أنشئي حسابك للاستمتاع بتجربة تسوق أسهل، وحفظ منتجاتك المفضلة، ومتابعة طلباتك في أي وقت.</p>

    <div class="benefits">
        <div class="benefit"><span class="check">✓</span><span data-t="b1">متابعة حالة الطلب بسهولة</span></div>
        <div class="benefit"><span class="check">✓</span><span data-t="b2">حفظ المنتجات في المفضلة</span></div>
        <div class="benefit"><span class="check">✓</span><span data-t="b3">الاستفادة من نقاط لمسة والعروض</span></div>
    </div>
</div>
</section>

<section class="form-side">
<div class="box">

    <div class="tabs">
        <button class="tab {{ old('_form', 'login') === 'login' ? 'active' : '' }}" data-show="login" data-t="login" type="button">تسجيل الدخول</button>
        <button class="tab {{ old('_form') === 'register' ? 'active' : '' }}" data-show="register" data-t="register" type="button">إنشاء حساب</button>
    </div>

    @if(session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif

    <form
        class="form {{ old('_form', 'login') === 'login' ? 'active' : '' }}"
        id="login"
        method="POST"
        action="{{ url('/login') }}"
    >
        @csrf
        <input type="hidden" name="_form" value="login">

        <div class="intro">
            <h2 data-t="welcome">أهلًا بعودتكِ</h2>
            <p data-t="loginIntro">أدخلي بياناتك للوصول إلى حسابك.</p>
        </div>

        <div class="field">
            <label data-t="emailPhone">البريد الإلكتروني أو رقم الهاتف</label>
            <input
                type="text"
                name="login"
                value="{{ old('_form') === 'register' ? '' : old('login') }}"
                autocomplete="username"
                required
            >
        </div>

        <div class="field">
            <label data-t="password">كلمة المرور</label>
            <div class="input-wrap">
                <input
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >
                <button class="eye" type="button">👁</button>
            </div>
        </div>

        <div class="row">
            <label class="remember">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span data-t="remember">تذكريني</span>
            </label>

            <a class="forgot" href="{{ route('password.request') }}" data-t="forgot">نسيت كلمة المرور؟</a>
        </div>

        <button class="submit" type="submit" data-t="login">تسجيل الدخول</button>

        @if(old('_form', 'login') === 'login' && $errors->any())
            <div class="notice error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(config('social.google.enabled') || config('social.facebook.enabled'))
            <div class="divider" data-t="or">أو المتابعة عبر</div>
            <div class="socials">
                @if(config('social.google.enabled'))<a class="social google" href="{{ route('social.redirect', ['provider' => 'google']) }}" aria-label="Google"><span class="social__icon">G</span><span class="social__label">المتابعة من خلال Google</span></a>@endif
                @if(config('social.facebook.enabled'))<a class="social facebook" href="{{ route('social.redirect', ['provider' => 'facebook']) }}" aria-label="Facebook"><span class="social__icon">f</span><span class="social__label">المتابعة من خلال فيسبوك</span></a>@endif
                <button class="social email-social" type="button" data-email-login><span class="social__icon">✉</span><span class="social__label">المتابعة باستخدام البريد الإلكتروني</span></button>
            </div>
        @endif
    </form>

    <form
        class="form {{ old('_form') === 'register' ? 'active' : '' }}"
        id="register"
        method="POST"
        action="{{ url('/register') }}"
    >
        @csrf
        <input type="hidden" name="_form" value="register">

        <div class="intro">
            <h2 data-t="newAccount">إنشاء حساب جديد</h2>
            <p data-t="registerIntro">أنشئي حسابك خلال ثوانٍ.</p>
        </div>

        <div class="field">
            <label data-t="fullName">الاسم الكامل</label>
            <input type="text" name="name" value="{{ old('_form') === 'register' ? old('name') : '' }}" autocomplete="name" required>
        </div>

        <div class="field">
            <label data-t="phone">رقم الهاتف</label>
            <input type="tel" name="phone" inputmode="numeric" placeholder="9XXXXXXX" value="{{ old('_form') === 'register' ? old('phone') : '' }}" autocomplete="tel" required>
        </div>

        <div class="field">
            <label data-t="email">البريد الإلكتروني</label>
            <input type="email" name="email" placeholder="name@example.com" value="{{ old('_form') === 'register' ? old('email') : '' }}" autocomplete="email" required>
        </div>

        <div class="field">
            <label data-t="password">كلمة المرور</label>
            <div class="input-wrap">
                <input type="password" name="password" minlength="8" autocomplete="new-password" required>
                <button class="eye" type="button">👁</button>
            </div>
        </div>

        <div class="field">
            <label data-t="confirmPassword">تأكيد كلمة المرور</label>
            <div class="input-wrap">
                <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
                <button class="eye" type="button">👁</button>
            </div>
        </div>

        <label class="consent-check" style="display:flex;gap:8px;align-items:flex-start;margin:10px 0;font-size:13px;line-height:1.8">
            <input type="checkbox" name="accept_guardian_or_adult" value="1" required>
            <span>أؤكد أنني 18 سنة فأكثر، أو أن ولي أمري يعلم بتسجيلي ويوافق عليه</span>
        </label>
        <label class="consent-check" style="display:flex;gap:8px;align-items:flex-start;margin:10px 0;font-size:13px;line-height:1.8">
            <input type="checkbox" name="accept_terms" value="1" required>
            <span>أوافق على <a href="{{ route('terms') }}" target="_blank">الشروط والأحكام</a> و<a href="{{ route('privacy') }}" target="_blank">سياسة الخصوصية</a></span>
        </label>

        <button class="submit" type="submit" data-t="create">إنشاء الحساب</button>

        @if(old('_form') === 'register' && $errors->any())
            <div class="notice error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(config('social.google.enabled') || config('social.facebook.enabled'))
            <div class="divider" data-t="orRegister">أو التسجيل عبر</div>
            <div class="socials">
                @if(config('social.google.enabled'))<a class="social google" href="{{ route('social.redirect', ['provider' => 'google']) }}" aria-label="Google"><span class="social__icon">G</span><span class="social__label">التسجيل من خلال Google</span></a>@endif
                @if(config('social.facebook.enabled'))<a class="social facebook" href="{{ route('social.redirect', ['provider' => 'facebook']) }}" aria-label="Facebook"><span class="social__icon">f</span><span class="social__label">التسجيل من خلال فيسبوك</span></a>@endif
                <button class="social email-social" type="button" data-email-login><span class="social__icon">✉</span><span class="social__label">التسجيل باستخدام البريد الإلكتروني</span></button>
            </div>
        @endif

        <p class="terms">بإنشاء الحساب، أنتِ توافقين على <a href="{{ route('terms') }}" target="_blank">الشروط والأحكام</a> و<a href="{{ route('privacy') }}" target="_blank">سياسة الخصوصية</a>.</p>
    </form>

</div>
</section>

</main>

<script>
const q=s=>document.querySelector(s),qa=s=>[...document.querySelectorAll(s)];
let lang=localStorage.siteLanguage||'ar',theme=localStorage.siteTheme||'light';

const tr={
ar:{
back:'← العودة إلى المتجر',eyebrow:'مرحبًا بكِ في عالم الأناقة',touch:'لمسة',femininity:'أنوثة',
visualText:'أنشئي حسابك للاستمتاع بتجربة تسوق أسهل، وحفظ منتجاتك المفضلة، ومتابعة طلباتك في أي وقت.',
b1:'متابعة حالة الطلب بسهولة',b2:'حفظ المنتجات في المفضلة',b3:'الاستفادة من نقاط لمسة والعروض',
login:'تسجيل الدخول',register:'إنشاء حساب',welcome:'أهلًا بعودتكِ',loginIntro:'أدخلي بياناتك للوصول إلى حسابك.',
emailPhone:'البريد الإلكتروني أو رقم الهاتف',password:'كلمة المرور',remember:'تذكريني',forgot:'نسيت كلمة المرور؟',
or:'أو المتابعة عبر',newAccount:'إنشاء حساب جديد',registerIntro:'أنشئي حسابك خلال ثوانٍ.',fullName:'الاسم الكامل',
phone:'رقم الهاتف',email:'البريد الإلكتروني',confirmPassword:'تأكيد كلمة المرور',create:'إنشاء الحساب',
orRegister:'أو التسجيل عبر',terms:'بإنشاء الحساب، أنتِ توافقين على الشروط وسياسة الخصوصية.',
provider:'تسجيل الدخول الخارجي متاح عبر Google وFacebook.'
},
en:{
back:'← Back to store',eyebrow:'Welcome to the world of elegance',touch:'Lamset',femininity:'Anotha',
visualText:'Create an account for easier shopping, saved favorites and order tracking anytime.',
b1:'Track your order easily',b2:'Save products to favorites',b3:'Enjoy Lamset points and offers',
login:'Sign in',register:'Create account',welcome:'Welcome back',loginIntro:'Enter your details to access your account.',
emailPhone:'Email or phone number',password:'Password',remember:'Remember me',forgot:'Forgot password?',
or:'Or continue with',newAccount:'Create a new account',registerIntro:'Create your account in seconds.',fullName:'Full name',
phone:'Phone number',email:'Email address',confirmPassword:'Confirm password',create:'Create account',
orRegister:'Or register with',terms:'By creating an account, you agree to our terms and privacy policy.',
provider:'External sign-in is available with Google and Facebook.'
}
};

function applyTheme(){
    document.body.classList.toggle('dark',theme==='dark');
    q('#theme').textContent=theme==='dark'?'☀':'☾';
}

function applyLang(){
    document.documentElement.lang=lang;
    document.documentElement.dir=lang==='ar'?'rtl':'ltr';
    q('#language').textContent=lang==='ar'?'English':'العربية';

    qa('[data-t]').forEach(e=>{
        let v=tr[lang][e.dataset.t];
        if(v)e.textContent=v;
    });
}

q('#theme').onclick=()=>{
    theme=theme==='dark'?'light':'dark';
    localStorage.siteTheme=theme;
    applyTheme();
};

q('#language').onclick=()=>{
    lang=lang==='ar'?'en':'ar';
    localStorage.siteLanguage=lang;
    applyLang();
};

qa('.tab').forEach(b=>b.onclick=()=>{
    qa('.tab,.form').forEach(x=>x.classList.remove('active'));
    b.classList.add('active');
    q('#'+b.dataset.show).classList.add('active');
});

qa('.eye').forEach(b=>b.onclick=()=>{
    let i=b.previousElementSibling;
    i.type=i.type==='password'?'text':'password';
});

qa('[data-email-login]').forEach(b=>b.onclick=()=>{
    qa('.tab,.form').forEach(x=>x.classList.remove('active'));
    q('[data-show="login"]').classList.add('active');
    q('#login').classList.add('active');
    const input=q('#login input[name="login"]');
    if(input){input.focus();input.scrollIntoView({behavior:'smooth',block:'center'});}
});


applyTheme();
applyLang();
</script>

</body>
</html>
