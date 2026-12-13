<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Concerns\CompletesUserLogin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    use CompletesUserLogin;

    public function show()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $user = User::query()->where('email', strtolower($request->string('email')->toString()))->first();

        // One message for unknown email, wrong password and password-less (Google-only) accounts.
        $ok = $user && $user->hasPassword() && Hash::check($request->input('password'), $user->password);
        if (! $ok) {
            // Do the same amount of hashing work whether or not the account exists.
            if (! $user) {
                Hash::make($request->input('password'));
            }
            throw ValidationException::withMessages(['email' => __('These details do not match our records.')]);
        }

        if ($user->isSuspended()) {
            throw ValidationException::withMessages(['email' => $this->suspendedMessage($user)]);
        }

        return $this->loginOrChallenge($request, $user, $request->boolean('remember'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to(app_route('login'))->with('status', __('You have been logged out.'));
    }
}
