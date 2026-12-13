<?php

declare(strict_types=1);

namespace App\Services\Billing;

/**
 * Bachs signature check (docs.bachs.io, Webhooks). Signed string is "{timestamp}.{raw_body}", HMAC-SHA256 with the endpoint secret, hex.
 * Preferred header X-Bachs-Signature-V2: "t=<ts>,v1=<sig>[,v1=<sig2>]". Fallback: X-Bachs-Timestamp + X-Bachs-Signature.
 * Compared in constant time; timestamps older than the tolerance (300 s) are refused to stop replays.
 * Always pass the RAW request body ($request->getContent()), never re-encoded JSON.
 */
class WebhookVerifier
{
    public function verify(string $rawBody, ?string $v2, ?string $timestamp, ?string $signature, string $secret, ?int $now = null): bool
    {
        if ($secret === '') {
            return false;
        }
        $now ??= time();
        $tolerance = (int) config('billing.bachs.webhook_tolerance', 300);
        $candidates = [];

        if ($v2) {
            $ts = null;
            foreach (explode(',', $v2) as $part) {
                [$k, $v] = array_pad(explode('=', trim($part), 2), 2, '');
                if ($k === 't') {
                    $ts = $v;
                } elseif ($k === 'v1') {
                    $candidates[] = $v;
                }
            }
            $timestamp = $ts ?? $timestamp;
        } elseif ($signature) {
            $candidates[] = $signature;
        }

        if (! $candidates || ! $timestamp || ! ctype_digit((string) $timestamp) || abs($now - (int) $timestamp) > $tolerance) {
            return false;
        }
        $expected = hash_hmac('sha256', $timestamp.'.'.$rawBody, $secret);
        foreach ($candidates as $candidate) {
            if (hash_equals($expected, strtolower($candidate))) {
                return true;
            }
        }

        return false;
    }
}