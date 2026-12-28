<?php

return [
    'apiCredentials' => [
        'store_id'       => env('SSLCZ_STORE_ID'),
        'store_password' => env('SSLCZ_STORE_PASSWORD'),
    ],
    'apiDomain' => env('SSLCZ_TESTMODE', true)
        ? 'https://sandbox.sslcommerz.com'
        : 'https://securepay.sslcommerz.com',
];