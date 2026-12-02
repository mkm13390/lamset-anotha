<?php

return [

		    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [	
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'thawani' => [
        'enabled' => env('THAWANI_ENABLED', false),
        'mode' => env('THAWANI_MODE', 'test'),
        'api_url' => env('THAWANI_MODE', 'test') === 'live'
            ? 'https://checkout.thawani.om/api/v1'
            : 'https://uatcheckout.thawani.om/api/v1',
        'checkout_url' => env('THAWANI_MODE', 'test') === 'live'
            ? 'https://checkout.thawani.om'
            : 'https://uatcheckout.thawani.om',
        'secret_key' => env('THAWANI_SECRET_KEY'),
        'publishable_key' => env('THAWANI_PUBLISHABLE_KEY'),
        'webhook_secret' => env('THAWANI_WEBHOOK_SECRET'),
        'timeout' => env('THAWANI_TIMEOUT', 20),
    ],

'bank_muscat' => [
        'enabled' => env('BANK_MUSCAT_ENABLED', false),
        'mode' => env('BANK_MUSCAT_MODE', 'test'),
        'merchant_id' => env('BANK_MUSCAT_MERCHANT_ID'),
        'access_code' => env('BANK_MUSCAT_ACCESS_CODE'),
        'working_key' => env('BANK_MUSCAT_WORKING_KEY'),
        'terminal_id' => env('BANK_MUSCAT_TERMINAL_ID'),
        'gateway_url' => env(
            'BANK_MUSCAT_GATEWAY_URL',
            'https://spayuattrns.bmtest.om/transaction.do?command=initiateTransaction'
        ),
        'amount_decimals' => (int) env('BANK_MUSCAT_AMOUNT_DECIMALS', 3),
    ],
 

    'facebook' => [

        'client_id' => env('FACEBOOK_CLIENT_ID'),

        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),

        'redirect' => env('FACEBOOK_REDIRECT_URI'),

    ],

];
