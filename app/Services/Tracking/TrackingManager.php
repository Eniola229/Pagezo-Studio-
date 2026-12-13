<?php

declare(strict_types=1);

namespace App\Services\Tracking;

use App\Models\Payment;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Services\SettingsService;
use Illuminate\Support\Str;

/**
 * Queues server-side conversion events. Nothing is sent from the browser.
 * Rules: honour the user's opt-out; admin switches by platform, by event and by region; one UUID per event
 * (sent as event_id / conversion_id so a platform never counts it twice); emails and phones are SHA-256 hashed (trimmed, lowercased) before storage.
 */
class TrackingManager
{
    public const PLATFORMS = ['meta', 'tiktok', 'x'];

    public function __construct(private readonly SettingsService $settings) {}

    public function hash(?string $value, bool $phone = false): ?string
    {
        $value = trim(mb_strtolower((string) $value));
        if ($phone) {
            $value = preg_replace('/\D+/', '', $value) ?? '';
        }

        return $value === '' ? null : hash('sha256', $value);
    }

    public function platformOn(string $p): bool
    {
        return (bool) $this->settings->get("tracking.$p.enabled", false);
    }

    public function eventOn(string $p, string $event): bool
    {
        return (bool) $this->settings->get("tracking.$p.event.$event", true);
    }

    /** Region switch per platform: all | only (listed countries) | except (listed countries). */
    public function regionAllows(string $p, ?string $country): bool
    {
        $mode = (string) $this->settings->get("tracking.$p.region_mode", 'all');
        $list = array_filter(array_map(fn ($c) => strtoupper(trim($c)), explode(',', (string) $this->settings->get("tracking.$p.regions", ''))));
        $country = strtoupper((string) $country);

        return match ($mode) {
            'only' => $country !== '' && in_array($country, $list, true),
            'except' => $country === '' || ! in_array($country, $list, true),
            default => true,
        };
    }

    public function signup(User $user): void
    {
        $this->track('signup', $user);
    }

    public function trialStarted(User $user, Payment $payment): void
    {
        $this->track('trial_started', $user, ['value_usd_cents' => 0, 'order_id' => $payment->getKey()]);
    }

    public function purchase(User $user, Payment $payment): void
    {
        $this->track('purchase', $user, ['value_usd_cents' => (int) $payment->usd_cents, 'currency' => 'USD', 'order_id' => $payment->getKey()], $payment->getKey());
    }

    /** @param string|null $uuidSeed same seed gives the same event UUID, so a repeated call can never create a second event */
    public function track(string $event, User $user, array $extra = [], ?string $uuidSeed = null, ?string $url = null): void
    {
        $uuid = $uuidSeed ? $this->stableUuid($uuidSeed.'|'.$event) : (string) Str::uuid();
        $payload = array_merge($extra, [
            'event' => $event, 'time' => time(), 'url' => $url ?: url('/'),
            'user' => array_filter([
                'em' => $this->hash($user->email), 'ph' => $this->hash($user->phone, true), 'external_id' => $this->hash((string) $user->getKey()),
                'twclid' => $user->twclid, 'fbclid' => $user->fbclid, 'ttclid' => $user->ttclid, 'fbc' => $user->fbc, 'ttp' => $user->ttp, 'ip' => $user->last_ip, 'ua' => $user->last_ua,
            ]),
        ]);

        foreach (self::PLATFORMS as $p) {
            if (! $this->platformOn($p) || ! $this->eventOn($p, $event)) {
                continue;
            }
            $skip = $user->tracking_opt_out ? 'user_opt_out' : (! $this->regionAllows($p, $user->country) ? 'region_off' : null);
            TrackingEvent::query()->firstOrCreate(['platform' => $p, 'event_uuid' => $uuid], [
                'user_id' => $user->getKey(), 'event' => $event, 'country' => $user->country, 'status' => $skip ? 'skipped' : 'queued', 'skip_reason' => $skip, 'payload' => $skip ? null : $payload,
            ]);
        }
    }

    private function stableUuid(string $seed): string
    {
        $h = md5($seed);

        return sprintf('%s-%s-4%s-a%s-%s', substr($h, 0, 8), substr($h, 8, 4), substr($h, 13, 3), substr($h, 17, 3), substr($h, 20, 12));
    }
}
