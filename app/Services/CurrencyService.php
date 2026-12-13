<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ExchangeRate;
use App\Models\SupportedCurrency;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CurrencyService
{
    /** @return array<string, array{name: string, symbol: string, decimals: int, step: int}> */
    public function enabled(): array
    {
        $list = Cache::remember('currency.enabled', 600, function () {
            try {
                return SupportedCurrency::query()->where('enabled', true)->orderBy('sort')->orderBy('code')->get()
                    ->mapWithKeys(fn ($c) => [$c->code => ['name' => $c->name, 'symbol' => $c->symbol, 'decimals' => (int) $c->decimals, 'step' => (int) $c->rounding_step]])
                    ->all();
            } catch (\Throwable) {
                return [];
            }
        });

        // USD is the base currency and is always available.
        return ['USD' => ['name' => 'US Dollar', 'symbol' => '$', 'decimals' => 2, 'step' => 0]] + $list;
    }

    /** @return array<string, float> */
    public function rates(): array
    {
        $rates = Cache::remember('currency.rates', 600, function () {
            try {
                return ExchangeRate::query()->where('base', 'USD')->pluck('rate', 'currency')->map(fn ($r) => (float) $r)->all();
            } catch (\Throwable) {
                return [];
            }
        });

        return ['USD' => 1.0] + $rates;
    }

    public function money(): Money
    {
        return new Money($this->enabled(), $this->rates());
    }

    public function format(int $usdCents, ?string $currency = null, bool $compact = true): string
    {
        return $this->money()->formatUsd($usdCents, $currency ?? $this->current(), $compact);
    }

    public function current(): string
    {
        return app()->bound('pz.currency') ? app('pz.currency') : 'USD';
    }

    public function isEnabled(string $code): bool
    {
        return isset($this->enabled()[strtoupper($code)]);
    }

    /** Country from Cloudflare first, then a local GeoIP database. Never trusted for anything but a default currency. */
    public function detectCountry(Request $request): ?string
    {
        $cf = strtoupper((string) $request->header('CF-IPCountry', ''));
        if (preg_match('/^[A-Z]{2}$/', $cf) === 1 && ! in_array($cf, ['XX', 'T1'], true)) {
            return $cf;
        }

        $db = (string) config('services.geoip.database');
        if ($db !== '' && is_file($db) && class_exists(\GeoIp2\Database\Reader::class)) {
            try {
                $reader = new \GeoIp2\Database\Reader($db);
                $code = $reader->country((string) $request->ip())->country->isoCode;

                return $code ? strtoupper($code) : null;
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    public function currencyForCountry(?string $country): string
    {
        $code = $country ? (config('countries.currency_by_country')[strtoupper($country)] ?? 'USD') : 'USD';

        return $this->isEnabled($code) && isset($this->rates()[$code]) ? $code : 'USD';
    }

    public function flush(): void
    {
        Cache::forget('currency.enabled');
        Cache::forget('currency.rates');
    }
}
