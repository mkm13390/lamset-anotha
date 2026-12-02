# حزمة تصحيح متجر لمسة أنوثة

## التثبيت

ارفع ملف الحزمة إلى المجلد الذي يحتوي مجلد `laravel`، ثم نفّذ:

```bash
cd /home/u196107464/domains/store.lamstanotha.com/laravel/lamset-anotha
tar --no-same-owner -xzf ../../../../lamset-store-complete-fix-2026-09-08.tar.gz
bash deploy-lamset-fixes.sh
```

إذا كان الملف مرفوعًا داخل مجلد المشروع نفسه استخدم بدل أمر فك الضغط:

```bash
tar --no-same-owner -xzf lamset-store-complete-fix-2026-09-08.tar.gz
bash deploy-lamset-fixes.sh
```

## تفعيل Google وFacebook

أضف القيم التالية إلى `.env` من مدير الملفات. لا ترسل المفاتيح السرية في المحادثات:

```dotenv
GOOGLE_ENABLED=true
GOOGLE_CLIENT_ID=ضع_المعرف_هنا
GOOGLE_CLIENT_SECRET=ضع_المفتاح_السري_هنا
GOOGLE_REDIRECT_URI=https://store.lamstanotha.com/auth/google/callback

FACEBOOK_ENABLED=true
FACEBOOK_CLIENT_ID=ضع_المعرف_هنا
FACEBOOK_CLIENT_SECRET=ضع_المفتاح_السري_هنا
FACEBOOK_REDIRECT_URI=https://store.lamstanotha.com/auth/facebook/callback
```

في Google Cloud أضف رابط العودة المصرح به:

`https://store.lamstanotha.com/auth/google/callback`

وفي إعدادات Facebook Login أضف Valid OAuth Redirect URI:

`https://store.lamstanotha.com/auth/facebook/callback`

ثم نفّذ:

```bash
/opt/alt/php84/usr/bin/php artisan optimize:clear
```

## استعادة كلمة المرور

الميزة أصبحت حقيقية وتستخدم إعدادات البريد في `.env`. يلزم ضبط `MAIL_MAILER` و`MAIL_HOST` و`MAIL_PORT` و`MAIL_USERNAME` و`MAIL_PASSWORD` و`MAIL_FROM_ADDRESS` لإرسال الرابط للعميلات.

مثال Hostinger (استبدل البريد وكلمة المرور بالقيم الحقيقية من حساب البريد):

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=no-reply@lamstanotha.com
MAIL_PASSWORD=ضع_كلمة_مرور_البريد_هنا
MAIL_FROM_ADDRESS=no-reply@lamstanotha.com
MAIL_FROM_NAME="لمسة أنوثة"
```

بعد الحفظ نفّذ `php artisan optimize:clear` ثم استخدم زر «اختبار البريد» في إعدادات المتجر.

## أسعار الشحن

لا تضف الحزمة أسعارًا افتراضية حتى لا تحاسب العميل بمبلغ خاطئ. افتح «الإدارة ← الشحن» وأضف شركة الشحن والخدمة والمنطقة والمحافظات/الولايات والسعر. سيمنع المتجر تأكيد التوصيل عندما لا يجد سعرًا مطابقًا، بينما يبقى الاستلام من المتجر متاحًا.

## النسخ الاحتياطي الحقيقي

يمكن إنشاء نسخة من صفحة «النسخ الاحتياطية» أو بالأمر:

```bash
/opt/alt/php84/usr/bin/php artisan store:backup full
```

تُحفظ النسخ الخاصة داخل `storage/app/private/backups`، والاحتفاظ الافتراضي 14 يومًا. للتنفيذ يوميًا أضف Cron Job في Hostinger بالتوقيت المناسب:

```bash
cd /home/u196107464/domains/store.lamstanotha.com/laravel/lamset-anotha && /opt/alt/php84/usr/bin/php artisan store:backup full
```

## فحص الجاهزية

```bash
/opt/alt/php84/usr/bin/php artisan store:audit
```

يعرض الفحص حالة قاعدة البيانات والجداول والصور والشحن والبريد ونقطة البيع والروابط، ولا يغير بيانات المتجر.

## فحص سريع بعد التثبيت

- افتح `/admin/customers` و`/admin/returns` وتأكد من عدم ظهور خطأ 500.
- افتح `/login` وتأكد من عمل رابط «نسيت كلمة المرور؟».
- افتح `/admin/settings` لمشاهدة حالة Google وFacebook وروابط العودة.
- راجع صفحات `/privacy` و`/terms` و`/shipping` و`/returns` وأدخل بيانات المنشأة في إعدادات المتجر.
- جرّب صفحة إتمام الطلب: التوصيل لا يُقبل بلا سعر شحن مهيأ، بينما الاستلام من المتجر يبقى متاحًا.
- الصور التي لا يوجد ملفها فعليًا ستعرض صورة بديلة؛ أعد رفع الصورة الأصلية من إدارة المنتج لاحقًا.
