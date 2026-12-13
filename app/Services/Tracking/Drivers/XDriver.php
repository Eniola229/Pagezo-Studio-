<?php

declare(strict_types=1);

namespace App\Services\Tracking\Drivers;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

/**
 * X Conversions API: POST https://ads-api.x.com/{version}/measurement/conversions/{pixel_id}, signed with OAuth 1.0a.
 * conversion_id is our UUID (X de-duplicates on it). Rows with no twclid and no hashed email are skipped by the caller as unmatched.
 */
class XDriver implements Driver
{
    public function configured(): bool
    {
        $c = config('tracking.platforms.x');

        return filled($c['pixel_id']) && filled($c['consumer_key']) && filled($c['consumer_secret']) && filled($c['access_token']) && filled($c['access_secret']);
    }

    public function send(Collection $rows, bool $test = false): array
    {
        $c = config('tracking.platforms.x');
        $url = "https://ads-api.x.com/{$c['api_version']}/measurement/conversions/{$c['pixel_id']}";
        $out = [];
        $conversions = [];
        $sent = [];
        foreach ($rows as $r) {
            $p = $r->payload;
            $eventId = $c['event_ids'][$p['event']] ?? null;
            $u = $p['user'] ?? [];
            $ids = array_values(array_filter([isset($u['twclid']) ? ['twclid' => $u['twclid']] : null, isset($u['em']) ? ['hashed_email' => $u['em']] : null, isset($u['ph']) ? ['hashed_phone_number' => $u['ph']] : null]));
            if (! $eventId || ! $ids) {
                $out[$r->getKey()] = ['ok' => false, 'retry' => false, 'response' => $eventId ? 'No identifiers to match' : 'No X event ID configured for '.$p['event']];

                continue;
            }
            $conv = ['conversion_time' => gmdate('c', $p['time']), 'event_id' => $eventId, 'identifiers' => $ids, 'conversion_id' => $r->event_uuid];
            if (isset($p['value_usd_cents']) && $p['value_usd_cents'] > 0) {
                $conv['value'] = number_format($p['value_usd_cents'] / 100, 2, '.', '');
                $conv['price_currency'] = 'USD';
            }
            $conversions[] = $conv;
            $sent[] = $r;
        }
        if ($conversions) {
            $res = Http::withHeaders(['Authorization' => $this->oauth('POST', $url, $c)])->timeout(15)->post($url, ['conversions' => $conversions]);
            foreach ($sent as $r) {
                $out[$r->getKey()] = ['ok' => $res->successful(), 'retry' => $res->serverError() || $res->status() === 429, 'response' => $res->json() ?? $res->body()];
            }
        }

        return $out;
    }

    /** OAuth 1.0a (HMAC-SHA1). The JSON body is not part of the signature base string. */
    private function oauth(string $method, string $url, array $c): string
    {
        $o = ['oauth_consumer_key' => $c['consumer_key'], 'oauth_nonce' => bin2hex(random_bytes(16)), 'oauth_signature_method' => 'HMAC-SHA1', 'oauth_timestamp' => (string) time(), 'oauth_token' => $c['access_token'], 'oauth_version' => '1.0'];
        ksort($o);
        $pairs = [];
        foreach ($o as $k => $v) {
            $pairs[] = rawurlencode($k).'='.rawurlencode($v);
        }
        $base = $method.'&'.rawurlencode($url).'&'.rawurlencode(implode('&', $pairs));
        $o['oauth_signature'] = base64_encode(hash_hmac('sha1', $base, rawurlencode($c['consumer_secret']).'&'.rawurlencode($c['access_secret']), true));
        $parts = [];
        foreach ($o as $k => $v) {
            $parts[] = rawurlencode($k).'="'.rawurlencode($v).'"';
        }

        return 'OAuth '.implode(', ', $parts);
    }
}
