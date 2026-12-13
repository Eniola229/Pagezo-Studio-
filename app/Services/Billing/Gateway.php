<?php

declare(strict_types=1);

namespace App\Services\Billing;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;

interface Gateway
{
    /** Create a hosted checkout for the payment row. Returns the URL to send the customer to and the provider checkout id. */
    public function createCheckout(Payment $payment, User $user, array $cart, array $meta): array; // ['id' => ..., 'url' => ...]

    /** Cancel at period end (true) or immediately (false). */
    public function cancelSubscription(Subscription $subscription, bool $atPeriodEnd, ?string $reason = null): void;

    /** Move the subscription to another product. */
    public function changeSubscription(Subscription $subscription, string $productId, string $proration = 'invoice_now'): void;

    /** URL of the provider's customer portal (card updates), or null when not available. */
    public function portalUrl(User $user): ?string;

    /** Create a recurring product in the provider's catalog and return its id. Subscriptions can only be sold through such a product. */
    public function createRecurringProduct(string $name, string $usdAmount, string $interval, int $trialDays = 0): string;

    /**
     * Fetch the provider's current copy of a subscription.
     * Returns null when the provider says it does not exist (404); throws on any other failure so callers never mistake an outage for "gone".
     */
    public function fetchSubscription(Subscription $subscription): ?array;
}