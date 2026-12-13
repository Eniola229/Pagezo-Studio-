<?php

declare(strict_types=1);

namespace App\Services\Billing;

use App\Models\Coupon;
use App\Models\CouponRedemption;
use App\Models\CreditPack;
use App\Models\Plan;
use App\Models\User;
use App\Services\CurrencyService;

/**
 * One place that prices anything: plan (monthly or yearly) or credit pack, with automatic promotions and an optional code.
 * Everything is computed in USD cents (the base currency) and shown in the visitor's currency.
 * Stacking: an automatic promotion and a code combine only when BOTH are marked stackable; otherwise the bigger saving wins.
 *
 * Plans are never discounted: a plan is a recurring Bachs product, and a one-off price override on a recurring product becomes
 * the price of EVERY renewal. Discounts therefore apply to credit packs only, so the price shown always equals the price charged.
 */
class PricingService
{
    public function __construct(private readonly CurrencyService $currency) {}

    /** @return array{base:int, discount:int, final:int, percent:int, coupon:?Coupon, automatic:?Coupon, applied:array, error:?string, display:array} */
    public function quote(Plan|CreditPack $item, string $period = 'monthly', ?string $code = null, ?User $user = null, ?string $currency = null): array
    {
        $kind = $item instanceof Plan ? 'plan' : 'pack';
        $base = $item instanceof Plan ? ($period === 'yearly' ? $item->usdYearlyTotalCents() : $item->usd_monthly_cents) : $item->usd_cents;
        $slug = $item instanceof Plan ? $item->slug : null;
        $error = null;

        $discountable = $kind === 'pack';

        $auto = $discountable ? $this->automatic($kind, $slug, $user) : null;
        $coupon = null;
        if (filled($code) && $discountable) {
            [$coupon, $error] = $this->validateCode(trim((string) $code), $kind, $slug, $user);
        } elseif (filled($code)) {
            $error = 'Codes apply to credit packs. Plan prices are set in the plan itself.';
        }

        $applied = [];
        $discount = 0;
        if ($auto && $coupon && $auto->stackable && $coupon->stackable) {
            $d1 = $auto->discountOn($base);
            $d2 = $coupon->discountOn($base - $d1);
            $discount = $d1 + $d2;
            $applied = [$auto, $coupon];
        } elseif ($auto || $coupon) {
            $best = collect([$auto, $coupon])->filter()->sortByDesc(fn (Coupon $c) => $c->discountOn($base))->first();
            $discount = $best->discountOn($base);
            $applied = [$best];
        }
        if ($base > 0 && $discount >= $base) {
            $discount = $base; // never below zero; a free total is allowed only for a fully free code
        }
        $final = $base - $discount;
        $percent = $base > 0 ? (int) round($discount / $base * 100) : 0;
        $cur = $currency ?: $this->currency->current();

        return [
            'base' => $base, 'discount' => $discount, 'final' => $final, 'percent' => $percent,
            'coupon' => $coupon && in_array($coupon, $applied, true) ? $coupon : null, 'automatic' => $auto && in_array($auto, $applied, true) ? $auto : null,
            'applied' => $applied, 'error' => $error,
            'display' => ['old' => $discount > 0 ? money($base, $cur) : null, 'price' => money($final, $cur), 'badge' => $percent > 0 ? "Save {$percent}%" : null],
        ];
    }

    public function automatic(string $kind, ?string $slug, ?User $user): ?Coupon
    {
        return Coupon::query()->whereNull('code')->where('active', true)->get()
            ->filter(fn (Coupon $c) => $c->liveNow() && $c->appliesTo($kind, $slug))->sortByDesc('value')->first();
    }

    /** @return array{0:?Coupon,1:?string} */
    public function validateCode(string $code, string $kind, ?string $slug, ?User $user): array
    {
        $coupon = Coupon::query()->whereRaw('LOWER(code) = ?', [mb_strtolower($code)])->first();
        if (! $coupon || ! $coupon->liveNow()) {
            return [null, 'That code is not valid or has expired.'];
        }
        if (! $coupon->appliesTo($kind, $slug)) {
            return [null, 'That code does not apply to this item.'];
        }
        if ($user && $coupon->per_user_limit && CouponRedemption::query()->where('coupon_id', $coupon->getKey())->where('user_id', $user->getKey())->count() >= $coupon->per_user_limit) {
            return [null, 'You have already used this code.'];
        }

        return [$coupon, null];
    }

    public function redeem(array $coupons, User $user, ?string $paymentId, int $discountUsdCents): void
    {
        foreach ($coupons as $coupon) {
            CouponRedemption::query()->create(['coupon_id' => $coupon->getKey(), 'user_id' => $user->getKey(), 'payment_id' => $paymentId, 'discount_usd_cents' => $discountUsdCents]);
            $coupon->increment('redeemed_count');
        }
    }
}