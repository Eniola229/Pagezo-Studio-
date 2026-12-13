<?php

declare(strict_types=1);

namespace App\Services\Billing;

use App\Models\CreditPack;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionEvent;
use App\Models\User;
use App\Services\CurrencyService;
use Illuminate\Support\Facades\Cache;

/** What the user pressed: buy a pack, start or change a plan, cancel. Money is always computed server-side, never taken from the browser. */
class BillingService
{
    public function __construct(private readonly Gateway $gateway, private readonly PricingService $pricing, private readonly CurrencyService $currency) {}

    private function toDecimal(int $minor, string $cur): string
    {
        $dec = $this->currency->money()->decimals($cur);

        return number_format($minor / (10 ** $dec), $dec, '.', '');
    }

    /** @return string checkout URL */
    public function checkoutPack(User $user, CreditPack $pack, ?string $code = null): string
    {
        $q = $this->pricing->quote($pack, 'monthly', $code, $user);
        if ($q['error']) {
            throw new BillingException($q['error']);
        }
        $cur = $this->currency->money()->effective($this->currency->current());
        $minor = $this->currency->money()->convertUsdCents($q['final'], $cur);

        $payment = Payment::query()->create([
            'user_id' => $user->getKey(), 'kind' => 'pack', 'credit_pack_id' => $pack->getKey(), 'coupon_id' => optional($q['coupon'] ?? $q['automatic'])->getKey(),
            'status' => 'open', 'provider' => 'bachs', 'original_amount_minor' => $minor, 'original_currency' => $cur, 'charged_amount_minor' => $minor, 'charged_currency' => $cur,
            'exchange_rate' => $cur === 'USD' ? 1 : ($this->currency->rates()[$cur] ?? 1), 'usd_cents' => $q['final'], 'discount_usd_cents' => $q['discount'], 'credits_granted' => 0,
        ]);

        if ($q['discount'] > 0 || ! $pack->bachs_product_id) {
            // Discounted (or not yet mapped) pack: a raw one-time amount, no catalog product needed (docs: "Charge a raw amount").
            $cart = ['pricing' => ['currency' => $cur, 'amount' => $this->toDecimal($minor, $cur)]];
        } else {
            $cart = [['product_id' => $pack->bachs_product_id, 'quantity' => 1]];
        }

        $res = $this->gateway->createCheckout($payment, $user, $cart, ['pz_kind' => 'pack', 'pz_user' => $user->getKey(), 'pz_pack' => $pack->getKey(), 'pz_payment' => $payment->getKey()]);
        $payment->update(['provider_checkout_id' => $res['id']]);

        return $res['url'];
    }

    public function checkoutPlan(User $user, Plan $plan, string $period): string
    {
        $period = $period === 'yearly' ? 'yearly' : 'monthly';
        if ($plan->usd_monthly_cents <= 0) {
            throw new BillingException('This plan is not available to buy yet.');
        }

        // Created in Bachs on first use. A user who already had a trial gets the no-trial product, never a second trial.
        $product = $this->productFor($plan, $period, withTrial: ! $user->trial_used_at);
        // Plans are always sold at list price: a recurring price cannot carry a one-off discount without discounting every renewal.
        $cents = $this->planCents($plan, $period);

        $payment = Payment::query()->create([
            'user_id' => $user->getKey(), 'kind' => 'plan', 'plan_id' => $plan->getKey(), 'status' => 'open', 'provider' => 'bachs',
            'original_amount_minor' => $cents, 'original_currency' => 'USD', 'charged_amount_minor' => $cents, 'charged_currency' => 'USD', 'exchange_rate' => 1,
            'usd_cents' => $cents, 'discount_usd_cents' => 0, 'credits_granted' => 0,
        ]);
        $res = $this->gateway->createCheckout($payment, $user, [['product_id' => $product, 'quantity' => 1]], ['pz_kind' => 'plan', 'pz_user' => $user->getKey(), 'pz_plan' => $plan->getKey(), 'pz_period' => $period, 'pz_payment' => $payment->getKey()]);
        $payment->update(['provider_checkout_id' => $res['id']]);

        return $res['url'];
    }

    /** Change an existing subscription to another plan or period. Bachs applies proration; webhooks then update our records. */
    public function changePlan(Subscription $sub, Plan $plan, string $period): void
    {
        $period = $period === 'yearly' ? 'yearly' : 'monthly';
        if ($plan->usd_monthly_cents <= 0) {
            throw new BillingException('This plan is not available yet.');
        }
        if ($sub->plan_id === $plan->getKey() && $sub->period === $period) {
            throw new BillingException('You are already on this plan.');
        }
        $product = $this->productFor($plan, $period, withTrial: false); // a plan change never starts a new trial
        $this->gateway->changeSubscription($sub, $product, 'invoice_now');
        $this->log($sub, 'plan_change_requested', 'user', ['plan' => $plan->slug, 'period' => $period]);
    }

    public function cancel(Subscription $sub, bool $atPeriodEnd, ?string $reason): void
    {
        $this->gateway->cancelSubscription($sub, $atPeriodEnd, $reason);
        $sub->update(['cancel_reason' => $reason ? mb_substr($reason, 0, 120) : null]);
        $this->log($sub, $atPeriodEnd ? 'cancel_requested' : 'cancel_now_requested', 'user', ['reason' => $reason]);
    }

    public function portalUrl(User $user): ?string
    {
        return $this->gateway->portalUrl($user);
    }

    public function log(?Subscription $sub, string $type, string $source, array $data = []): void
    {
        SubscriptionEvent::query()->create(['subscription_id' => $sub?->getKey(), 'user_id' => $sub?->user_id, 'type' => $type, 'source' => $source, 'data' => $data, 'created_at' => now()]);
    }

    private function planCents(Plan $plan, string $period): int
    {
        return (int) ($period === 'yearly' ? $plan->usdYearlyTotalCents() : $plan->usd_monthly_cents);
    }

    /**
     * The Bachs product id for this plan/period, created through the API the first time it is needed.
     * Columns: bachs_price_*_id = the product WITH the plan's trial; bachs_notrial_*_id = the same plan without a trial.
     * A plan with no trial days only ever needs the first column.
     * The ids belong to the Bachs environment (sandbox or live) that created them: clear these columns when switching keys.
     */
    private function productFor(Plan $plan, string $period, bool $withTrial): string
    {
        $yearly = $period === 'yearly';
        $withTrial = $withTrial && $plan->trial_days > 0;
        $trialColumn = $yearly ? 'bachs_price_yearly_id' : 'bachs_price_monthly_id';
        $noTrialColumn = $yearly ? 'bachs_notrial_yearly_id' : 'bachs_notrial_monthly_id';
        $col = ($withTrial || $plan->trial_days <= 0) ? $trialColumn : $noTrialColumn;

        if ($plan->{$col}) {
            return (string) $plan->{$col};
        }

        // The lock stops two simultaneous first purchases from creating two products.
        return Cache::lock("bachs-product:{$plan->getKey()}:$col", 20)->block(10, function () use ($plan, $col, $yearly, $withTrial, $period) {
            $plan->refresh();
            if ($plan->{$col}) {
                return (string) $plan->{$col};
            }
            $id = $this->gateway->createRecurringProduct(
                $plan->name.' ('.($yearly ? 'yearly' : 'monthly').($withTrial ? ', trial' : '').')',
                $this->toDecimal($this->planCents($plan, $period), 'USD'),
                $yearly ? 'year' : 'month',
                $withTrial ? (int) $plan->trial_days : 0,
            );
            $plan->forceFill([$col => $id])->save();

            return $id;
        });
    }
}