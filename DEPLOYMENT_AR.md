# تثبيت لمسة أنوثة على Hostinger

هذه الحزمة مجهزة لـ PHP 8.4 وLaravel، وتحتوي المشروع الكامل وملفات الواجهة العامة.

## إذا استخدمت حزمة Hostinger الجاهزة
ارفع ZIP إلى مجلد الدومين الذي يحتوي `public_html` ثم فك الضغط هناك. ستنشأ:
- `laravel/lamset-anotha/` للمشروع، خارج Public Web Root.
- `public_html/` لملفات الويب العامة.

بعد الفك:
1. داخل `laravel/lamset-anotha` انسخ `.env.hostinger.example` إلى `.env` وعدّل الدومين وبيانات MySQL.
2. شغّل PHP 8.4:
   `/opt/alt/php84/usr/bin/php artisan key:generate`
3. ثم:
   `/opt/alt/php84/usr/bin/php artisan migrate --force`
4. إذا وضعت ADMIN_EMAIL وADMIN_PASSWORD في `.env` شغّل:
   `/opt/alt/php84/usr/bin/php artisan db:seed --class=AdminUserSeeder --force`
5. أنشئ رابط الصور عند الحاجة:
   `ln -s ../laravel/lamset-anotha/storage/app/public public_html/storage`
6. امسح الكاش:
   `/opt/alt/php84/usr/bin/php artisan optimize:clear`

## متطلبات PHP
PHP 8.4 مع PDO/MySQL وDOM/XML وMbstring وOpenSSL وFileinfo.

## مهم
لا ترفع ملف `.env` قديم من نسخة أخرى. قاعدة البيانات والصور الحقيقية يجب أخذ نسخة احتياطية منها قبل حذف الموقع القديم إذا كان فيها بيانات تريد الاحتفاظ بها.
