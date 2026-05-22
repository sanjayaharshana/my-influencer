<?php

return [
    'name' => 'Payment',

    'default_currency' => env('PAYMENT_DEFAULT_CURRENCY', 'LKR'),

    'default_gateway' => env('PAYMENT_GATEWAY', 'payhere'),

    'payhere' => [
        'merchant_id' => env('PAYHERE_MERCHANT_ID'),
        'merchant_secret' => env('PAYHERE_MERCHANT_SECRET'),
        'sandbox' => env('PAYHERE_SANDBOX', true),
        'use_javascript_sdk' => env('PAYHERE_USE_JS_SDK', true),
        'sdk_script_url' => env('PAYHERE_SDK_SCRIPT_URL', 'https://www.payhere.lk/lib/payhere.js'),
        'default_phone' => env('PAYHERE_DEFAULT_PHONE', ''),
        'default_address' => env('PAYHERE_DEFAULT_ADDRESS', ''),
        'default_city' => env('PAYHERE_DEFAULT_CITY', 'Colombo'),
        'default_country' => env('PAYHERE_DEFAULT_COUNTRY', 'Sri Lanka'),
    ],

    'methods' => [
        'payhere' => [
            'label' => 'PayHere',
            'description' => 'Pay securely with card or mobile wallet via PayHere.',
        ],
        'bank_transfer' => [
            'label' => 'Bank transfer',
            'description' => 'Transfer to the influencer bank account and confirm payment here.',
        ],
    ],

    'quotation_chat_paid_message' => '✅ Payment recorded for quotation :reference.',
];
