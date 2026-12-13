<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Shared by password login, the 2FA challenge and Google sign-in so every path ends the same way. */
trait CompletesUserLogin
{
    protected function completeLogin(Request $request, User $user, bool $remember = false): RedirectResponse
    {
        Auth::guard('web')->login($user, $remember);
        $request->session()->regenerate();
        $request->session()->put('pz_sv', $user->session_version);
        $request->session()->forget(['login.pending']);

        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->save();

        return redirect()->intended(app_route('app.home'));
    }

    /** Send the user to the 2FA step, or finish the login straight away if they have no 2FA. */
    protected function loginOrChallenge(Request $request, User $user, bool $remember = false): RedirectResponse
    {
        if ($user->hasTwoFactor()) {
            $request->session()->regenerate();
            $request->session()->put('login.pending', ['id' => $user->getKey(), 'remember' => $remember, 'at' => now()->timestamp]);

            return redirect()->to(app_route('two-factor.challenge'));
        }

        return $this->completeLogin($request, $user, $remember);
    }

    protected function suspendedMessage(User $user): string
    {
        $msg = __('Your account is suspended.');
        if (filled($user->suspended_reason)) {
            $msg .= ' '.__('Reason: :reason', ['reason' => $user->suspended_reason]);
        }

        return $msg.' '.__('Contact support if you think this is a mistake.');
    }
}
