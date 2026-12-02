<footer class="site-legal-footer" style="border-top:1px solid #e3e5e8;padding:28px 16px;text-align:center;font-size:14px;line-height:2;background:#fff;color:#444">
    <nav style="display:flex;flex-wrap:wrap;justify-content:center;gap:14px;margin-bottom:10px">
        <a href="{{ route('shipping') }}">الشحن والتوصيل</a>
        <a href="{{ route('returns') }}">الإرجاع والاستبدال</a>
        <a href="{{ route('privacy') }}">سياسة الخصوصية</a>
        <a href="{{ route('terms') }}">شروط الاستخدام</a>
        <a href="{{ route('cookies') }}">سياسة الكوكيز</a>
        <a href="{{ route('contact') }}">تواصل معنا</a>
    </nav>
    <div>{{ config('storefront.legal.business_name') }}</div>
    @if(config('storefront.legal.commercial_registration'))
        <div>السجل التجاري: {{ config('storefront.legal.commercial_registration') }}</div>
    @endif
    @if(config('storefront.legal.license_number'))
        <div>رقم الترخيص: {{ config('storefront.legal.license_number') }}</div>
    @endif
</footer>

<div id="cookie-banner" hidden role="dialog" aria-labelledby="cookie-banner-text" style="position:fixed;left:12px;right:12px;bottom:12px;z-index:9999;max-width:620px;margin:auto;background:#171717;color:#fff;border-radius:14px;padding:16px 18px;box-shadow:0 8px 28px rgba(0,0,0,.25);font-size:14px;line-height:1.9">
    <p id="cookie-banner-text" style="margin:0 0 10px">نستخدم كوكيز ضرورية لتشغيل الموقع وحفظ تفضيلاتك، ولا نستخدم كوكيز تتبع أو إعلانات حاليًا. <a href="{{ route('cookies') }}" style="color:#ff8a8a;text-decoration:underline">تفاصيل أكثر</a></p>
    <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap">
        <button type="button" data-cookie-reject style="background:transparent;color:#fff;border:1px solid #fff;border-radius:10px;padding:8px 14px;cursor:pointer">رفض غير الضروري</button>
        <button type="button" data-cookie-accept style="background:#e21b23;color:#fff;border:0;border-radius:10px;padding:8px 14px;cursor:pointer">موافق</button>
    </div>
</div>

<script>
(function () {
    var KEY = 'cookieConsent';
    var banner = document.getElementById('cookie-banner');
    if (!banner) return;

    function save(value) {
        try { localStorage.setItem(KEY, value); } catch (e) {}
        banner.hidden = true;
        window.dispatchEvent(new CustomEvent('cookie-consent:changed', { detail: { consent: value } }));
    }

    var stored = null;
    try { stored = localStorage.getItem(KEY); } catch (e) {}
    if (!stored) banner.hidden = false;

    banner.querySelector('[data-cookie-accept]').addEventListener('click', function () { save('accepted'); });
    banner.querySelector('[data-cookie-reject]').addEventListener('click', function () { save('rejected'); });
})();
</script>
