<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Request;

/** Decides which part of the product a request host belongs to. Every host comes from .env. */
class HostResolver
{
    /** @return list<string> subset of marketing, app, admin */
    public function kinds(string $host): array
    {
        $host = strtolower($host);
        $admin = strtolower((string) config('pagezo.admin_host'));

        if ($host === $admin) {
            return ['admin'];
        }

        $kinds = [];
        if ($host === strtolower((string) config('pagezo.app_host'))) {
            $kinds[] = 'app';
        }

        $bare = str_starts_with($host, 'www.') ? substr($host, 4) : $host;
        foreach ((array) config('pagezo.domains') as $domain) {
            if ($bare === strtolower($domain)) {
                $kinds[] = 'marketing';
                break;
            }
        }

        if ($kinds === [] && config('pagezo.allow_unknown_hosts')) {
            return ['marketing', 'app'];
        }

        return $kinds;
    }

    public function isAdmin(Request $request): bool
    {
        return in_array('admin', $this->kinds($request->getHost()), true);
    }

    public function allows(Request $request, array $wanted): bool
    {
        return array_intersect($wanted, $this->kinds($request->getHost())) !== [];
    }
}
