<?php

return [
    'default' => env('MAIL_MAILER', 'log'),

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
        ],
        // Brevo transactional API (see App\Support\Mail\BrevoTransport).
        'brevo' => ['transport' => 'brevo', 'key' => env('BREVO_API_KEY')],
        'log' => ['transport' => 'log', 'channel' => env('MAIL_LOG_CHANNEL')],
        'array' => ['transport' => 'array'],
        'failover' => ['transport' => 'failover', 'mailers' => ['brevo', 'log']],
    ],

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@pagezo.app'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Pagezo')),
    ],
];
