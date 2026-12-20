<!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="robots" content="noindex, follow"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>استعادة كلمة المرور | لمسة أنوثة</title><style>
*{box-sizing:border-box}body{margin:0;font-family:Tahoma,Arial,sans-serif;background:#f5f6f8;color:#20242c}.wrap{min-height:100vh;display:grid;place-items:center;padding:20px}.card{width:min(470px,100%);background:#fff;border:1px solid #e2e5ea;border-radius:18px;padding:25px;box-shadow:0 18px 55px rgba(0,0,0,.08)}h1{margin-top:0}.muted{color:#6b7280;line-height:1.8}.field{margin:18px 0}.field label{display:block;font-weight:700;margin-bottom:7px}.field input{width:100%;height:47px;border:1px solid #d8dde5;border-radius:10px;padding:0 12px;font:inherit}.btn{width:100%;height:48px;border:0;border-radius:10px;background:#e21b23;color:#fff;font:inherit;font-weight:700;cursor:pointer}.back{display:block;text-align:center;margin-top:16px;color:#555;text-decoration:none}.notice{padding:11px;border-radius:9px;margin:12px 0}.ok{background:#ecfdf5;color:#166534}.err{background:#fef2f2;color:#991b1b}
</style>@include('partials.national-day-theme')
</head><body><main class="wrap"><section class="card"><h1>استعادة كلمة المرور</h1><p class="muted">أدخلي بريد الحساب وسنرسل رابطًا آمنًا لاختيار كلمة مرور جديدة.</p>
@if(session('status'))<div class="notice ok">{{ session('status') }}</div>@endif
@error('email')<div class="notice err">{{ $message }}</div>@enderror
<form method="post" action="{{ route('password.email') }}">@csrf<div class="field"><label>البريد الإلكتروني</label><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></div><button class="btn">إرسال رابط الاستعادة</button></form>
<a class="back" href="{{ route('login') }}">العودة إلى تسجيل الدخول</a></section></main></body></html>
