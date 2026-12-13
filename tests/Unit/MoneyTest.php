<?php

use App\Support\Money;

function money(): Money
{
    return new Money(
        ['NGN' => ['symbol' => 'N', 'decimals' => 2, 'step' => 50], 'EUR' => ['symbol' => 'E', 'decimals' => 2, 'step' => 0]],
        ['NGN' => 1500.0, 'EUR' => 0.9],
    );
}

it('falls back to USD when a currency has no rate', function () {
    expect(money()->effective('XYZ'))->toBe('USD')->and(money()->effective('ngn'))->toBe('NGN');
});

it('keeps USD amounts unchanged', function () {
    expect(money()->convertUsdCents(900, 'USD'))->toBe(900);
});

it('rounds to the configured step and returns integer minor units', function () {
    // 9 USD x 1500 = 13,500 naira, already a multiple of 50, so 1,350,000 kobo.
    expect(money()->convertUsdCents(900, 'NGN'))->toBe(1350000);
});

it('never rounds a paid price down to zero', function () {
    expect(money()->convertUsdCents(1, 'NGN'))->toBeGreaterThan(0);
});
