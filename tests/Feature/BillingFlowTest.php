<?php

use App\Models\Feature;
use App\Models\FeaturePause;
use App\Models\FeatureOverride;
use App\Models\Plan;
use App\Models\User;
use App\Services\Billing\BillingProcessor;
use App\Services\CreditService;
use App\Services\FeatureManager;
use App\Services\PlanLimits;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn () => $this->seed());

it('reserves, confirms, releases and refunds credits through the ledger', function () {
    $u = User::factory()->create(['email_verified_at' => now()]);
    $c = app(CreditService::class);
    $c->adjust($u, 100, 'test', 'purchased');
    $r = $c->reserve($u, 30, 'job-1');
    expect($c->balance($u))->toBe(70);
    $c->release($r);
    expect($c->balance($u))->toBe(100);
    $r2 = $c->reserve($u, 30, 'job-2');
    $c->confirm($r2);
    expect($c->balance($u))->toBe(70);
    expect(fn () => $c->reserve($u, 500))->toThrow(\App\Exceptions\InsufficientCredits::class);
});

it('pause beats override, and moving a feature between plans takes effect', function () {
    $u = User::factory()->create();
    $fm = app(FeatureManager::class);
    $feature = Feature::query()->where('key', 'clipper')->first();
    $free = Plan::query()->where('slug', 'free')->first();

    expect($fm->enabled('clipper', $u))->toBeFalse();            // not in Free
    FeatureOverride::query()->create(['user_id' => $u->getKey(), 'feature_id' => $feature->getKey(), 'enabled' => true]);
    $fm->forget();
    expect($fm->enabled('clipper', $u))->toBeTrue();             // override
    FeaturePause::query()->create(['feature_id' => $feature->getKey(), 'scope' => 'all', 'active' => true]);
    $fm->forget();
    expect($fm->enabled('clipper', $u))->toBeFalse();            // pause beats override
    FeaturePause::query()->delete();
    FeatureOverride::query()->delete();
    $fm->setPlanAccess($feature, $free, true, 5);                // move into Free
    expect($fm->enabled('clipper', $u))->toBeTrue();
    expect($fm->limit('clipper', $u))->toBe(5);
});

it('blocks a job over the rolling window cap and says when to retry', function () {
    $u = User::factory()->create();
    $free = Plan::query()->where('slug', 'free')->first();
    $free->update(['limits' => array_merge($free->limits, ['window_jobs' => 2, 'window_hours' => 4])]);
    app(\App\Services\PlanResolver::class)->forget();
    $l = app(PlanLimits::class);
    $l->record($u, 'jobs', 1);
    $l->record($u, 'jobs', 1);
    try {
        $l->assertCanStart($u, 'jobs', 1);
        $this->fail('expected LimitReached');
    } catch (\App\Exceptions\LimitReached $e) {
        expect($e->retryAfterSeconds)->toBeGreaterThan(0)->toBeLessThanOrEqual(4 * 3600);
    }
});

it('grants pack credits once, even if the same webhook is processed twice, and reverses them on refund', function () {
    $u = User::factory()->create(['email_verified_at' => now(), 'bachs_customer_id' => 'cust_1']);
    $pack = \App\Models\CreditPack::query()->first();
    $payment = \App\Models\Payment::query()->create(['user_id' => $u->getKey(), 'kind' => 'pack', 'credit_pack_id' => $pack->getKey(), 'status' => 'open', 'provider' => 'bachs', 'provider_checkout_id' => 'chk_1',
        'original_amount_minor' => 500, 'original_currency' => 'USD', 'charged_amount_minor' => 500, 'charged_currency' => 'USD', 'exchange_rate' => 1, 'usd_cents' => 500]);
    $before = app(CreditService::class)->balance($u);
    $data = ['checkout_id' => 'chk_1', 'mode' => 'payment', 'payment_status' => 'paid', 'amount' => '5.00', 'currency' => 'USD', 'reference' => $payment->getKey(), 'customer' => ['customer_id' => 'cust_1'], 'charge' => ['id' => 'ch_1'], 'metadata' => ['pz_user' => $u->getKey()]];
    $p = app(BillingProcessor::class);
    $p->handle('checkout.completed', $data);
    $p->handle('checkout.completed', $data);
    $gain = $pack->credits + $pack->bonus_credits;
    expect(app(CreditService::class)->balance($u))->toBe($before + $gain);

    $p->handle('refund.paid', ['refund_id' => 'ref_1', 'charge_id' => 'ch_1', 'refunded_amount' => '5.00']);
    expect($payment->fresh()->status)->toBe('refunded');
    expect(app(CreditService::class)->balance($u))->toBe($before);
});

it('rejects a webhook with a bad signature and stores a good one once', function () {
    config(['billing.bachs.webhook_secret' => 'whsec']);
    $body = json_encode(['id' => 'evt_9', 'type' => 'noop.event', 'data' => []]);
    $this->call('POST', '/webhooks/bachs', [], [], [], ['HTTP_X_BACHS_SIGNATURE_V2' => 't='.time().',v1=bad', 'CONTENT_TYPE' => 'application/json'], $body)->assertStatus(400);
    $ts = time();
    $h = ['HTTP_X_BACHS_SIGNATURE_V2' => "t=$ts,v1=".hash_hmac('sha256', $ts.'.'.$body, 'whsec'), 'CONTENT_TYPE' => 'application/json'];
    $this->call('POST', '/webhooks/bachs', [], [], [], $h, $body)->assertOk();
    $this->call('POST', '/webhooks/bachs', [], [], [], $h, $body)->assertOk();
    expect(\App\Models\WebhookEvent::query()->where('event_id', 'evt_9')->count())->toBe(1);
});
