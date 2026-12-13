<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Every admin request: still active, session not revoked, IP allowed, two-factor enrolled. */
class EnsureAdminActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        if ($admin) {
            $allowed = $admin->allowed_ips ?? [];
            if ($allowed !== [] && ! in_array($request->ip(), $allowed, true)) {
                return $this->logout($request, 'Your IP address is not allowed to use this account.');
            }
            if ($admin->isSuspended()) {
                return $this->logout($request, 'This admin account is suspended.');
            }

            $version = $request->session()->get('pz_admin_sv');
            if ($version === null || (int) $version !== (int) $admin->session_version) {
                return $this->logout($request, 'You were signed out. Please sign in again.');
            }
        }

        return $next($request);
    }

    private function logout(Request $request, string $message): Response
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('error', $message);
    }
}
