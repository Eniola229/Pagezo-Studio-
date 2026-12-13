<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ExchangeRate;
use App\Models\SupportedCurrency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Rough starting rates (units per 1 USD) so prices look sensible on a fresh install. They are labelled
     * seed_estimate and are replaced by the first run of php artisan currency:sync-rates. Currencies without
     * a rate fall back to USD until real rates arrive. The list of offered currencies is replaced by the
     * Bachs.io supported list in Phase 2.
     */
    private const ESTIMATES = [
        'NGN' => 1500, 'EUR' => 0.92, 'GBP' => 0.79, 'GHS' => 15.5, 'KES' => 129, 'ZAR' => 18.2, 'CAD' => 1.37,
        'AUD' => 1.52, 'INR' => 84, 'AED' => 3.67, 'BRL' => 5.6, 'MXN' => 19.5, 'EGP' => 49, 'TZS' => 2650, 'UGX' => 3650,
    ];

    public function run(): void
    {
        $sort = 0;
        $priority = ['USD', 'NGN', 'GBP', 'EUR', 'GHS', 'KES', 'ZAR'];

        foreach (config('countries.currencies') as $code => [$name, $symbol, $decimals]) {
            $order = array_search($code, $priority, true);
            SupportedCurrency::query()->firstOrCreate(['code' => $code], [
                'name' => $name,
                'symbol' => $symbol,
                'decimals' => $decimals,
                'rounding_step' => config('countries.rounding_step.'.$code, 0),
                'enabled' => true,
                'source' => 'seed',
                'sort' => $order === false ? 100 + $sort : $order,
            ]);
            $sort++;
        }

        foreach (self::ESTIMATES as $code => $rate) {
            ExchangeRate::query()->firstOrCreate(['base' => 'USD', 'currency' => $code], [
                'rate' => $rate, 'source' => 'seed_estimate', 'fetched_at' => now()->subDays(30),
            ]);
        }
    }
}
