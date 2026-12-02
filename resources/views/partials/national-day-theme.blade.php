@if(config('storefront.storefront.national_day_enabled', true))
<script>try{localStorage.setItem('siteTheme','oman')}catch(e){}document.documentElement.setAttribute('data-theme','oman');</script>
<style id="national-day-theme">
/* اليوم الوطني العُماني 56: الأبيض والأحمر العُماني والأخضر على كل صفحات المتجر */
html:root,html body,html body.dark,html body.light,html.dark body{--red:#c8102e;--red-dark:#a30d25;--green:#00843d;--orange:#c8102e;--bg:#ffffff;--card:#ffffff;--text:#00843d;--muted:#2e9a63;--border:#00843d;--shadow:none;--sf-bg:#fff;--sf-surface:#fff;--sf-surface-2:#fff;--sf-text:#00843d;--sf-muted:#2e9a63;--sf-border:#00843d;--sf-primary:#c8102e;--sf-primary-text:#fff;color-scheme:light}
html body{background:#fff!important;color:#00843d!important}
html body header,html body footer{background:#fff!important;color:#00843d!important;border-color:#00843d!important}
html body h1,html body h2{color:#c8102e}
html body input,html body select,html body textarea{background:#fff!important;color:#00843d!important;border-color:#00843d!important}
html body .price,html body .total,html body .sale{color:#c8102e!important}
html body [data-theme-toggle]{display:none!important}
html body .la-tool,html body .la-theme,html body .la-language,html body .la-currency__summary,html body .la-cart{background:#fff!important;color:#00843d!important;border:2px solid #00843d!important;box-shadow:none!important}
html body .la-login,html body .sf-button--primary{background:#c8102e!important;color:#fff!important;border:2px solid #c8102e!important;box-shadow:none!important}
html body .sf-mobile-bottom{background:#fff!important;border-top:3px solid #00843d!important;box-shadow:none!important}
html body .sf-mobile-bottom a,html body .sf-mobile-bottom button,html body .sf-mobile-bottom small,html body .sf-mobile-bottom span{color:#00843d!important}
html body .sf-whatsapp{background:#00843d!important;color:#fff!important;box-shadow:none!important}
html body .store-sections .fixed-category-card{background:#fff!important;border:2px solid #00843d!important;color:#00843d!important;box-shadow:none!important}
html body .store-sections .fixed-content h3{color:#c8102e!important}
html body .store-sections .fixed-content p{color:#00843d!important}
html body .store-sections .fixed-btn{background:#c8102e!important;color:#fff!important}
html::before{content:"";position:fixed;top:0;left:0;right:0;height:5px;z-index:99999;pointer-events:none;background:linear-gradient(90deg,#fff 0 33.3%,#c8102e 33.3% 66.6%,#00843d 66.6% 100%)}
</style>
@endif
