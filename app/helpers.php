<?php

declare(strict_types=1);

use App\Services\BrandingService;
use App\Services\CurrencyService;
use App\Services\SettingsService;
use App\Services\SiteMediaService;
use Illuminate\Support\Facades\URL;

if (! function_exists('pz_host_url')) {
    function pz_host_url(string $host, string $path = ''): string
    {
        $port = config('pagezo.port');

        return config('pagezo.scheme').'://'.$host.($port ? ':'.$port : '').$path;
    }
}

if (! function_exists('site_url')) {
    /** URL on the primary marketing domain (the first in PAGEZO_DOMAINS). */
    function site_url(string $path = '/'): string
    {
        $primary = config('pagezo.domains')[0] ?? parse_url((string) config('app.url'), PHP_URL_HOST);

        return pz_host_url((string) $primary, '/'.ltrim($path, '/'));
    }
}

if (! function_exists('app_route')) {
    /** Absolute URL for a user-app or auth route on the app host, from any host and from queue workers. */
    function app_route(string $name, array $parameters = []): string
    {
        return pz_host_url((string) config('pagezo.app_host'), route($name, $parameters, false));
    }
}

if (! function_exists('app_signed_route')) {
    function app_signed_route(string $name, array $parameters, DateTimeInterface $expiration): string
    {
        return pz_host_url((string) config('pagezo.app_host'), URL::temporarySignedRoute($name, $expiration, $parameters, false));
    }
}

if (! function_exists('admin_route')) {
    /** Absolute URL on the admin host, safe to call from queue workers (emails). */
    function admin_route(string $name, array $parameters = []): string
    {
        return pz_host_url((string) config('pagezo.admin_host'), route($name, $parameters, false));
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SettingsService::class)->get($key, $default);
    }
}

if (! function_exists('money')) {
    /** Format a USD amount (in cents) in the visitor's currency. */
    function money(int $usdCents, ?string $currency = null): string
    {
        return app(CurrencyService::class)->format($usdCents, $currency);
    }
}

if (! function_exists('site_media')) {
    function site_media(string $key): ?array
    {
        return app(SiteMediaService::class)->get($key);
    }
}

if (! function_exists('brand')) {
    function brand(): BrandingService
    {
        return app(BrandingService::class);
    }
}

if (! function_exists('client_ip')) {
    function client_ip(): ?string
    {
        return request()?->ip();
    }
}

if (! function_exists('pz_asset')) {
    /** Relative, cache-busted URL for a file in public/assets, so it works on every host. */
    function pz_asset(string $path): string
    {
        $file = public_path('assets/'.ltrim($path, '/'));

        return '/assets/'.ltrim($path, '/').(is_file($file) ? '?v='.substr((string) filemtime($file), -6) : '');
    }
}
