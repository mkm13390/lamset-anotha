<?php

/*
| ضريبة القيمة المضافة - معطّلة افتراضيًا.
| للتفعيل لاحقًا ضعي في ملف .env:
|   TAX_ENABLED=true
|   TAX_RATE=5
|   TAX_NUMBER=رقم التسجيل الضريبي
| ثم: php artisan config:clear
| الأسعار تُعتبر شاملة الضريبة (يُفصل مبلغ الضريبة من الإجمالي).
*/
return [
    'enabled' => (bool) env('TAX_ENABLED', false),
    'rate'    => (float) env('TAX_RATE', 5),
    'number'  => env('TAX_NUMBER', ''),
    'label'   => 'ضريبة القيمة المضافة',
];
