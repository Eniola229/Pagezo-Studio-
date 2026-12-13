<?php

use App\Http\Middleware\ApplyPreferences;
use App\Http\Middleware\EnsureAdminActive;
use App\Http\Middleware\EnsureUserActive;
use App\Http\Middleware\HostContext;
use App\Http\Middleware\RequireHost;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetSessionCookie;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Webhooks: outside the web group on purpose (no session, no CSRF); the signature is the authentication.
            \Illuminate\Support\Facades\Route::middleware('throttle:webhooks')->post('/webhooks/bachs', \App\Http\Controllers\Webhooks\BachsWebhookController::class)->name('webhooks.bachs');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $proxies = env('TRUSTED_PROXIES', '*');
        $middleware->trustProxies(
            at: $proxies === '*' ? '*' : array_values(array_filter(array_map('trim', explode(',', (string) $proxies))))
        );

        // Preference cookies are read by JavaScript before first paint, so they are not encrypted.
        $middleware->encryptCookies(except: ['pz_theme', 'pz_locale', 'pz_currency', 'pz_country', 'pz_ads', '_ttp']);

        $middleware->web(
            prepend: [SetSessionCookie::class, HostContext::class],
            append: [SecurityHeaders::class, ApplyPreferences::class, \App\Http\Middleware\CaptureAdClicks::class],
        );

        $middleware->alias([
            'host' => RequireHost::class,
            'user.active' => EnsureUserActive::class,
            'admin.active' => EnsureAdminActive::class,
        ]);

        $middleware->redirectGuestsTo(
            fn (Request $request) => app(\App\Services\HostResolver::class)->isAdmin($request)
                ? route('admin.login')
                : app_route('login')
        );
        $middleware->redirectUsersTo(
            fn (Request $request) => app(\App\Services\HostResolver::class)->isAdmin($request)
                ? route('admin.dashboard')
                : app_route('app.home')
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
