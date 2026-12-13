<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Admin;
use App\Services\BrandingService;
use App\Services\CurrencyService;
use App\Services\LocaleService;
use App\Services\SettingsService;
use App\Services\SiteMediaService;
use App\Support\Mail\BrevoTransport;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        foreach ([SettingsService::class, BrandingService::class, CurrencyService::class, LocaleService::class, SiteMediaService::class] as $service) {
            $this->app->singleton($service);
        }
        foreach ([\App\Services\CreditService::class, \App\Services\PlanResolver::class, \App\Services\FeatureManager::class, \App\Services\PlanLimits::class, \App\Services\Billing\PricingService::class, \App\Services\Billing\WebhookVerifier::class, \App\Services\Tracking\TrackingManager::class] as $service) {
            $this->app->singleton($service);
        }
        $this->app->bind(\App\Services\Billing\Gateway::class, \App\Services\Billing\BachsGateway::class);
    }

    public function boot(): void
    {
        if (config('pagezo.scheme') === 'https') {
            URL::forceScheme('https');
        }

        Paginator::defaultView('partials.pagination');
        Paginator::defaultSimpleView('partials.pagination');

        // Credits at signup (after the email is verified) and ad-click ids saved onto new accounts.
        \App\Models\User::saved(function (\App\Models\User $u) {
            if ($u->email_verified_at && ! $u->signup_credits_granted_at) {
                app(\App\Services\CreditService::class)->grantSignupCredits($u);
            }
        });
        \App\Models\User::creating(fn (\App\Models\User $u) => app(\App\Services\Tracking\AdClicks::class)->fill($u, request()));
        \App\Models\User::created(fn (\App\Models\User $u) => app(\App\Services\Tracking\TrackingManager::class)->signup($u));

        Password::defaults(fn () => app()->isProduction()
            ? Password::min(10)->letters()->numbers()->uncompromised()
            : Password::min(10)->letters()->numbers());

        Mail::extend('brevo', fn (array $config) => new BrevoTransport(
            $config['key'] ?? config('services.brevo.key'),
            (string) config('services.brevo.endpoint'),
        ));

        // Super Admin passes every permission check.
        Gate::before(fn ($user) => $user instanceof Admin && $user->isSuperAdmin() ? true : null);

        $this->rateLimiters();

        // Added 'marketing.*' and 'app.*' so $brand is globally available on the frontend
        View::composer(['layouts.*', 'auth.*', 'errors.*', 'admin.auth.*', 'marketing.*', 'app.*'], function ($view) {
            $view->with('brand', app(BrandingService::class)->all());
        });

        View::composer('layouts.marketing', function ($view) {
            $data = \Illuminate\Support\Facades\Cache::remember('marketing.nav', 300, function () {
                try {
                    return [
                        'tools' => \App\Models\Tool::query()->where('active', true)->orderBy('sort')->get(['slug', 'name', 'icon', 'summary', 'available'])->all(),
                        'legal' => \App\Models\LegalDocument::query()->where('is_current', true)->orderBy('title')->get(['slug', 'title'])->all(),
                    ];
                } catch (\Throwable) {
                    return ['tools' => [], 'legal' => []];
                }
            });
            $view->with('navTools', $data['tools'])->with('navLegal', $data['legal']);
        });
    }

    private function rateLimiters(): void
    {
        $by = fn (Request $r) => $r->user()?->getAuthIdentifier() ?: $r->ip();

        RateLimiter::for('login', fn (Request $r) => [Limit::perMinute(10)->by($r->ip()), Limit::perMinute(5)->by(strtolower((string) $r->input('email')).'|'.$r->ip())]);
        RateLimiter::for('register', fn (Request $r) => Limit::perHour(10)->by($r->ip()));
        RateLimiter::for('password', fn (Request $r) => Limit::perMinute(5)->by($r->ip()));
        RateLimiter::for('uploads', fn (Request $r) => Limit::perMinute(120)->by($by($r)));
        RateLimiter::for('support', fn (Request $r) => Limit::perMinute(40)->by($by($r)));
        RateLimiter::for('contact', fn (Request $r) => Limit::perHour(6)->by($r->ip()));
        RateLimiter::for('webhooks', fn (Request $r) => Limit::perMinute(300)->by($r->ip()));
        RateLimiter::for('prefs', fn (Request $r) => Limit::perMinute(60)->by($by($r)));
        RateLimiter::for('two-factor', fn (Request $r) => Limit::perMinute(6)->by($by($r).'|'.$r->ip()));
    }
}