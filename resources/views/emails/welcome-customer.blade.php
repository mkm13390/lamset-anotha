<!doctype html>
<html lang="ar" dir="rtl">
<body style="font-family:Tahoma,Arial,sans-serif;background:#f6f6f6;padding:20px;direction:rtl;text-align:right">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;padding:22px">
    <h2 style="margin:0 0 10px">أهلًا {{ $user->name }} 🌸</h2>
    <p style="margin:0 0 14px;line-height:1.8">تم إنشاء حسابك في {{ $brand }}. يمكنك الآن متابعة طلباتك وحفظ مفضلتك وإتمام الشراء بسرعة.</p>
    <p style="margin:14px 0 0">
        <a href="{{ url('/products') }}" style="background:#e11d2e;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">تصفحي المنتجات</a>
    </p>
</div>
</body>
</html>
