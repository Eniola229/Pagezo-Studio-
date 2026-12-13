<?php

declare(strict_types=1);

namespace App\Services\Tracking;

use App\Models\User;
use Illuminate\Http\Request;

/** Remembers twclid / fbclid / ttclid from the landing URL in a first-party cookie (90 days) and copies them onto the account at sign-up. */
class AdClicks
{
    public const COOKIE = 'pz_ads';

    /** @return array<string,string> */
    public function fromUrl(Request $request): array
    {
        $found = [];
        foreach (['twclid', 'fbclid', 'ttclid'] as $key) {
            $v = (string) $request->query($key, '');
            if ($v !== '' && strlen($v) <= 300 && preg_match('/^[\w\-\.\~]+$/', $v)) {
                $found[$key] = $v;
            }
        }
        if (isset($found['fbclid'])) {
            $found['fbc'] = 'fb.1.'.(int) (microtime(true) * 1000).'.'.$found['fbclid']; // Meta's documented _fbc format
        }

        return $found;
    }

    public function saved(Request $request): array
    {
        $raw = (string) $request->cookie(self::COOKIE, '');
        $data = $raw !== '' ? json_decode($raw, true) : [];

        return is_array($data) ? array_intersect_key($data, array_flip(['twclid', 'fbclid', 'ttclid', 'fbc'])) : [];
    }

    public function fill(User $user, ?Request $request): void
    {
        if (! $request) {
            return;
        }
        $data = $this->saved($request);
        foreach (['twclid', 'fbclid', 'ttclid', 'fbc'] as $k) {
            if (isset($data[$k]) && blank($user->{$k})) {
                $user->{$k} = $data[$k];
            }
        }
        $user->ttp = $user->ttp ?: (string) $request->cookie('_ttp', '') ?: null;
        $user->last_ip = $request->ip();
        $user->last_ua = mb_substr((string) $request->userAgent(), 0, 250);
    }
}
