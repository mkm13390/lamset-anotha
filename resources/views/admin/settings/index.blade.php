<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>إعدادات المتجر | لمسة أنوثة</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Tahoma,Arial,sans-serif;background:#f5f6f8;color:#20242c}.wrap{max-width:1250px;margin:auto;padding:24px}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}.top h1{margin:0}.btn,button{display:inline-flex;align-items:center;justify-content:center;border:1px solid #dce0e6;background:#fff;color:#222;padding:10px 14px;border-radius:10px;text-decoration:none;font:inherit;font-weight:700;cursor:pointer}.primary{background:#171717;color:#fff;border-color:#171717}.card{background:#fff;border:1px solid #e2e5ea;border-radius:16px;padding:18px;margin-bottom:16px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.field label{display:block;font-size:13px;font-weight:700;margin-bottom:6px}.field input,.field select{width:100%;border:1px solid #d8dde5;border-radius:10px;padding:10px 11px;font:inherit}.checks{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}.check{border:1px solid #e3e6eb;border-radius:12px;padding:12px}.check label{display:flex;gap:8px;align-items:center;font-weight:700}.links{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}.link{padding:14px;border:1px solid #e2e5ea;border-radius:12px;text-decoration:none;color:#222;background:#fafafa}.link strong{display:block;margin-bottom:4px}.link small{color:#6b7280}.flash{background:#ecfdf5;color:#166534;border-radius:12px;padding:12px 14px;margin-bottom:14px}.errors{background:#fef2f2;color:#991b1b;border-radius:12px;padding:12px 14px;margin-bottom:14px}@media(max-width:800px){.grid,.checks,.links{grid-template-columns:1fr}.wrap{padding:14px}}
</style></head><body><div class="wrap">
<div class="top"><div><h1>إعدادات المتجر</h1><div style="color:#6b7280;margin-top:5px">إعدادات الهوية والواجهة، مع روابط مباشرة لبقية مراكز الإدارة.</div></div><div><a class="btn" href="{{ route('admin.dashboard') }}">لوحة التحكم</a> <a class="btn" href="{{ route('home') }}" target="_blank">عرض المتجر</a></div></div>
@if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
@if($errors->any())<div class="errors">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="post" action="{{ route('admin.settings.update') }}">@csrf @method('PATCH')
<div class="card"><h2>هوية المتجر</h2><div class="grid">
<div class="field"><label>اسم المتجر بالعربية</label><input name="brand[name_ar]" value="{{ old('brand.name_ar',$settings['brand']['name_ar'] ?? 'لمسة أنوثة') }}" required></div>
<div class="field"><label>اسم المتجر بالإنجليزية</label><input name="brand[name_en]" value="{{ old('brand.name_en',$settings['brand']['name_en'] ?? 'Lamset Anotha') }}"></div>
<div class="field"><label>WhatsApp</label><input name="brand[whatsapp]" value="{{ old('brand.whatsapp',$settings['brand']['whatsapp'] ?? '') }}"></div>
<div class="field"><label>Instagram</label><input name="brand[instagram]" value="{{ old('brand.instagram',$settings['brand']['instagram'] ?? '') }}"></div>
<div class="field"><label>Snapchat (رابط كامل)</label><input type="url" name="brand[snapchat]" value="{{ old('brand.snapchat',$settings['brand']['snapchat'] ?? '') }}" placeholder="https://www.snapchat.com/add/..."></div>
<div class="field"><label>Facebook (رابط كامل)</label><input type="url" name="brand[facebook]" value="{{ old('brand.facebook',$settings['brand']['facebook'] ?? '') }}" placeholder="https://www.facebook.com/..."></div>
<div class="field"><label>الاسم التجاري الرسمي</label><input name="legal[business_name]" value="{{ old('legal.business_name',$settings['legal']['business_name'] ?? '') }}"></div>
<div class="field"><label>السجل التجاري</label><input name="legal[commercial_registration]" value="{{ old('legal.commercial_registration',$settings['legal']['commercial_registration'] ?? '') }}"></div>
<div class="field"><label>رقم الترخيص</label><input name="legal[license_number]" value="{{ old('legal.license_number',$settings['legal']['license_number'] ?? '') }}"></div>
</div></div>
<div class="card"><h2>اللغة والواجهة</h2><div class="grid">
<div class="field"><label>اللغة الافتراضية</label><select name="storefront[default_language]"><option value="ar" @selected(old('storefront.default_language',$settings['storefront']['default_language'] ?? 'ar')==='ar')>العربية</option><option value="en" @selected(old('storefront.default_language',$settings['storefront']['default_language'] ?? 'ar')==='en')>English</option></select></div>
<div class="field"><label>المظهر الافتراضي</label><select name="storefront[default_theme]"><option value="dark" @selected(old('storefront.default_theme',$settings['storefront']['default_theme'] ?? 'dark')==='dark')>داكن</option><option value="light" @selected(old('storefront.default_theme',$settings['storefront']['default_theme'] ?? 'dark')==='light')>فاتح</option><option value="oman" @selected(old('storefront.default_theme',$settings['storefront']['default_theme'] ?? 'dark')==='oman')>اليوم الوطني العُماني</option><option value="gold" @selected(old('storefront.default_theme',$settings['storefront']['default_theme'] ?? 'dark')==='gold')>ذهب شامبانيا</option></select></div>
<div class="field"><label>العملة الافتراضية</label><select name="storefront[default_currency]">@foreach(config('storefront.currencies',[]) as $code=>$currency)<option value="{{ $code }}" @selected(old('storefront.default_currency',$settings['storefront']['default_currency'] ?? 'OMR')===$code)>{{ $currency['flag'] ?? '' }} {{ $code }} · {{ $currency['label_ar'] ?? '' }}</option>@endforeach</select></div>
</div></div>
<div class="card"><h2>اليوم الوطني العُماني 56</h2><div class="checks">
<label><input type="checkbox" name="storefront[national_day_enabled]" value="1" @checked(old('storefront.national_day_enabled',$settings['storefront']['national_day_enabled'] ?? true))> تفعيل واجهة الاحتفال (الألوان، الشعار، البانر)</label>
<label><input type="checkbox" name="storefront[national_day_discount_enabled]" value="1" @checked(old('storefront.national_day_discount_enabled',$settings['storefront']['national_day_discount_enabled'] ?? false))> تفعيل كوبون الخصم OMAN56</label>
</div><div class="grid"><div class="field"><label>نسبة الخصم ٪</label><input type="number" min="1" max="90" step="1" name="storefront[national_day_discount_percent]" value="{{ old('storefront.national_day_discount_percent',$settings['storefront']['national_day_discount_percent'] ?? 15) }}"></div></div>
<p>الكوبون يظهر في البانر والصفحة الرئيسية ويعمل عند الدفع فقط وهو مفعّل. إيقاف الخيار يعطّله فوراً دون حذفه. يمكن ضبط الحد الأدنى للطلب وتاريخ الانتهاء من صفحة الكوبونات.</p></div>
<div class="card"><h2>المناسبات (من / إلى)</h2><p>تُطبَّق الثيمات تلقائياً خلال الفترة المحددة بتوقيت مسقط. اختر الثيم ثم حدد التاريخين.</p>@foreach(range(0, 4) as $i)<div class="grid"><div class="field"><label>اسم المناسبة</label><input name="storefront[occasions][{{ $i }}][name]" value="{{ data_get($settings, 'storefront.occasions.'.$i.'.name', '') }}"></div><div class="field"><label>الثيم</label><select name="storefront[occasions][{{ $i }}][theme]"><option value="">بدون</option><option value="ramadan" @selected(data_get($settings, 'storefront.occasions.'.$i.'.theme', '') === 'ramadan')>رمضان</option></select></div><div class="field"><label>من</label><input type="date" name="storefront[occasions][{{ $i }}][from]" value="{{ data_get($settings, 'storefront.occasions.'.$i.'.from', '') }}"></div><div class="field"><label>إلى</label><input type="date" name="storefront[occasions][{{ $i }}][to]" value="{{ data_get($settings, 'storefront.occasions.'.$i.'.to', '') }}"></div></div>@endforeach</div>
<div class="card"><h2>وصل حديثًا</h2><div class="grid"><div class="field"><label>مدة بقاء المنتج الجديد في "وصل حديثًا" (بالأيام)</label><input type="number" min="1" max="365" name="storefront[new_days]" value="{{ old('storefront.new_days', $settings['storefront']['new_days'] ?? 30) }}"></div></div></div>
<div class="card"><h2>ميزات واجهة المتجر</h2><div class="checks">@foreach(['assistant_enabled'=>'مساعد التسوّق بالذكاء الاصطناعي','enable_guest_checkout'=>'الشراء كضيف','enable_buy_now'=>'شراء الآن','enable_product_reservations'=>'تفعيل حجز المنتجات','enable_mini_cart'=>'السلة المصغرة','enable_recently_viewed'=>'شوهد مؤخرًا','enable_shop_the_look'=>'تسوقي الإطلالة','enable_gift_finder'=>'اقتراح الهدية'] as $key=>$label)<div class="check"><label><input type="hidden" name="storefront[{{ $key }}]" value="0"><input type="checkbox" name="storefront[{{ $key }}]" value="1" @checked((bool) old('storefront.'.$key,$settings['storefront'][$key] ?? false))> {{ $label }}</label></div>@endforeach</div></div>
<p>مساعد التسوق: {{ filled(config('shopping_assistant.api_key')) ? 'مفتاح الخدمة مضبوط؛ فعّلي الخيار ثم احفظي.' : 'يحتاج ضبط مفتاح الخدمة على الخادم قبل التفعيل.' }}</p>
<button class="primary" type="submit">حفظ إعدادات المتجر</button>
</form>
@php
    $shippingRatesCount = \Illuminate\Support\Facades\Schema::hasTable('shipping_rates') ? \App\Models\ShippingRate::where('is_active',true)->count() : 0;
    $returnPoliciesCount = \Illuminate\Support\Facades\Schema::hasTable('return_policies') ? \App\Models\ReturnPolicy::where('is_active',true)->count() : 0;
    $mailReady = config('mail.default') !== 'log' && config('mail.from.address') !== 'hello@example.com';
@endphp
<div class="card" style="margin-top:16px"><h2>جاهزية الإطلاق</h2><div class="checks">
<div class="check"><strong>الشحن</strong><p>{{ $shippingRatesCount > 0 ? 'جاهز · '.$shippingRatesCount.' سعر فعال' : 'يحتاج إضافة أسعار الشحن' }}</p><a class="btn" href="{{ route('admin.shipping.index') }}">إعداد الشحن</a></div>
<div class="check"><strong>سياسة الإرجاع</strong><p>{{ $returnPoliciesCount > 0 ? 'جاهزة' : 'تحتاج سياسة نشطة' }}</p><a class="btn" href="{{ route('admin.returns.index') }}">إعداد السياسة</a></div>
<div class="check"><strong>البريد الإلكتروني</strong><p>{{ $mailReady ? 'مهيأ للاختبار' : 'يحتاج إعداد SMTP' }}</p></div>
</div>
<form method="post" action="{{ route('admin.settings.test-email') }}" style="margin-top:16px">@csrf<div class="grid"><div class="field"><label>إرسال رسالة اختبار إلى</label><input name="email" type="email" value="{{ auth()->user()?->email }}" required></div><div style="align-self:end"><button class="primary" type="submit">اختبار البريد</button></div></div></form>
</div>
<div class="card" style="margin-top:16px"><h2>تسجيل الدخول عبر مواقع التواصل</h2><div class="grid">
<div class="check"><strong>Google</strong><p>الحالة: {{ config('social.google.enabled') && config('social.google.client_id') && config('social.google.client_secret') ? 'مفعّل' : 'غير مفعّل' }}</p><small>رابط العودة:</small><div dir="ltr" style="overflow-wrap:anywhere;margin-top:6px">{{ config('social.google.redirect') ?: route('social.callback',['provider'=>'google']) }}</div></div>
<div class="check"><strong>Facebook</strong><p>الحالة: {{ config('social.facebook.enabled') && config('social.facebook.client_id') && config('social.facebook.client_secret') ? 'مفعّل' : 'غير مفعّل' }}</p><small>رابط العودة:</small><div dir="ltr" style="overflow-wrap:anywhere;margin-top:6px">{{ config('social.facebook.redirect') ?: route('social.callback',['provider'=>'facebook']) }}</div></div>
</div><p style="color:#6b7280;margin-bottom:0">تُحفظ المفاتيح السرية في ملف <code>.env</code> فقط ولا تظهر في لوحة التحكم.</p></div>
<div class="card" style="margin-top:16px"><h2>مراكز الإدارة المرتبطة</h2><div class="links"><a class="link" href="{{ route('admin.sections.index') }}"><strong>محرر الأقسام</strong><small>الترتيب والصور وأحجام البطاقات</small></a>
<a class="link" href="{{ route('admin.shipping.index') }}"><strong>الشحن</strong><small>الشركات والخدمات والمناطق والأسعار</small></a>
<a class="link" href="{{ route('admin.payments.index') }}"><strong>الدفع</strong><small>بوابات الدفع والمعاملات</small></a>
<a class="link" href="{{ route('admin.finance.index') }}"><strong>المالية</strong><small>الحسابات والحركات المالية</small></a>
<a class="link" href="{{ route('admin.staff.index') }}"><strong>الموظفون</strong><small>الحسابات والصلاحيات</small></a>
<a class="link" href="{{ route('admin.security.index') }}"><strong>الأمان</strong><small>الصلاحيات وميزات الأمان</small></a>
<a class="link" href="{{ route('admin.backups.index') }}"><strong>النسخ الاحتياطي</strong><small>طلبات النسخ وسجلها</small></a>
<a class="link" href="{{ route('admin.marketing.index') }}"><strong>التسويق</strong><small>العروض والحملات والشرائح</small></a>
<a class="link" href="{{ route('admin.report-center.index') }}"><strong>التقارير</strong><small>مركز التقارير والحفظ والجدولة</small></a>
</div></div>
</div></body></html>
