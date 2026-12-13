<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

/**
 * Step 1 of 2: the password. A correct password only parks the admin in session as "pending";
 * the second factor (mandatory) completes the sign-in in TwoFactorController.
 */
class LoginController extends Controller
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function show(): View
    {
        return view('admin.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $email = strtolower(trim($data['email']));

        $admin = Admin::query()->where('email', $email)->first();
        // Always run one hash check so response time does not reveal whether the email exists.
        $ok = Hash::check($data['password'], $admin?->password ?? '$2y$12$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');

        if (! $admin || ! $ok) {
            $this->audit->log('admin.login_failed', null, [], ['email' => $email]);
            throw ValidationException::withMessages(['email' => 'These credentials do not match our records.']);
        }

        if ($admin->isSuspended()) {
            throw ValidationException::withMessages(['email' => 'This admin account is suspended. Contact a Super Admin.']);
        }

        $allowed = $admin->allowed_ips ?? [];
        if ($allowed !== [] && ! in_array($request->ip(), $allowed, true)) {
            throw ValidationException::withMessages(['email' => 'Sign-in from this IP address is not allowed for this account.']);
        }

        // New session id after the password step, so a pre-login session id cannot be reused.
        $request->session()->regenerate();
        $request->session()->put('admin.pending', ['id' => $admin->getKey(), 'at' => now()->timestamp]);

        return redirect()->route($admin->hasTwoFactor() ? 'admin.two-factor.challenge' : 'admin.two-factor.setup');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->audit->log('admin.logout');
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You have been signed out.');
    }
}
