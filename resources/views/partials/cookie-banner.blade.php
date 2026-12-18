{{-- بانر الموافقة على الكوكيز: الضرورية لا تحتاج موافقة، وأي كوكيز تتبع مستقبلًا تُربط بخيار "موافق" --}}
<div id="cookie-banner" hidden role="dialog" aria-labelledby="cookie-banner-text"
     style="position:fixed;left:12px;right:12px;bottom:12px;z-index:9999;max-width:640px;margin:auto;background:#171717;color:#fff;border-radius:14px;padding:16px 18px;box-shadow:0 8px 28px rgba(0,0,0,.25);font-size:14px;line-height:1.9">
    <p id="cookie-banner-text" style="margin:0 0 10px"><span data-i18n-ar="نستخدم كوكيز ضرورية لتشغيل الموقع وحفظ تفضيلاتك، ولا نستخدم كوكيز تتبع أو إعلانات حاليًا." data-i18n-en="We use essential cookies to run the site and save your preferences. We do not currently use tracking or advertising cookies.">نستخدم كوكيز ضرورية لتشغيل الموقع وحفظ تفضيلاتك، ولا نستخدم كوكيز تتبع أو إعلانات حاليًا.</span>
        <a href="{{ route('cookies') }}" style="color:#ff8a8a;text-decoration:underline" data-i18n-ar="تفاصيل أكثر" data-i18n-en="More details">تفاصيل أكثر</a></p>
    <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap">
        <button type="button" data-cookie-reject style="background:transparent;color:#fff;border:1px solid #fff;border-radius:10px;padding:8px 14px;cursor:pointer" data-i18n-ar="رفض غير الضروري" data-i18n-en="Reject non-essential">رفض غير الضروري</button>
        <button type="button" data-cookie-accept style="background:#e21b23;color:#fff;border:0;border-radius:10px;padding:8px 14px;cursor:pointer" data-i18n-ar="موافق" data-i18n-en="Accept">موافق</button>
    </div>
</div>
<script>
(function () {
    var KEY = 'cookieConsent';
    var banner = document.getElementById('cookie-banner');
    // البانر يُحمّل بعد تشغيل storefront.js فيتجاوزه مترجم اللغة: نطبق الإنجليزية يدوياً هنا
    try {
        if ((localStorage.getItem('siteLanguage') || document.documentElement.lang) === 'en' && banner) {
            banner.querySelectorAll('[data-i18n-en]').forEach(function (el) { el.textContent = el.getAttribute('data-i18n-en'); });
        }
    } catch (e) {}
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
