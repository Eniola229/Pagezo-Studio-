<?php

$list = fn (?string $v): array => array_values(array_filter(array_map('trim', explode(',', (string) $v))));

return [
    'name' => env('APP_NAME', 'Pagezo'),

    /*
    | Hosts. Nothing is hard-coded: the primary (marketing) domains, the user app host and the
    | admin host all come from .env and can be changed at any time without a migration.
    */
    'domains' => $list(env('PAGEZO_DOMAINS', 'pagezo.test')),
    'app_host' => env('PAGEZO_APP_HOST', 'app.pagezo.test'),
    'admin_host' => env('PAGEZO_ADMIN_HOST', 'admin.pagezo.test'),
    'scheme' => env('PAGEZO_SCHEME', 'https'),
    'port' => env('PAGEZO_PORT'),
    'cookie_domain' => env('PAGEZO_COOKIE_DOMAIN'),
    // In local development, hosts that are not listed (localhost, 127.0.0.1) behave as marketing + app.
    'allow_unknown_hosts' => (bool) env('PAGEZO_ALLOW_UNKNOWN_HOSTS', env('APP_ENV') === 'local'),

    'media' => [
        // r2 for Cloudflare R2 (direct browser uploads), public for local disk (server uploads, development).
        'disk' => env('MEDIA_DISK', 'r2'),
        'public_prefix' => 'public',
        'private_prefix' => 'private',
        'signed_url_ttl_minutes' => (int) env('MEDIA_SIGNED_URL_TTL', 10),
        'presign_ttl_minutes' => 30,
        'multipart_threshold_mb' => 50,
        'part_size_mb' => 16,
        'max_mb' => ['image' => 25, 'video' => 500, 'audio' => 100, 'document' => 50],
        'default_user_quota_mb' => (int) env('MEDIA_DEFAULT_QUOTA_MB', 1024),
        'allowed' => [
            'image' => ['image/jpeg' => ['jpg', 'jpeg'], 'image/png' => ['png'], 'image/webp' => ['webp'], 'image/gif' => ['gif']],
            'video' => ['video/mp4' => ['mp4', 'm4v'], 'video/quicktime' => ['mov'], 'video/webm' => ['webm']],
            'audio' => ['audio/mpeg' => ['mp3'], 'audio/wav' => ['wav'], 'audio/x-wav' => ['wav'], 'audio/mp4' => ['m4a'], 'audio/x-m4a' => ['m4a'], 'audio/ogg' => ['ogg'], 'audio/webm' => ['webm']],
            'document' => ['application/pdf' => ['pdf']],
        ],
        // Extra types only administrators may upload for branding (SVG and ICO).
        'branding_extra' => ['image/svg+xml' => ['svg'], 'image/x-icon' => ['ico'], 'image/vnd.microsoft.icon' => ['ico']],
        'incomplete_purge_hours' => 24,
    ],

    'currency' => [
        'base' => 'USD',
        'rates_url' => env('RATES_URL', 'https://open.er-api.com/v6/latest/USD'),
        'rates_fallback_url' => env('RATES_FALLBACK_URL', 'https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@latest/v1/currencies/usd.json'),
        'stale_hours' => 48,
    ],

    'locale' => [
        'default' => env('PAGEZO_DEFAULT_LOCALE', 'en'),
    ],

    'admin' => [
        'invite_ttl_hours' => 72,
        'max_login_attempts' => 5,
        'lockout_minutes' => 15,
        'min_password_length' => 12,
    ],

    'support' => [
        'max_attachments' => 5,
        'poll_seconds' => 8,
    ],

    // Defaults shown until the owner changes them in Admin > Settings.
    'defaults' => [
        'site_name' => 'Pagezo',
        'tagline' => 'Product photos, ads and videos in minutes',
        'support_email' => env('MAIL_FROM_ADDRESS', 'hello@pagezo.app'),
    ],

    /*
    | Every queue the app uses, highest priority first. `php artisan pagezo:work` runs a worker on all of them.
    | A queue that is not in this list is never processed, so add new queue names here.
    */
    'queues' => ['webhooks', 'billing', 'emails', 'tracking', 'default', 'ai', 'media', 'video'],
];
