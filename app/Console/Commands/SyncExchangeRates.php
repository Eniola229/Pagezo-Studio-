<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\ExchangeRate;
use App\Models\SupportedCurrency;
use App\Notifications\Admin\RatesStaleNotification;
use App\Services\CurrencyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class SyncExchangeRates extends Command
{
    protected $signature = 'currency:sync-rates';

    protected $description = 'Fetch daily USD exchange rates from a free keyless source and store them.';

    public function handle(CurrencyService $currencies): int
    {
        $source = 'primary';
        $rates = $this->fetch((string) config('pagezo.currency.rates_url'));
        if (! $rates) {
            $source = 'fallback';
            $rates = $this->fetch((string) config('pagezo.currency.rates_fallback_url'));
        }

        if (! $rates) {
            $this->error('Could not fetch exchange rates. Keeping the last known rates.');
            $this->alertIfStale();

            return self::FAILURE;
        }

        $count = 0;
        foreach (SupportedCurrency::query()->pluck('code') as $code) {
            if ($code === 'USD' || ! isset($rates[$code]) || $rates[$code] <= 0) {
                continue;
            }
            ExchangeRate::query()->updateOrCreate(
                ['base' => 'USD', 'currency' => $code],
                ['rate' => $rates[$code], 'source' => $source, 'fetched_at' => now()],
            );
            $count++;
        }

        $currencies->flush();
        $this->info("Updated {$count} rates from the {$source} source.");

        return self::SUCCESS;
    }

    /** @return array<string, float>|null */
    private function fetch(string $url): ?array
    {
        if ($url === '') {
            return null;
        }

        try {
            $json = Http::timeout(15)->retry(2, 1000, throw: false)->get($url)->throw()->json();
        } catch (\Throwable $e) {
            Log::warning('Exchange rate fetch failed: '.$e->getMessage(), ['url' => $url]);

            return null;
        }

        // open.er-api.com shape: {"result":"success","rates":{"NGN":1500,...}}
        if (($json['result'] ?? null) === 'success' && is_array($json['rates'] ?? null)) {
            return array_map('floatval', array_change_key_case($json['rates'], CASE_UPPER));
        }

        // currency-api shape: {"date":"...","usd":{"ngn":1500,...}}
        if (is_array($json['usd'] ?? null)) {
            return array_map('floatval', array_change_key_case($json['usd'], CASE_UPPER));
        }

        return null;
    }

    private function alertIfStale(): void
    {
        $latest = ExchangeRate::query()->max('fetched_at');
        $hours = (int) config('pagezo.currency.stale_hours');

        if (! $latest || now()->diffInHours($latest, true) >= $hours) {
            Log::error('Exchange rates are stale.');
            $admins = Admin::query()->role('Super Admin', 'admin')->get();
            Notification::send($admins, new RatesStaleNotification($hours));
        }
    }
}
