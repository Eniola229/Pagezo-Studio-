<?php

declare(strict_types=1);

namespace App\Services\Tracking\Drivers;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

/** TikTok Events API (web): POST business-api.tiktok.com/open_api/v1.3/event/track/ with the Access-Token header. */
class TikTokDriver implements Driver
{
    public function configured(): bool
    {
        return filled(config('tracking.platforms.tiktok.pixel_code')) && filled(config('tracking.platforms.tiktok.access_token'));
    }

    public function send(Collection $rows, bool $test = false): array
    {
        $c = config('tracking.platforms.tiktok');
        $data = $rows->map(function ($r) use ($c) {
            $p = $r->payload;
            $u = $p['user'] ?? [];

            return array_filter([
                'event' => $c['event_names'][$p['event']] ?? $p['event'], 'event_time' => $p['time'], 'event_id' => $r->event_uuid,
                'user' => array_filter(['email' => $u['em'] ?? null, 'phone_number' => $u['ph'] ?? null, 'external_id' => $u['external_id'] ?? null, 'ttclid' => $u['ttclid'] ?? null, 'ttp' => $u['ttp'] ?? null, 'ip' => $u['ip'] ?? null, 'user_agent' => $u['ua'] ?? null]),
                'properties' => isset($p['value_usd_cents']) ? ['currency' => 'USD', 'value' => round($p['value_usd_cents'] / 100, 2)] : null,
                'page' => ['url' => $p['url']],
            ]);
        })->values()->all();

        $res = Http::withHeaders(['Access-Token' => (string) $c['access_token']])->timeout(15)->post($c['api_url'], ['event_source' => 'web', 'event_source_id' => $c['pixel_code'], 'data' => $data]);
        $ok = $res->successful() && (int) $res->json('code', 0) === 0;

        return $rows->mapWithKeys(fn ($r) => [$r->getKey() => ['ok' => $ok, 'retry' => $res->serverError() || $res->status() === 429, 'response' => $res->json() ?? $res->body()]])->all();
    }
}
