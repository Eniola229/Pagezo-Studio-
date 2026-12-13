<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\LegalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request, LegalService $legal): RedirectResponse
    {
        $user = User::query()->create([
            'name' => trim($request->input('name')),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'marketing_opt_in' => $request->boolean('marketing_opt_in'),
            'signup_method' => 'email',
            'signup_ip' => $request->ip(),
            'locale' => app()->getLocale(),
            'country' => app()->bound('pz.country') ? app('pz.country') : null,
            'display_currency' => app()->bound('pz.currency') ? app('pz.currency') : null,
            'theme' => $request->cookie('pz_theme') && in_array($request->cookie('pz_theme'), ['system', 'light', 'dark'], true) ? $request->cookie('pz_theme') : 'system',
        ]);

        $legal->recordSignupAcceptance($user, $request);

        // Deliberately not firing the Registered event; the verification email is sent here, once.
        $user->sendEmailVerificationNotification();

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->put('pz_sv', $user->session_version);
        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->save();

        return redirect()->to(app_route('verification.notice'));
    }
}
