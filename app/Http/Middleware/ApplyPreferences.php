<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\CurrencyService;
use App\Services\LocaleService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/** Resolves language, country, currency and theme for the request and shares them with every view as $pz. */
class ApplyPreferences
{
    public function __construct(private readonly LocaleService $locales, private readonly CurrencyService $currencies) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $locale = $this->locales->resolve($request);
        app()->setLocale($locale);

        $country = $request->cookie('pz_country');
        $currency = $request->cookie('pz_currency');
        if ($user instanceof User) {
            $country = $user->country ?: $country;
            $currency = $user->display_currency ?: $currency;
        }

        if (! $country || ! preg_match('/^[A-Z]{2}$/', (string) $country)) {
            $country = $this->currencies->detectCountry($request);
            if ($country) {
                $this->queue('pz_country', $country);
            }
        }

        if (! $currency || ! $this->currencies->isEnabled((string) $currency)) {
            $currency = $this->currencies->currencyForCountry($country);
            $this->queue('pz_currency', $currency);
        }
        $currency = $this->currencies->money()->effective((string) $currency);

        app()->instance('pz.currency', $currency);
        app()->instance('pz.country', $country);

        $theme = $user instanceof User ? $user->theme : $request->cookie('pz_theme');
        $theme = in_array($theme, ['system', 'light', 'dark'], true) ? $theme : 'system';

        View::share('pz', [
            'locale' => $locale,
            'dir' => $this->locales->direction($locale),
            'languages' => $this->locales->active(),
            'currency' => $currency,
            'currencies' => $this->currencies->enabled(),
            'country' => $country,
            'theme' => $theme,
        ]);

        return $next($request);
    }

    private function queue(string $name, string $value): void
    {
        Cookie::queue(Cookie::make($name, $value, 60 * 24 * 365, '/', config('pagezo.cookie_domain') ?: null, null, false, false, 'lax'));
    }
}
