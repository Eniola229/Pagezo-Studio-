<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\AuditLogger;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Step 2 of 2. Two-factor is mandatory for every admin: enrol first if not yet set up, otherwise challenge. */
class TwoFactorController extends Controller
{
    private const PENDING_MINUTES = 10;

    public function __construct(private readonly TwoFactorService $twoFactor, private readonly AuditLogger $audit) {}

    public function challenge(Request $request): View|RedirectResponse
    {
        $admin = $this->pending($request);
        if (! $admin) {
            return $this->restart();
        }
        if (! $admin->hasTwoFactor()) {
            return redirect()->route('admin.two-factor.setup');
        }

        return view('admin.auth.two-factor', ['email' => $admin->email]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $admin = $this->pending($request);
        if (! $admin || ! $admin->hasTwoFactor()) {
            return $this->restart();
        }

        $data = $request->validate(['code' => ['nullable', 'string', 'max:32'], 'recovery_code' => ['nullable', 'string', 'max:32']]);
        $valid = false;

        if (! empty($data['code'])) {
            $valid = $this->twoFactor->verify((string) $admin->two_factor_secret, $data['code']);
        } elseif (! empty($data['recovery_code'])) {
            $valid = $this->twoFactor->useRecoveryCode($admin, $data['recovery_code']);
            if ($valid) {
                $this->audit->log('admin.recovery_code_used', $admin);
            }
        }

        if (! $valid) {
            $this->audit->log('admin.2fa_failed', $admin);
            throw ValidationException::withMessages([empty($data['recovery_code']) ? 'code' : 'recovery_code' => 'That code is not valid. Check the code and try again.']);
        }

        return $this->complete($request, $admin);
    }

    public function setup(Request $request): View|RedirectResponse
    {
        $admin = $this->pending($request);
        if (! $admin) {
            return $this->restart();
        }
        if ($admin->hasTwoFactor()) {
            return redirect()->route('admin.two-factor.challenge');
        }

        // The secret lives in the session until the admin proves they can generate a code.
        $secret = $request->session()->get('admin.2fa_secret');
        if (! $secret) {
            $secret = $this->twoFactor->newSecret();
            $request->session()->put('admin.2fa_secret', $secret);
        }

        return view('admin.auth.two-factor-setup', ['secret' => $secret, 'qr' => $this->twoFactor->qrSvg($admin->email, $secret), 'email' => $admin->email]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        $admin = $this->pending($request);
        if (! $admin) {
            return $this->restart();
        }
        $secret = $request->session()->get('admin.2fa_secret');
        $data = $request->validate(['code' => ['required', 'string', 'max:12']]);

        if (! $secret || ! $this->twoFactor->verify($secret, $data['code'])) {
            throw ValidationException::withMessages(['code' => 'That code is not valid. Scan the QR code again and enter the current 6-digit code.']);
        }

        $admin->forceFill(['two_factor_secret' => $secret, 'two_factor_confirmed_at' => now()])->save();
        $codes = $this->twoFactor->issueRecoveryCodes($admin);
        $request->session()->forget('admin.2fa_secret');
        $this->audit->log('admin.2fa_enabled', $admin);

        // The codes are shown once, on the first page after sign-in.
        $request->session()->flash('recovery_codes', $codes);

        return $this->complete($request, $admin);
    }

    private function pending(Request $request): ?Admin
    {
        $p = $request->session()->get('admin.pending');
        if (! is_array($p) || (now()->timestamp - (int) ($p['at'] ?? 0)) > self::PENDING_MINUTES * 60) {
            $request->session()->forget(['admin.pending', 'admin.2fa_secret']);

            return null;
        }
        $admin = Admin::query()->find($p['id'] ?? null);

        return $admin && ! $admin->isSuspended() ? $admin : null;
    }

    private function restart(): RedirectResponse
    {
        return redirect()->route('admin.login')->with('error', 'Your sign-in expired. Please start again.');
    }

    private function complete(Request $request, Admin $admin): RedirectResponse
    {
        $flash = $request->session()->get('recovery_codes');
        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();
        $request->session()->forget(['admin.pending', 'admin.2fa_secret']);
        $request->session()->put('pz_admin_sv', (int) $admin->session_version);
        if ($flash) {
            $request->session()->flash('recovery_codes', $flash);
        }

        $admin->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->save();
        $this->audit->log('admin.login', $admin);

        return redirect()->intended(route('admin.dashboard'))->with($flash ? ['recovery_codes' => $flash] : []);
    }
}
