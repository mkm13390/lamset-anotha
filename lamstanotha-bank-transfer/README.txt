التحويل البنكي - لمسة أنوثة
1) ارفعي المجلدات (config, app/Mail, resources) فوق مجلد المشروع. كلها ملفات جديدة ولا تستبدل شيئًا.
2) ارفعي patch-bank-transfer.php لمجلد المشروع، ثم من SSH داخل المجلد:
   php patch-bank-transfer.php
   (يعدّل 3 ملفات بعد نسخة احتياطية .bak-before-bank-transfer، ويمكن تشغيله مرتين بأمان)
3) php artisan optimize:clear
4) احذفي patch-bank-transfer.php بعد التشغيل.
تعديل البيانات لاحقًا: config/bank_transfer.php أو متغيرات BANK_TRANSFER_* في .env
