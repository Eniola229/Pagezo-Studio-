<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Signs out suspended users and sessions that were invalidated (password change, force logout). */
class EnsureUserActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        if ($user) {
            if ($user->isSuspended()) {
                return $this->logout($request, 'Your account is suspended. Check your email for the reason or contact support.');
            }

            $version = $request->session()->get('pz_sv');
            if ($version === null) {
                $request->session()->put('pz_sv', $user->session_version);
            } elseif ((int) $version !== (int) $user->session_version) {
                return $this->logout($request, 'You were signed out. Please sign in again.');
            }
        }

        return $next($request);
    }

    private function logout(Request $request, string $message): Response
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to(app_route('login'))->with('error', $message);
    }
}
