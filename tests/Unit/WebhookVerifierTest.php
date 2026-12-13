<?php

use App\Services\Billing\WebhookVerifier;

it('accepts a valid V2 signature and rejects tampering, old timestamps and missing secret', function () {
    $v = new WebhookVerifier;
    $body = '{"id":"evt_1","type":"invoice.paid"}';
    $ts = 1_700_000_000;
    $sig = hash_hmac('sha256', $ts.'.'.$body, 'whsec');

    expect($v->verify($body, "t=$ts,v1=$sig", null, null, 'whsec', $ts + 10))->toBeTrue();
    expect($v->verify($body.'x', "t=$ts,v1=$sig", null, null, 'whsec', $ts + 10))->toBeFalse();
    expect($v->verify($body, "t=$ts,v1=$sig", null, null, 'whsec', $ts + 301))->toBeFalse();
    expect($v->verify($body, null, (string) $ts, $sig, 'whsec', $ts))->toBeTrue();
    expect($v->verify($body, "t=$ts,v1=$sig", null, null, '', $ts))->toBeFalse();
});
