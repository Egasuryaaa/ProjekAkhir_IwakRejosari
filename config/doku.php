<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DOKU Payment Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk integrasi DOKU Checkout (Production).
    | Ambil Client ID dan Secret Key dari DOKU Back Office.
    |
    */

    'client_id' => env('DOKU_CLIENT_ID', ''),
    'secret_key' => env('DOKU_SECRET_KEY', ''),
    
    // Khusus untuk SNAP QRIS
    'merchant_id' => env('DOKU_MERCHANT_ID', ''),
    'terminal_id' => env('DOKU_TERMINAL_ID', 'A01'),

    // Production URL (gunakan sandbox untuk testing)
    'base_url' => env('DOKU_BASE_URL', 'https://api.doku.com'),

    // Webhook/Notification URL
    'notification_url' => env('DOKU_NOTIFICATION_URL', env('APP_URL') . '/api/webhooks/doku'),

    // Payment methods yang didukung (aktif di DOKU Dashboard)
    'payment_methods' => [
        'virtual_account' => [
            'BRI', 'BNI', 'CIMB'
        ],
        'retail' => [
            'ALFAMART', 'INDOMARET'
        ],
    ],

    // Expiry time untuk checkout (dalam menit)
    'payment_due_date' => (int) env('DOKU_PAYMENT_DUE_DATE', 1440), // 24 jam = 1440 menit

    // Currency
    'currency' => 'IDR',
];
