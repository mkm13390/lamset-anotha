# تطوير الدفع — لمسة أنوثة

الإصدار: `1.0.1` — التاريخ: `2026-09-08`

## ما الذي تضيفه الحزمة؟

- دفع إلكتروني عبر صفحة ثواني المستضافة، بوضع الاختبار أو الإنتاج.
- إنشاء جلسة الدفع من الخادم؛ مفاتيح البوابة لا تصل إلى المتصفح.
- التحقق من نتيجة الدفع من خادم ثواني قبل اعتبار الطلب مدفوعًا.
- Webhook اختياري بتوقيع HMAC عند توفر مفتاحه؛ ويعمل التحقق المباشر من خادم ثواني بالمفتاحين الأساسيين.
- منع تكرار الدفع والطلب، وعدم إعادة استعمال جلسة منتهية.
- تسجيل كل محاولة في `payment_transactions` وعرضها في لوحة المدفوعات.
- ظهور اسم ثواني في صفحة نجاح الطلب والفاتورة وتقارير المبيعات.
- إعداد آمن محجوز لبنك مسقط، لكنه يظل معطلًا حتى وصول حزمة الربط الرسمية الخاصة بحساب التاجر.

## التثبيت

نفّذ من مجلد المشروع:

```bash
cd /home/u196107464/domains/store.lamstanotha.com/laravel/lamset-anotha
backup_file="payment-backup-$(date +%Y%m%d-%H%M%S).tar.gz"
tar -czf "$backup_file" .env app/Http/Controllers/CheckoutController.php app/Http/Controllers/Admin/PaymentAdminController.php app/Http/Controllers/Admin/ReportController.php app/Models/Order.php config/services.php routes/web.php resources/views/checkout/index.blade.php resources/views/admin/payments/index.blade.php resources/views/orders/success.blade.php resources/views/invoices/show.blade.php
tar --no-same-owner -xzf lamset-payment-gateways-v1.0.1.tar.gz
```

## فحص الملفات قبل التفعيل

```bash
PHP=/opt/alt/php84/usr/bin/php
for file in app/Services/ThawaniPaymentService.php app/Http/Controllers/ThawaniPaymentController.php app/Http/Controllers/CheckoutController.php app/Http/Controllers/Admin/PaymentAdminController.php app/Http/Controllers/Admin/ReportController.php app/Models/Order.php config/services.php routes/web.php; do "$PHP" -l "$file" || exit 1; done
"$PHP" artisan migrate:status | grep 2026_08_22_191500
"$PHP" artisan optimize:clear
"$PHP" artisan route:list | grep payments/thawani
cat PAYMENT_UPGRADE_VERSION.txt
```

يجب أن يظهر فحص PHP بلا أخطاء، وحالة migration هي `Ran`، وثلاثة مسارات لثواني، ورقم الإصدار `1.0.1`.

## إعداد ثواني

أضف القيم التالية إلى `.env` من مدير الملفات أو محرر SSH. لا ترسل المفاتيح السرية عبر المحادثة:

```dotenv
THAWANI_ENABLED=true
THAWANI_MODE=test
THAWANI_SECRET_KEY=
THAWANI_PUBLISHABLE_KEY=
THAWANI_WEBHOOK_SECRET=
THAWANI_TIMEOUT=20
```

إذا كان حساب ثواني يوفر إعداد Webhook ومفتاحه، اجعل Webhook URL:

```text
https://store.lamstanotha.com/payments/thawani/webhook
```

ثم نفّذ:

```bash
/opt/alt/php84/usr/bin/php artisan optimize:clear
```

إذا كان حسابك يعرض `Public Key` و`Secret Key` فقط، اترك `THAWANI_WEBHOOK_SECRET` فارغًا؛ سيظل الدفع والتحقق عند عودة العميل يعملان. ابدأ بـ `THAWANI_MODE=test`. بعد نجاح طلب تجريبي وظهور العملية `paid` في لوحة المدفوعات، استبدل مفاتيح الاختبار بمفاتيح الإنتاج واجعل الوضع `live` ثم امسح الكاش مرة أخرى.

## بنك مسقط

الإعدادات محجوزة في `.env.payment.example` لكنها غير مفعلة. لا تجعل `BANK_MUSCAT_ENABLED=true` قبل توفير مستند الربط الخاص بحسابك، ويجب أن يتضمن عناوين الاختبار والإنتاج، طريقة التوقيع، الحقول المطلوبة، callback/webhook، وأرقام Merchant/Terminal. تختلف هذه البيانات حسب عقد التاجر ولا يصح تخمينها.

## اختبار نهائي

1. اختر ثواني في إتمام الطلب.
2. أكمل عملية اختبار ناجحة.
3. تأكد أن صفحة نجاح الطلب تعرض رقم الطلب.
4. افتح لوحة الإدارة ثم المدفوعات؛ يجب أن تكون العملية `paid`.
5. افتح الطلب؛ يجب أن تكون `payment_status = paid`.
6. جرّب إلغاء عملية أخرى؛ يجب ألا تتحول إلى مدفوعة وألا يتكرر الطلب.

## التراجع عند الحاجة

الحزمة الاحتياطية التي أنشأها أمر التثبيت موجودة في مجلد المشروع. للتراجع استخدم اسمها الفعلي:

```bash
tar --no-same-owner -xzf payment-backup-YYYYMMDD-HHMMSS.tar.gz
/opt/alt/php84/usr/bin/php artisan optimize:clear
```
