<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function show(Request $request): View
    {
        $admin = $request->user('admin');

        return view('admin.account', [
            'admin' => $admin,
            'role' => $admin->getRoleNames()->first(),
            'codes' => session('recovery_codes'),
            'codesLeft' => count($admin->two_factor_recovery_codes ?? []),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $admin = $request->user('admin');
        $data = $request->validate(['name' => ['required', 'string', 'max:120']]);
        $old = ['name' => $admin->name];
        $admin->update($data);
        $this->audit->log('admin.profile_updated', $admin, $old, $data);

        return back()->with('status', 'Your details were saved.');
    }

    public function password(Request $request): RedirectResponse
    {
        $admin = $request->user('admin');
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::defaults()],
        ]);
        if (! Hash::check($data['current_password'], $admin->password)) {
            throw ValidationException::withMessages(['current_password' => 'The current password is not correct.']);
        }

        $admin->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60), 'session_version' => $admin->session_version + 1])->save();
        $this->audit->log('admin.password_changed', $admin);
        // Keep this browser signed in; every other session is now invalid.
        $request->session()->put('pz_admin_sv', (int) $admin->session_version);

        return back()->with('status', 'Password changed. Other devices were signed out.');
    }

    public function regenerateCodes(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $admin = $request->user('admin');
        $request->validate(['password' => ['required', 'string']]);
        if (! Hash::check($request->input('password'), $admin->password)) {
            throw ValidationException::withMessages(['password' => 'The password is not correct.']);
        }
        $codes = $twoFactor->issueRecoveryCodes($admin);
        $this->audit->log('admin.recovery_codes_regenerated', $admin);

        return redirect()->route('admin.account')->with('recovery_codes', $codes);
    }

    public function signOutEverywhere(Request $request): RedirectResponse
    {
        $admin = $request->user('admin');
        $admin->forceFill(['session_version' => $admin->session_version + 1, 'remember_token' => Str::random(60)])->save();
        $this->audit->log('admin.sign_out_everywhere', $admin);
        $request->session()->put('pz_admin_sv', (int) $admin->session_version);

        return back()->with('status', 'All other sessions were signed out.');
    }
}
