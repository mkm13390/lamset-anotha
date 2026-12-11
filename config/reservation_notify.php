<?php

return [
    // البريد الذي تصله طلبات الحجز. يمكن تغييره من .env: RESERVATION_NOTIFY_EMAIL=you@example.com
    'to' => env('RESERVATION_NOTIFY_EMAIL') ?: env('MAIL_FROM_ADDRESS'),
];
