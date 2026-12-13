<?php

declare(strict_types=1);

namespace App\Services\Billing;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Bachs.io REST client, built from https://docs.bachs.io.
 *  POST   /v1/products                               -> create a (recurring) product
 *  POST   /v1/checkout-sessions                      -> {checkout_id, checkout_url, status, expires_at}
 *  GET    /v1/subscriptions/{id}                     -> subscription object
 *  DELETE /v1/subscriptions/{id}   {cancel_at_period_end, reason}
 *  PATCH  /v1/subscriptions/{id}   {product_id, proration_behavior}
 *  POST   /v1/customers/{id}/portal-sessions         -> {id, url}
 * Auth: Authorization: Bearer <key>. Money is a decimal string ("29.00"), never minor units.
 * Subscriptions can only be created by a checkout for a product that has a billing_cycle; there is no create-subscription call.
 */
class BachsGateway implements Gateway
{
    private function http(): PendingRequest
    {
        $cfg = config('billing.bachs');
        if (blank($cfg['api_key'])) {
            throw new RuntimeException('BACHS_API_KEY is not set.');
        }

        // Retry only when the connection itself failed. Retrying a 4xx is pointless and retrying a POST after a 5xx could create twice.
        return Http::baseUrl($cfg['urls'][$cfg['mode']] ?? $cfg['urls']['sandbox'])
            ->withToken($cfg['api_key'])->acceptJson()->asJson()->timeout((int) $cfg['timeout'])
            ->retry(2, 300, fn ($e) => $e instanceof ConnectionException, throw: false);
    }

    private function fail(string $what, Response $res): never
    {
        $detail = $res->json('detail') ?? $res->json('message') ?? $res->json('error.message');
        $detail = is_string($detail) ? $detail : mb_substr($res->body(), 0, 300);

        throw new RuntimeException("Bachs $what failed (HTTP {$res->status()}): $detail");
    }

    public function createCheckout(Payment $payment, User $user, array $cart, array $meta): array
    {
        $body = [
            ...(isset($cart['pricing']) ? ['pricing' => $cart['pricing']] : ['product_cart' => $cart]),
            'customer' => $user->bachs_customer_id ? ['customer_id' => $user->bachs_customer_id] : array_filter(['email' => $user->email, 'name' => $user->name]),
            // NOTE: Bachs refuses localhost / private addresses for these URLs, even in the sandbox. In local development set APP_URL to a public tunnel (ngrok, Cloudflare Tunnel...).
            'success_url' => app_route('app.billing', ['checkout' => 'success']),
            'cancel_url' => app_route('app.billing', ['checkout' => 'cancelled']),
            'reference' => (string) $payment->getKey(),
            'metadata' => $meta, // for a subscription checkout Bachs copies this onto the subscription
            'expires_in_minutes' => (int) config('billing.checkout_expires_minutes'),
        ];
        if ($payment->kind === 'plan') {
            $body['billing_currency'] = 'USD'; // subscriptions bill USD cards only
        } elseif ($payment->original_currency !== 'USD') {
            $body['billing_currency'] = $payment->original_currency;
        }

        $res = $this->http()->post('/v1/checkout-sessions', $body);
        if (! $res->successful() || ! $res->json('checkout_url')) {
            $this->fail('checkout', $res);
        }

        return ['id' => (string) $res->json('checkout_id'), 'url' => (string) $res->json('checkout_url')];
    }

    public function createRecurringProduct(string $name, string $usdAmount, string $interval, int $trialDays = 0): string
    {
        $body = [
            'name' => $name,
            'price' => ['price_type' => 'fixed', 'currency' => 'USD', 'amount' => $usdAmount],
            'billing_cycle' => ['interval' => $interval, 'frequency' => 1],
        ];
        if ($trialDays > 0) {
            $body['trial_period'] = ['interval' => 'day', 'frequency' => $trialDays];
        }

        $res = $this->http()->post('/v1/products', $body);
        $id = $res->json('product_id') ?? $res->json('id'); // the docs page for the product object is empty, so either key is accepted
        if (! $res->successful() || ! $id) {
            $this->fail('product creation', $res);
        }

        return (string) $id;
    }

    public function fetchSubscription(Subscription $subscription): ?array
    {
        $res = $this->http()->get('/v1/subscriptions/'.$subscription->bachs_subscription_id);
        if ($res->status() === 404) {
            return null;
        }
        if (! $res->successful()) {
            $this->fail('subscription lookup', $res);
        }
        $json = (array) $res->json();

        return is_array($json['data'] ?? null) ? $json['data'] : $json;
    }

    public function cancelSubscription(Subscription $subscription, bool $atPeriodEnd, ?string $reason = null): void
    {
        $res = $this->http()->send('DELETE', '/v1/subscriptions/'.$subscription->bachs_subscription_id, ['json' => array_filter(['cancel_at_period_end' => $atPeriodEnd, 'reason' => $reason ? mb_substr($reason, 0, 255) : null], fn ($v) => $v !== null)]);
        if (! $res->successful()) {
            $this->fail('cancel', $res);
        }
    }

    public function changeSubscription(Subscription $subscription, string $productId, string $proration = 'invoice_now'): void
    {
        $res = $this->http()->patch('/v1/subscriptions/'.$subscription->bachs_subscription_id, ['product_id' => $productId, 'proration_behavior' => $proration]);
        if (! $res->successful()) {
            $this->fail('plan change', $res);
        }
    }

    public function portalUrl(User $user): ?string
    {
        if (! $user->bachs_customer_id) {
            return null;
        }
        $res = $this->http()->post('/v1/customers/'.$user->bachs_customer_id.'/portal-sessions');

        return $res->successful() ? $res->json('url') : null;
    }
}