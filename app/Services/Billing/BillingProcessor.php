<?php

declare(strict_types=1);

namespace App\Services\Billing;

use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionEvent;
use App\Models\User;
use App\Notifications\Billing\BillingNotice;
use App\Services\CreditService;
use App\Services\CurrencyService;
use App\Services\PlanResolver;
use App\Services\Tracking\TrackingManager;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Turns Bachs webhook events into our records. Every handler is idempotent (safe to run twice) and tolerant of
 * out-of-order delivery: when something it depends on has not arrived yet it throws, and the queued job retries later.
 *
 * Also exposes two methods for the scheduler (billing:sync-subscriptions): reconcile() and expireLocally().
 */
class BillingProcessor
{
    private const FINAL = ['canceled', 'expired'];

    public function __construct(private readonly CreditService $credits, private readonly CurrencyService $currency, private readonly PlanResolver $plans, private readonly TrackingManager $tracking) {}

    /** @return string processed|ignored */
    public function handle(string $type, array $data): string
    {
        return match ($type) {
            'checkout.completed' => $this->checkoutCompleted($data),
            'invoice.paid' => $this->invoicePaid($data),
            'invoice.payment_failed' => $this->invoiceFailed($data),
            'customer.subscription.created', 'customer.subscription.updated', 'customer.subscription.deleted' => $this->subscriptionChanged($type, $data),
            'refund.paid' => $this->refundPaid($data),
            default => 'ignored', // collection.succeeded, refund.created ... carry nothing we do not already get from the events above
        };
    }

    // ---------------------------------------------------------------- scheduler entry points

    /** Apply Bachs's own copy of a subscription (fetched by the scheduler) and, if a renewal webhook was missed, grant that period's credits. */
    public function reconcile(Subscription $sub, array $remote): void
    {
        $remote['id'] ??= $sub->bachs_subscription_id;
        $this->subscriptionChanged('customer.subscription.updated', $remote);
        $sub->refresh();
        if (in_array($sub->status, ['active', 'cancel_at_period_end'], true) && $sub->current_period_start && $sub->user && $sub->plan) {
            $this->grantPeriodCredits($sub, $sub->user, $sub->plan, $sub->current_period_start, 'reconciled', "{$sub->plan->name} plan credits");
        }
    }

    /** Last resort used by the scheduler: the period ended long ago and Bachs confirms nothing. A late invoice.paid can still bring the subscription back. */
    public function expireLocally(Subscription $sub, string $why): void
    {
        if (in_array($sub->status, self::FINAL, true)) {
            return;
        }
        $sub->forceFill(['status' => 'expired'])->save();
        $this->plans->forget();
        if ($sub->user) {
            $this->event($sub, $sub->user, 'subscription_expired', ['why' => $why], 'scheduler');
            $this->notifyEnded($sub->user, $sub);
        }
    }

    // ---------------------------------------------------------------- helpers

    private function minor(mixed $amount, string $cur): int
    {
        return (int) round(((float) $amount) * (10 ** $this->currency->money()->decimals($cur)));
    }

    private function usdCents(int $minor, string $cur): int
    {
        if ($cur === 'USD') {
            return $minor;
        }
        $rate = (float) ($this->currency->rates()[$cur] ?? 0);

        return $rate > 0 ? (int) round(($minor / (10 ** $this->currency->money()->decimals($cur))) / $rate * 100) : 0;
    }

    private function time(mixed $v): ?Carbon
    {
        if (blank($v)) {
            return null;
        }

        return is_numeric($v) ? Carbon::createFromTimestamp((int) $v) : Carbon::parse($v);
    }

    /** The subscription id, wherever the payload keeps it: top level, nested under "subscription", or the object's own "sub_..." id. */
    private function subIdFrom(array $d): ?string
    {
        $nested = $d['subscription'] ?? null;
        $id = $d['subscription_id'] ?? (is_string($nested) ? $nested : (data_get($nested, 'subscription_id') ?? data_get($nested, 'id')));
        if (! $id && is_string($d['id'] ?? null) && str_starts_with($d['id'], 'sub_')) {
            $id = $d['id'];
        }

        return $id ? (string) $id : null;
    }

    private function productIdFrom(array $d): ?string
    {
        $id = data_get($d, 'product_id') ?? data_get($d, 'product.id') ?? data_get($d, 'items.0.product_id') ?? data_get($d, 'items.0.product.id');

        return is_string($id) && $id !== '' ? $id : null;
    }

    private function findSub(array $d): ?Subscription
    {
        $id = $this->subIdFrom($d);

        return $id ? Subscription::query()->where('bachs_subscription_id', $id)->first() : null;
    }

    private function userFrom(array $data): ?User
    {
        $meta = (array) ($data['metadata'] ?? []);
        $cid = data_get($data, 'customer.customer_id') ?? data_get($data, 'customer.id') ?? data_get($data, 'customer_id');
        $user = ($meta['pz_user'] ?? null) ? User::query()->find($meta['pz_user']) : null;
        $user ??= $cid ? User::query()->where('bachs_customer_id', $cid)->first() : null;
        if ($user && $cid && $user->bachs_customer_id !== $cid) {
            $user->forceFill(['bachs_customer_id' => $cid])->save();
        }

        return $user;
    }

    private function planFromProduct(?string $productId): ?array
    {
        if (! $productId) {
            return null;
        }
        $plan = Plan::query()->withTrashed()->where(fn ($q) => $q->where('bachs_price_monthly_id', $productId)->orWhere('bachs_notrial_monthly_id', $productId))->first();
        if ($plan) {
            return [$plan, 'monthly'];
        }
        $plan = Plan::query()->withTrashed()->where(fn ($q) => $q->where('bachs_price_yearly_id', $productId)->orWhere('bachs_notrial_yearly_id', $productId))->first();

        return $plan ? [$plan, 'yearly'] : null;
    }

    private function event(?Subscription $sub, ?User $user, string $type, array $data = [], string $source = 'webhook'): void
    {
        SubscriptionEvent::query()->create(['subscription_id' => $sub?->getKey(), 'user_id' => $user?->getKey() ?? $sub?->user_id, 'type' => $type, 'source' => $source, 'data' => $data, 'created_at' => now()]);
    }

    private function notify(User $user, string $subject, array $lines, ?string $text = null): void
    {
        $user->notify(new BillingNotice($subject, $lines, $text, app_route('app.billing')));
    }

    private function notifyEnded(User $user, Subscription $sub): void
    {
        // Final: the user is back on Free (the resolver now finds no access-granting subscription). Files and purchased credits are kept.
        $this->notify($user, 'Your Pagezo plan has ended', ['Your '.($sub->plan->name ?? '').' plan has ended and your account is now on the Free plan.', 'Your files and purchased credits are still here. You can subscribe again at any time.'], 'See plans');
    }

    private function notifySubscribed(Subscription $sub, User $user, Plan $plan, bool $trial, string $period): void
    {
        $credits = (int) $plan->credits_per_period > 0 ? number_format((int) $plan->credits_per_period).' plan credits were added to your account.' : null;
        $price = number_format($this->listCents($plan, $period) / 100, 2).' USD';

        if ($trial) {
            $this->notify($user, 'Your Pagezo free trial has started', array_values(array_filter([
                "Welcome! Your {$plan->name} trial is active until ".optional($sub->trial_ends_at)->format('j M Y').'.',
                "Your card is charged $price when the trial ends, unless you cancel before then.",
                $credits,
            ])), 'Manage billing');

            return;
        }
        $this->notify($user, "Welcome to Pagezo {$plan->name}", array_values(array_filter([
            "Thank you! Your {$plan->name} plan ($period) is now active.",
            $credits,
            'Your next renewal is on '.optional($sub->current_period_end)->format('j M Y').'. We will email you before it happens.',
        ])), 'Go to billing');
    }

    private function listCents(Plan $plan, string $period): int
    {
        return (int) ($period === 'yearly' ? $plan->usdYearlyTotalCents() : $plan->usd_monthly_cents);
    }

    // ---------------------------------------------------------------- checkout

    private function checkoutCompleted(array $d): string
    {
        $user = $this->userFrom($d) ?? throw new RuntimeException('checkout.completed: customer not found yet');
        $checkoutId = data_get($d, 'checkout_id');
        $reference = data_get($d, 'reference');
        $payment = Payment::query()->where(fn ($q) => $q->where('provider_checkout_id', $checkoutId ?? '-')->orWhere('id', $reference ?? '-'))->first();
        $cur = strtoupper((string) ($d['currency'] ?? 'USD'));
        $chargeId = data_get($d, 'charge.id') ?? data_get($d, 'charge_id');
        $paid = (bool) (in_array(strtolower((string) ($d['payment_status'] ?? '')), ['paid', 'succeeded', 'success'], true) || $chargeId);

        return DB::transaction(function () use ($d, $user, $payment, $cur, $chargeId, $paid, $checkoutId) {
            $payment ??= Payment::query()->create(['user_id' => $user->getKey(), 'kind' => ($d['mode'] ?? '') === 'subscription' ? 'plan' : 'pack', 'status' => 'open', 'provider' => 'bachs', 'provider_checkout_id' => $checkoutId,
                'original_amount_minor' => 0, 'original_currency' => $cur, 'charged_amount_minor' => 0, 'charged_currency' => $cur, 'exchange_rate' => 1, 'usd_cents' => 0]);
            // Redelivery: this checkout was already fulfilled (or later refunded). Never fulfil twice.
            if (in_array($payment->status, ['succeeded', 'refunded', 'partially_refunded'], true)) {
                return 'ignored';
            }

            $minor = $this->minor($d['amount'] ?? 0, $cur);
            $isPlan = ($d['mode'] ?? '') === 'subscription' || $payment->kind === 'plan';

            // A pack must be paid in full. Same currency and less than we asked for means something is wrong: do not hand out credits.
            if (! $isPlan && $paid && $minor > 0 && $cur === $payment->original_currency && $minor < $payment->original_amount_minor) {
                $this->event(null, $user, 'pack_underpaid', ['payment' => $payment->getKey(), 'paid_minor' => $minor, 'expected_minor' => $payment->original_amount_minor]);

                return 'ignored';
            }

            $payment->fill(['provider_checkout_id' => $checkoutId ?? $payment->provider_checkout_id, 'charged_currency' => $cur, 'charged_amount_minor' => $minor ?: $payment->charged_amount_minor,
                'usd_cents' => $minor ? $this->usdCents($minor, $cur) : $payment->usd_cents, 'exchange_rate' => $cur === 'USD' ? 1 : ($this->currency->rates()[$cur] ?? 1)]);
            if ($chargeId && ! Payment::query()->where('provider_payment_id', $chargeId)->where('id', '!=', $payment->getKey())->exists()) {
                $payment->provider_payment_id = $chargeId;
            }

            if ($isPlan) {
                return $this->startSubscription($d, $user, $payment, $paid);
            }
            if (! $paid) {
                $payment->save();

                return 'processed';
            }
            $this->fulfilPack($payment, $user);

            return 'processed';
        });
    }

    private function fulfilPack(Payment $payment, User $user): void
    {
        $pack = $payment->pack;
        $credits = $pack ? $pack->credits + $pack->bonus_credits : 0;
        $payment->fill(['status' => 'succeeded', 'paid_at' => now(), 'credits_granted' => $credits])->save();
        if ($credits > 0) {
            $this->credits->grant($user, 'purchased', $credits, ($pack->name ?? 'Credit pack').' purchase', 'purchase', $payment);
        }
        if ($payment->discount_usd_cents > 0 && $payment->coupon_id) {
            $coupon = Coupon::query()->find($payment->coupon_id);
            $coupon && app(PricingService::class)->redeem([$coupon], $user, $payment->getKey(), $payment->discount_usd_cents);
        }
        $this->makeInvoice($payment, $user, [['description' => ($pack->name ?? 'Credit pack').' ('.number_format($credits).' credits)', 'amount_minor' => $payment->charged_amount_minor]]);
        $this->tracking->purchase($user, $payment);
        $this->notify($user, 'Your Pagezo receipt', ['Thank you. '.number_format($credits).' credits were added to your account.']);
    }

    private function startSubscription(array $d, User $user, Payment $payment, bool $paid): string
    {
        $meta = (array) ($d['metadata'] ?? []);
        $plan = Plan::query()->withTrashed()->find($meta['pz_plan'] ?? $payment->plan_id) ?? throw new RuntimeException('checkout.completed: plan not found');
        $period = ($meta['pz_period'] ?? 'monthly') === 'yearly' ? 'yearly' : 'monthly';
        // Without the id we could never link renewals to this subscription, so fail loudly (the job retries and shows up as failed) instead of guessing.
        $subId = $this->subIdFrom($d) ?? throw new RuntimeException('checkout.completed: subscription id missing from the payload');
        $trial = $plan->trial_days > 0 && ! $user->trial_used_at && ! $paid;

        // customer.subscription.created may have arrived first and already made the row.
        $sub = Subscription::query()->where('bachs_subscription_id', $subId)->first() ?? new Subscription(['user_id' => $user->getKey(), 'bachs_subscription_id' => $subId]);
        $sub->fill(['plan_id' => $plan->getKey(), 'period' => $period, 'currency' => 'USD']);
        if (! $sub->exists) {
            $list = $this->listCents($plan, $period);
            $sub->amount_minor = $list; // the real locked amount arrives with customer.subscription.*; a trial checkout itself charges 0
            $sub->usd_cents = $list;
            $sub->status = $trial ? 'trialing' : 'active';
            $sub->current_period_start = now();
            $sub->current_period_end = $trial ? now()->addDays($plan->trial_days) : now()->add($period === 'yearly' ? '1 year' : '1 month');
            $sub->trial_ends_at = $trial ? now()->addDays($plan->trial_days) : null;
        }
        $sub->save();
        $this->plans->forget();

        $payment->fill(['plan_id' => $plan->getKey(), 'subscription_id' => $sub->getKey(), 'status' => 'succeeded', 'paid_at' => now()])->save();
        if ($trial) {
            $user->forceFill(['trial_used_at' => now()])->save();
        }
        // First credits are granted here (trial start or first paid period); invoice.paid for the same period will see the marker and skip.
        $granted = $this->grantPeriodCredits($sub, $user, $plan, $sub->current_period_start, $trial ? 'trial' : 'first_period', "{$plan->name} plan credits");
        if ($granted) {
            $payment->update(['credits_granted' => (int) $plan->credits_per_period]);
        }
        if ($paid) {
            $this->makeInvoice($payment, $user, [['description' => $plan->name.' plan, '.$period, 'amount_minor' => $payment->charged_amount_minor]]);
            $this->tracking->purchase($user, $payment);
        } else {
            $this->tracking->trialStarted($user, $payment);
        }
        $this->event($sub, $user, $trial ? 'trial_started' : 'subscribed', ['plan' => $plan->slug, 'period' => $period]);
        $this->notifySubscribed($sub, $user, $plan, $trial, $period);

        return 'processed';
    }

    /**
     * Grants the plan credits once per billing period and remembers it in subscription_events.
     * "Once per period" means: no other paid-period grant within ~25 days (monthly) / ~300 days (yearly). That also stops a mid-cycle
     * plan change (whose proration invoice carries a new period_start) from handing out a fresh batch of credits. A trial grant is tracked separately.
     */
    private function grantPeriodCredits(Subscription $sub, User $user, Plan $plan, ?Carbon $periodStart, string $why, string $reason): bool
    {
        $start = $periodStart ?? now();
        $gap = $sub->period === 'yearly' ? 300 : 25;
        $events = SubscriptionEvent::query()->where('subscription_id', $sub->getKey())->where('type', 'credits_granted')->get();
        $done = $why === 'trial'
            ? $events->contains(fn ($e) => ($e->data['why'] ?? null) === 'trial')
            : $events->contains(fn ($e) => ($e->data['why'] ?? null) !== 'trial' && abs(Carbon::parse($e->data['period_start'] ?? '2000-01-01')->diffInDays($start)) < $gap);
        if ($done) {
            return false;
        }
        $this->credits->renewPlanCredits($user, $plan, $reason);
        $this->event($sub, $user, 'credits_granted', ['period_start' => $start->format('Y-m-d\TH:i'), 'why' => $why, 'credits' => $plan->credits_per_period]);

        return true;
    }

    // ---------------------------------------------------------------- invoices (renewals arrive here)

    private function invoicePaid(array $d): string
    {
        $sub = $this->findSub($d) ?? throw new RuntimeException('invoice.paid: subscription not found yet'); // arrived before checkout.completed; the job retries
        $user = $sub->user;
        $cur = strtoupper((string) ($d['currency'] ?? 'USD'));
        $minor = $this->minor($d['amount_paid'] ?? $d['total'] ?? 0, $cur);
        $chargeId = data_get($d, 'charge.id') ?? data_get($d, 'charge_id');
        $invoiceId = data_get($d, 'invoice_id') ?? (str_starts_with((string) data_get($d, 'id'), 'inv_') ? data_get($d, 'id') : null);

        return DB::transaction(function () use ($d, $sub, $user, $cur, $minor, $chargeId, $invoiceId) {
            $dupe = ($chargeId && Payment::query()->where('provider_payment_id', $chargeId)->where('status', '!=', 'open')->exists())
                || ($invoiceId && SubscriptionEvent::query()->where('subscription_id', $sub->getKey())->where('type', 'invoice_paid')->get()->contains(fn ($e) => ($e->data['invoice'] ?? null) === $invoiceId));
            if ($dupe) {
                $this->event($sub, $user, 'invoice_paid_duplicate', ['invoice' => $invoiceId]);
                $this->touchPeriod($sub, $d, 'active');

                return 'ignored';
            }
            $start = $this->time($d['period_start'] ?? null);
            $this->touchPeriod($sub, $d, 'active');
            if ($minor <= 0) {
                return 'processed'; // a zero invoice (trial start) pays nothing
            }

            $payment = Payment::query()->create(['user_id' => $user->getKey(), 'kind' => 'plan', 'plan_id' => $sub->plan_id, 'subscription_id' => $sub->getKey(), 'status' => 'succeeded', 'provider' => 'bachs',
                'provider_payment_id' => $chargeId, 'original_amount_minor' => $minor, 'original_currency' => $cur, 'charged_amount_minor' => $minor, 'charged_currency' => $cur,
                'exchange_rate' => $cur === 'USD' ? 1 : ($this->currency->rates()[$cur] ?? 1), 'usd_cents' => $this->usdCents($minor, $cur), 'paid_at' => now()]);

            $granted = $this->grantPeriodCredits($sub, $user, $sub->plan, $start, 'renewal', "{$sub->plan->name} plan credits");
            $payment->update(['credits_granted' => $granted ? (int) $sub->plan->credits_per_period : 0]);
            $this->makeInvoice($payment, $user, [['description' => $sub->plan->name.' plan, '.$sub->period, 'amount_minor' => $minor]]);
            $this->event($sub, $user, 'invoice_paid', ['invoice' => $invoiceId, 'amount_minor' => $minor]);
            $this->tracking->purchase($user, $payment);

            // The very first payment already got the welcome email from checkout.completed, so only tell the customer about later ones.
            if (! ($sub->created_at && $sub->created_at->gt(now()->subHours(6)))) {
                $amount = number_format($minor / (10 ** $this->currency->money()->decimals($cur)), 2).' '.$cur;
                $next = optional($sub->current_period_end)->format('j M Y');
                if ($granted || (int) $sub->plan->credits_per_period <= 0) {
                    $this->notify($user, 'Your Pagezo plan has renewed', array_values(array_filter([
                        "Your {$sub->plan->name} plan ({$sub->period}) has renewed. We charged $amount.",
                        $granted ? number_format((int) $sub->plan->credits_per_period).' new plan credits were added to your account.' : null,
                        $next ? "Your next renewal is on $next." : null,
                    ])), 'View invoice');
                } else {
                    // A payment that is not a new cycle (for example the proration charge after a plan change).
                    $this->notify($user, 'Your Pagezo payment receipt', ["We received your payment of $amount for your {$sub->plan->name} plan."], 'View invoice');
                }
            }

            return 'processed';
        });
    }

    private function touchPeriod(Subscription $sub, array $d, string $status): void
    {
        if ($sub->status === 'canceled') {
            return; // terminal at Bachs: a payment cannot revive it. (expired/unpaid CAN recover, so those are updated.)
        }
        $sub->fill(['status' => $sub->status === 'cancel_at_period_end' ? 'cancel_at_period_end' : $status, 'current_period_start' => $this->time($d['period_start'] ?? null) ?? $sub->current_period_start,
            'current_period_end' => $this->time($d['period_end'] ?? null) ?? $sub->current_period_end])->save();
        $this->plans->forget();
    }

    private function invoiceFailed(array $d): string
    {
        $sub = $this->findSub($d) ?? throw new RuntimeException('invoice.payment_failed: subscription not found yet');
        if (in_array($sub->status, self::FINAL, true)) {
            return 'ignored';
        }
        $was = $sub->status;
        $sub->update(['status' => 'past_due']);
        $this->plans->forget();
        $next = $this->time($d['next_payment_attempt'] ?? null);
        $this->event($sub, $sub->user, 'payment_failed', ['attempt' => $d['attempt_count'] ?? null, 'next' => $next?->toIso8601String()]);
        if ($was !== 'past_due') { // one email per failed streak; Bachs also emails the customer a card-update link on each retry
            $this->notify($sub->user, 'We could not take your Pagezo payment', [
                'Your latest payment did not go through, so we could not renew your '.$sub->plan->name.' plan.',
                $next ? 'We will try again on '.$next->format('j M Y').'. Please update your card before then.' : 'Please update your card.',
                'If payment keeps failing your account moves to the Free plan. Your files and purchased credits stay safe.',
            ], 'Fix payment');
        }

        return 'processed';
    }

    // ---------------------------------------------------------------- subscription lifecycle

    private function subscriptionChanged(string $type, array $d): string
    {
        $sub = $this->findSub($d);
        $user = $sub?->user ?? $this->userFrom($d);
        if (! $user) {
            throw new RuntimeException("$type: customer not found yet");
        }
        $match = $this->planFromProduct($this->productIdFrom($d));
        if (! $match) {
            // Bachs copies the checkout metadata onto the subscription, so even when the payload's product id is not where we expect it, we still know the plan.
            $meta = (array) ($d['metadata'] ?? []);
            $metaPlan = ($meta['pz_plan'] ?? null) ? Plan::query()->withTrashed()->find($meta['pz_plan']) : null;
            $match = $metaPlan ? [$metaPlan, ($meta['pz_period'] ?? 'monthly') === 'yearly' ? 'yearly' : 'monthly'] : null;
        }
        if (! $sub && ! $match) {
            throw new RuntimeException("$type: nothing to attach to yet"); // created event before checkout.completed; retry
        }
        $sub ??= new Subscription(['user_id' => $user->getKey(), 'bachs_subscription_id' => $this->subIdFrom($d), 'plan_id' => $match[0]->getKey(), 'status' => 'active']);

        $status = strtolower((string) ($d['status'] ?? 'active'));
        $mapped = match (true) {
            $type === 'customer.subscription.deleted', $status === 'canceled' => 'canceled',
            $status === 'unpaid' => 'expired',
            $status === 'past_due' => 'past_due',
            ! empty($d['cancel_at_period_end']) => 'cancel_at_period_end', // before "trialing": a trial that is set to end must show as ending
            $status === 'trialing' => 'trialing',
            default => 'active',
        };
        // Ignore stale events: an older "active" must not undo a later "canceled". (An "expired"/unpaid subscription may legitimately recover.)
        if ($sub->exists && $sub->status === 'canceled' && $mapped !== 'canceled') {
            $this->event($sub, $user, 'stale_event_ignored', ['type' => $type]);

            return 'ignored';
        }
        $was = $sub->exists ? $sub->status : null;
        $oldPlan = $sub->plan_id;
        $cur = strtoupper((string) ($d['currency'] ?? 'USD'));
        $sub->fill(array_filter([
            'plan_id' => $match ? $match[0]->getKey() : null, 'period' => $match[1] ?? null, 'status' => $mapped,
            'current_period_start' => $this->time($d['current_period_start'] ?? null), 'current_period_end' => $this->time($d['current_period_end'] ?? null),
            'trial_ends_at' => $this->time($d['trial_end'] ?? null), 'canceled_at' => $this->time($d['canceled_at'] ?? null),
            'currency' => $cur, 'amount_minor' => isset($d['amount']) ? $this->minor($d['amount'], $cur) : null,
        ], fn ($v) => $v !== null));
        $sub->save();
        $this->plans->forget();
        $this->event($sub, $user, 'subscription_'.$mapped, ['plan_changed' => $oldPlan !== $sub->plan_id, 'event' => $type]);

        // Tell the customer once, on the transition, not on every repeated event.
        if (in_array($mapped, self::FINAL, true) && ! in_array($was, self::FINAL, true)) {
            $this->notifyEnded($user, $sub);
        } elseif ($mapped === 'cancel_at_period_end' && $was !== 'cancel_at_period_end') {
            $this->notify($user, 'Your Pagezo plan will end', ['Your plan stays active until '.optional($sub->current_period_end)->format('j M Y').', then moves to Free.']);
        }

        return 'processed';
    }

    // ---------------------------------------------------------------- refunds

    private function refundPaid(array $d): string
    {
        $payment = Payment::query()->where('provider_payment_id', $d['charge_id'] ?? '-')->first() ?? throw new RuntimeException('refund.paid: payment not found yet');
        $cur = $payment->charged_currency;
        $amount = $this->minor($d['refunded_amount'] ?? $d['requested_amount'] ?? 0, $cur);

        return DB::transaction(function () use ($payment, $amount) {
            $payment->refresh();
            $total = min($payment->charged_amount_minor, (int) $payment->refunded_minor + $amount);
            $full = $total >= $payment->charged_amount_minor;
            $payment->update(['refunded_minor' => $total, 'status' => $full ? 'refunded' : 'partially_refunded']);
            $taken = 0;
            if ($full && $payment->credits_granted > 0) {
                $taken = $this->credits->reversePurchase($payment, config('billing.refund_rule', 'reduce'));
            }
            $this->event($payment->subscription, $payment->user, $full ? 'refunded' : 'partially_refunded', ['payment' => $payment->getKey(), 'amount_minor' => $amount, 'credits_reversed' => $taken]);
            $this->notify($payment->user, 'Your refund was processed', ['We refunded '.number_format($amount / (10 ** $this->currency->money()->decimals($payment->charged_currency)), 2).' '.$payment->charged_currency.'.']);

            return 'processed';
        });
    }

    // ---------------------------------------------------------------- invoice records

    private function makeInvoice(Payment $payment, User $user, array $lines): Invoice
    {
        $existing = Invoice::query()->where('payment_id', $payment->getKey())->first();
        if ($existing) {
            return $existing;
        }
        $year = now()->format('Y');
        $count = Invoice::query()->whereYear('issued_at', (int) $year)->count();
        $number = "PZ-$year-".str_pad((string) ($count + 1), 6, '0', STR_PAD_LEFT);

        return Invoice::query()->create(['user_id' => $user->getKey(), 'payment_id' => $payment->getKey(), 'number' => $number, 'currency' => $payment->charged_currency, 'amount_minor' => $payment->charged_amount_minor,
            'usd_cents' => $payment->usd_cents, 'lines' => $lines, 'billed_to' => array_filter(['name' => $user->billing_name ?: $user->name, 'email' => $user->email, 'address' => $user->billing_address, 'tax_id' => $user->billing_tax_id]), 'issued_at' => now()]);
    }
}