<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Services\CurrencyService;
use App\Services\LocaleService;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class SettingsController extends Controller
{
    public function profile(Request $request)
    {
        return view('app.settings.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
        ]);
        $data['email'] = strtolower($data['email']);

        $user->name = trim($data['name']);
        $changed = $data['email'] !== $user->email;
        if ($changed) {
            // A new address must be proven before it counts as verified.
            $user->email = $data['email'];
            $user->email_verified_at = null;
        }
        $user->save();

        if ($changed) {
            $user->sendEmailVerificationNotification();

            return redirect()->to(app_route('verification.notice'))->with('status', __('We sent a verification link to your new email address.'));
        }

        return back()->with('success', __('Profile saved.'));
    }

    public function security(Request $request, TwoFactorService $tf)
    {
        $user = $request->user();
        $secret = $request->session()->get('tf.secret');

        return view('app.settings.security', [
            'user' => $user,
            'qr' => $secret && ! $user->hasTwoFactor() ? $tf->qrSvg($user->email, $secret) : null,
            'secret' => $secret,
            'codes' => $request->session()->pull('tf.codes'),
        ]);
    }

    public function password(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rules = ['password' => ['required', 'confirmed', Password::defaults()]];
        if ($user->hasPassword()) {
            $rules['current_password'] = ['required', 'string'];
        }
        $data = $request->validate($rules);

        if ($user->hasPassword() && ! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages(['current_password' => __('Your current password is not correct.')]);
        }

        // Changing the password signs out every other device; this one stays signed in.
        $user->forceFill(['password' => $data['password'], 'session_version' => $user->session_version + 1])->save();
        $request->session()->put('pz_sv', $user->session_version);
        $request->session()->regenerate();

        return back()->with('success', __('Password updated. Other devices were signed out.'));
    }

    public function enableTwoFactor(Request $request, TwoFactorService $tf): RedirectResponse
    {
        abort_if($request->user()->hasTwoFactor(), 422);
        $request->session()->put('tf.secret', $tf->newSecret());

        return redirect()->to(app_route('app.settings.security'));
    }

    public function confirmTwoFactor(Request $request, TwoFactorService $tf): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:10']]);
        $secret = $request->session()->get('tf.secret');
        abort_unless($secret, 422);

        if (! $tf->verify($secret, (string) $request->input('code'))) {
            throw ValidationException::withMessages(['code' => __('That code is not valid. Check your authenticator app and try again.')]);
        }

        $user = $request->user();
        $user->forceFill(['two_factor_secret' => $secret, 'two_factor_confirmed_at' => now()])->save();
        $request->session()->forget('tf.secret');
        $request->session()->put('tf.codes', $tf->issueRecoveryCodes($user));

        return redirect()->to(app_route('app.settings.security'))->with('success', __('Two-factor authentication is on.'));
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->hasPassword()) {
            $request->validate(['current_password' => ['required', 'string']]);
            if (! Hash::check($request->input('current_password'), $user->password)) {
                throw ValidationException::withMessages(['current_password' => __('Your current password is not correct.')]);
            }
        }
        $user->forceFill(['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null])->save();
        $request->session()->forget('tf.secret');

        return back()->with('success', __('Two-factor authentication is off.'));
    }

    public function signOutEverywhere(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->forceFill(['session_version' => $user->session_version + 1])->save();
        $request->session()->put('pz_sv', $user->session_version);

        return back()->with('success', __('Every other device was signed out.'));
    }

    public function preferences(Request $request)
    {
        return view('app.settings.preferences', ['user' => $request->user()]);
    }

    public function updatePreferences(Request $request, LocaleService $locales, CurrencyService $currencies): RedirectResponse
    {
        $data = $request->validate([
            'locale' => ['required', Rule::in(array_keys($locales->active()))],
            'display_currency' => ['required', Rule::in(array_keys($currencies->enabled()))],
            'theme' => ['required', Rule::in(['system', 'light', 'dark'])],
            'country' => ['nullable', 'string', 'size:2', 'regex:/^[A-Za-z]{2}$/'],
            'timezone' => ['nullable', 'timezone:all'],
            'marketing_opt_in' => ['nullable', 'boolean'],
        ]);

        $request->user()->forceFill([
            'locale' => $data['locale'],
            'display_currency' => $data['display_currency'],
            'theme' => $data['theme'],
            'country' => isset($data['country']) ? strtoupper($data['country']) : null,
            'timezone' => $data['timezone'] ?? null,
            'marketing_opt_in' => $request->boolean('marketing_opt_in'),
            'tracking_opt_out' => $request->boolean('tracking_opt_out'),
        ])->save();

        return back()->with('success', __('Preferences saved.'));
    }
}
