<?php

return [
    'payment_service_token' => env('PAYMENT_SERVICE_TOKEN'),
    'webhook_secret' => env('PAYMENT_SERVICE_WEBHOOK_SECRET'),
    'monolith_webhook_url' => env('MONOLITH_PAYMENT_WEBHOOK_URL'),
    'bakong' => [
        'token' => env('BAKONG_TOKEN'),
        'account_id' => env('BAKONG_ACCOUNT_ID'),
        'merchant_name' => env('BAKONG_MERCHANT_NAME', 'KakaShop'),
        'merchant_city' => env('BAKONG_MERCHANT_CITY', 'Phnom Penh'),
        'base_url' => env('BAKONG_BASE_URL', 'https://api-bakong.nbc.gov.kh/v1'),
    ],
];
