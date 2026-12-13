<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'max:255']]);

        Password::broker('users')->sendResetLink(['email' => strtolower($request->input('email'))]);

        // Same answer whether or not the address has an account, so nobody can probe for accounts.
        return back()->with('status', __('If that email has an account, a reset link is on its way. It expires in 60 minutes.'));
    }

    public function show(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);
        $data['email'] = strtolower($data['email']);

        $status = Password::broker('users')->reset($data, function (User $user, string $password) {
            $user->forceFill([
                'password' => $password,
                'remember_token' => Str::random(60),
                'session_version' => $user->session_version + 1,
            ]);
            // Following the emailed link proves the address is theirs.
            if ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()]);
            }
            $user->save();
            event(new PasswordReset($user));
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors(['email' => __('This reset link is invalid or has expired. Please request a new one.')]);
        }

        return redirect()->to(app_route('login'))->with('status', __('Your password has been reset. You can log in now.'));
    }
}
