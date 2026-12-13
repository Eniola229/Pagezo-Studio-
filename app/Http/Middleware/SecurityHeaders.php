<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        app()->instance('csp.nonce', $nonce);
        View::share('cspNonce', $nonce);

        /** @var Response $response */
        $response = $next($request);

        $cdn = $this->mediaHosts();
        $cdnList = implode(' ', $cdn);

        $csp = [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob: {$cdnList}",
            "media-src 'self' blob: {$cdnList}",
            "font-src 'self' data:",
            "connect-src 'self' {$cdnList}",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self' ".config('billing.checkout_hosts'),
            "frame-ancestors 'none'",
        ];
        if (app()->isProduction()) {
            $csp[] = 'upgrade-insecure-requests';
        }

        $headers = [
            'Content-Security-Policy' => implode('; ', $csp),
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            // Camera, microphone and screen capture are opened only on the recorder pages (Phase 5).
            'Permissions-Policy' => 'camera=(), microphone=(), display-capture=(), geolocation=(), payment=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
        ];
        if ($request->isSecure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value);
        }
        $response->headers->remove('X-Powered-By');

        return $response;
    }

    /** @return list<string> */
    private function mediaHosts(): array
    {
        $hosts = ['https://*.r2.cloudflarestorage.com'];
        foreach ([config('filesystems.disks.r2_public.url'), config('filesystems.disks.r2.endpoint')] as $url) {
            $host = $url ? parse_url((string) $url, PHP_URL_HOST) : null;
            if ($host) {
                $hosts[] = 'https://'.$host;
            }
        }

        return array_values(array_unique($hosts));
    }
}
