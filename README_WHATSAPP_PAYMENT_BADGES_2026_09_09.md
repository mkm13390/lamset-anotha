# تحديث واتساب ووسائل الدفع

يشمل هذا التحديث:

- إصلاح روابط واتساب على الهاتف.
- دعم رقم واتساب من متغير `STORE_WHATSAPP` في ملف `.env`.
- إظهار ثواني وبطاقات Visa وMastercard والائتمان والخصم في واجهة المتجر.
- حفظ شعار ثواني محلياً داخل `public_html/images`.

## تثبيت التحديث

من داخل مجلد المشروع:

```bash
tar --no-same-owner -xzf /home/u196107464/domains/store.lamstanotha.com/lamset-whatsapp-payment-badges-fix-2026-09-09.tar.gz
bash deploy-lamset-fixes.sh
```

## رقم واتساب

يمكن إضافة الرقم الدولي دون علامة `+` في آخر ملف `.env`:

```env
STORE_WHATSAPP=96895426555
```

بعد تعديله شغّل:

```bash
/opt/alt/php84/usr/bin/php artisan optimize:clear
```
