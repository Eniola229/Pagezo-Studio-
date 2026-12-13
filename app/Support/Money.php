<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Pure currency maths. No framework dependencies so it can be tested on its own.
 * Amounts are always integers in minor units (cents, kobo). USD is the base currency.
 *
 * @phpstan-type CurrencyMap array<string, array{name?: string, symbol: string, decimals: int, step: int}>
 */
final class Money
{
    /**
     * @param  array<string, array{symbol: string, decimals: int, step: int}>  $currencies
     * @param  array<string, float>  $rates  units of currency per 1 USD
     */
    public function __construct(private array $currencies, private array $rates) {}

    /** The currency that will really be used: the requested one if it is offered and has a rate, otherwise USD. */
    public function effective(?string $code): string
    {
        $code = strtoupper((string) $code);

        if ($code === '' || $code === 'USD') {
            return 'USD';
        }

        return isset($this->currencies[$code], $this->rates[$code]) && $this->rates[$code] > 0 ? $code : 'USD';
    }

    public function decimals(string $code): int
    {
        return (int) ($this->currencies[$code]['decimals'] ?? 2);
    }

    /** Convert USD cents to minor units of $code, with clean per-currency rounding. */
    public function convertUsdCents(int $usdCents, string $code): int
    {
        $code = $this->effective($code);
        if ($code === 'USD') {
            return $usdCents;
        }

        $decimals = $this->decimals($code);
        $major = ($usdCents / 100) * $this->rates[$code];
        $step = (int) ($this->currencies[$code]['step'] ?? 0);

        if ($step > 0 && $usdCents > 0) {
            $major = max($step, round($major / $step) * $step);
        } else {
            $major = round($major, $decimals);
        }

        return (int) round($major * (10 ** $decimals));
    }

    /** Format minor units. Whole amounts drop the decimals when $compact is true ($9, not $9.00). */
    public function format(int $minor, string $code, bool $compact = true): string
    {
        $code = $this->effective($code);
        $decimals = $this->decimals($code);
        $symbol = $this->currencies[$code]['symbol'] ?? ($code === 'USD' ? '$' : $code);
        $major = $minor / (10 ** $decimals);

        $whole = $decimals === 0 || ($compact && $minor % (10 ** $decimals) === 0);
        $number = number_format($major, $whole ? 0 : $decimals, '.', ',');

        $space = preg_match('/[A-Za-z]$/', $symbol) === 1 ? ' ' : '';

        return $symbol.$space.$number;
    }

    public function formatUsd(int $usdCents, ?string $code = null, bool $compact = true): string
    {
        $code = $this->effective($code);

        return $this->format($this->convertUsdCents($usdCents, $code), $code, $compact);
    }
}
