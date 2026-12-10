<?php

return [
    'enabled' => (bool) env('BANK_TRANSFER_ENABLED', true),
    'bank_name' => env('BANK_TRANSFER_BANK', 'Bank Muscat'),
    'account_name' => env('BANK_TRANSFER_ACCOUNT_NAME', 'LAMST ANOTHA ALRAQYA'),
    'account_number' => env('BANK_TRANSFER_ACCOUNT_NUMBER', '0344064413050011'),
    'iban' => env('BANK_TRANSFER_IBAN', ''),
    'note' => env('BANK_TRANSFER_NOTE', 'اكتبي رقم الطلب في وصف التحويل، وأرسلي صورة الإيصال عبر واتساب لتأكيد طلبك.'),
];
