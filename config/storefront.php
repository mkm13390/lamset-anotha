<?php

$whatsapp = preg_replace(
    '/\D+/',
    '',
    (string) env('STORE_WHATSAPP', '96895426555')
);

if (str_starts_with($whatsapp, '00')) {
    $whatsapp = substr($whatsapp, 2);
}

if (str_starts_with($whatsapp, '0')) {
    $whatsapp = '968' . ltrim($whatsapp, '0');
} elseif (strlen($whatsapp) === 8) {
    $whatsapp = '968' . $whatsapp;
}

return [
    'brand' => [
        'name_ar' => 'لمسة أنوثة',
        'name_en' => 'Lamset Anotha',
        'whatsapp' => $whatsapp,
        'instagram' => 'mkm13390',
    ],

    'legal' => [
        // اكتب البيانات الرسمية هنا مرة واحدة، وستظهر في الموقع والفاتورة.
        'business_name' => 'لمسة أنوثة',
        'commercial_registration' => '1407619',
        'license_number' => '3539685',
    ],

    'gift_cards' => [
        'minimum_amount' => 5.000,
        'maximum_amount' => 200.000,
        'quick_amounts' => [5.000, 10.000, 20.000, 30.000, 50.000],
        'allow_custom_amount' => true,
    ],

    'storefront' => [
        'default_language' => 'ar',
        'default_theme' => 'dark',
        'national_day_enabled' => false,
    // الثيمات المناسباتية للإدارة فقط، لا تظهر تلقائيًا للزوار
    'occasions' => [],
    'national_day_discount_enabled' => false,
        'national_day_discount_percent' => 15,
        'default_currency' => 'OMR',
        'enable_guest_checkout' => true,
        'enable_buy_now' => true,
        'enable_product_reservations' => false,
        'enable_mini_cart' => true,
        'enable_recently_viewed' => true,
        'enable_shop_the_look' => true,
        'enable_gift_finder' => true,
        // الثيمات المتاحة للمتجر
        'available_themes' => ['dark', 'light', 'oman', 'ramadan', 'coming_soon'],
    ],

    'currencies' => [
        'OMR' => ['label_ar' => 'ريال عماني', 'label_en' => 'Omani Rial', 'flag' => '🇴🇲'],
        'AED' => ['label_ar' => 'درهم إماراتي', 'label_en' => 'UAE Dirham', 'flag' => '🇦🇪'],
        'SAR' => ['label_ar' => 'ريال سعودي', 'label_en' => 'Saudi Riyal', 'flag' => '🇸🇦'],
        'QAR' => ['label_ar' => 'ريال قطري', 'label_en' => 'Qatari Riyal', 'flag' => '🇶🇦'],
        'BHD' => ['label_ar' => 'دينار بحريني', 'label_en' => 'Bahraini Dinar', 'flag' => '🇧🇭'],
        'KWD' => ['label_ar' => 'دينار كويتي', 'label_en' => 'Kuwaiti Dinar', 'flag' => '🇰🇼'],
    ],
];
