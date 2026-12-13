<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Concerns\CompletesUserLogin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TwoFactorChallengeController extends Controller
{
    use CompletesUserLogin;

    private function pending(Request $request): ?array
    {
        $p = $request->session()->get('login.pending');
        if (! is_array($p) || now()->timestamp - (int) ($p['at'] ?? 0) > 600) {
            $request->session()->forget('login.pending');

            return null;
        }

        return $p;
    }

    public function show(Request $request)
    {
        if (! $this->pending($request)) {
            return redirect()->to(app_route('login'))->with('error', __('Your sign-in session expired. Please log in again.'));
        }

        return view('auth.two-factor');
    }

    public function verify(Request $request, TwoFactorService $tf): RedirectResponse
    {
        $p = $this->pending($request);
        if (! $p) {
            return redirect()->to(app_route('login'))->with('error', __('Your sign-in session expired. Please log in again.'));
        }

        $request->validate(['code' => ['nullable', 'string', 'max:32'], 'recovery_code' => ['nullable', 'string', 'max:32']]);
        $user = User::query()->find($p['id']);
        if (! $user || ! $user->hasTwoFactor() || $user->isSuspended()) {
            $request->session()->forget('login.pending');

            return redirect()->to(app_route('login'))->with('error', __('Please log in again.'));
        }

        $ok = false;
        if (filled($request->input('code'))) {
            $ok = $tf->verify((string) $user->two_factor_secret, (string) $request->input('code'));
        } elseif (filled($request->input('recovery_code'))) {
            $ok = $tf->useRecoveryCode($user, (string) $request->input('recovery_code'));
        }

        if (! $ok) {
            throw ValidationException::withMessages(['code' => __('That code is not valid. Try again or use a recovery code.')]);
        }

        return $this->completeLogin($request, $user, (bool) ($p['remember'] ?? false));
    }
}
