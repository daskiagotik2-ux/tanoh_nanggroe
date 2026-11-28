<?php

return [
    'bank' => [
        'name' => env('PAYMENT_BANK_NAME'),
        'account_number' => env('PAYMENT_BANK_ACCOUNT_NUMBER'),
        'account_holder' => env('PAYMENT_BANK_ACCOUNT_HOLDER'),
    ],
    'qris_image' => env('PAYMENT_QRIS_IMAGE'),
];
