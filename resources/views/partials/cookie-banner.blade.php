{{-- بانر الموافقة على الكوكيز: الضرورية لا تحتاج موافقة، وأي كوكيز تتبع مستقبلًا تُربط بخيار "موافق" --}}
<div id="cookie-banner" hidden role="dialog" aria-labelledby="cookie-banner-text"
     style="position:fixed;left:12px;right:12px;bottom:12px;z-index:9999;max-width:640px;margin:auto;background:#171717;color:#fff;border-radius:14px;padding:16px 18px;box-shadow:0 8px 28px rgba(0,0,0,.25);font-size:14px;line-height:1.9">
    <p id="cookie-banner-text" style="margin:0 0 10px">نستخدم كوكيز ضرورية لتشغيل الموقع وحفظ تفضيلاتك، ولا نستخدم كوكيز تتبع أو إعلانات حاليًا.
        <a href="{{ route('cookies') }}" style="color:#ff8a8a;text-decoration:underline">تفاصيل أكثر</a></p>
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
