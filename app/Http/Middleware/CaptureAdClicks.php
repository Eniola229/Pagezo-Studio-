<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\Tracking\AdClicks;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/** Saves ad click ids from the URL, and keeps the signed-in user's last IP and browser current for server-side matching. */
class CaptureAdClicks
{
    public function __construct(private readonly AdClicks $clicks) {}

    public function handle(Request $request, Closure $next): Response
    {
        $new = $request->isMethod('GET') ? $this->clicks->fromUrl($request) : [];
        if ($new) {
            Cookie::queue(Cookie::make(AdClicks::COOKIE, json_encode(array_merge($this->clicks->saved($request), $new)), 60 * 24 * 90, '/', config('pagezo.cookie_domain') ?: null, $request->isSecure(), true, false, 'lax'));
        }
        $user = $request->user();
        if ($user && $request->hasSession() && $request->session()->get('pz_ip') !== $request->ip()) {
            $user->forceFill(['last_ip' => $request->ip(), 'last_ua' => mb_substr((string) $request->userAgent(), 0, 250)])->saveQuietly();
            $request->session()->put('pz_ip', $request->ip());
        }

        return $next($request);
    }
}
