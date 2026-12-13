<?php

declare(strict_types=1);

namespace App\Services\Tracking\Drivers;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

/** Meta Conversions API: POST https://graph.facebook.com/{version}/{dataset_id}/events. event_id is our UUID, for de-duplication. */
class MetaDriver implements Driver
{
    public function configured(): bool
    {
        return filled(config('tracking.platforms.meta.dataset_id')) && filled(config('tracking.platforms.meta.access_token'));
    }

    public function send(Collection $rows, bool $test = false): array
    {
        $c = config('tracking.platforms.meta');
        $data = $rows->map(function ($r) use ($c) {
            $p = $r->payload;
            $u = $p['user'] ?? [];
            $event = [
                'event_name' => $c['event_names'][$p['event']] ?? $p['event'], 'event_time' => $p['time'], 'event_id' => $r->event_uuid, 'action_source' => 'website', 'event_source_url' => $p['url'],
                'user_data' => array_filter(['em' => isset($u['em']) ? [$u['em']] : null, 'ph' => isset($u['ph']) ? [$u['ph']] : null, 'external_id' => isset($u['external_id']) ? [$u['external_id']] : null,
                    'fbc' => $u['fbc'] ?? null, 'client_ip_address' => $u['ip'] ?? null, 'client_user_agent' => $u['ua'] ?? null]),
            ];
            if (isset($p['value_usd_cents'])) {
                $event['custom_data'] = ['currency' => 'USD', 'value' => round($p['value_usd_cents'] / 100, 2)];
            }

            return $event;
        })->values()->all();

        $body = ['data' => $data];
        if ($code = $c['test_event_code']) {
            $body['test_event_code'] = $code;
        }
        $res = Http::timeout(15)->post("https://graph.facebook.com/{$c['api_version']}/{$c['dataset_id']}/events?access_token=".urlencode((string) $c['access_token']), $body);

        return $rows->mapWithKeys(fn ($r) => [$r->getKey() => ['ok' => $res->successful(), 'retry' => $res->serverError() || $res->status() === 429, 'response' => $res->json() ?? $res->body()]])->all();
    }
}
