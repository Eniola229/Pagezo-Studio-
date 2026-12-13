<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Concerns\CompletesUserLogin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LegalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    use CompletesUserLogin;

    private function enabled(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    private function driver()
    {
        return Socialite::driver('google')->redirectUrl(app_route('google.callback'));
    }

    public function redirect(): RedirectResponse
    {
        abort_unless($this->enabled(), 404);

        return $this->driver()->redirect();
    }

    public function callback(Request $request, LegalService $legal): RedirectResponse
    {
        abort_unless($this->enabled(), 404);

        try {
            $g = $this->driver()->user();
        } catch (\Throwable) {
            return redirect()->to(app_route('login'))->with('error', __('Google sign-in was cancelled or failed. Please try again.'));
        }

        $email = strtolower((string) $g->getEmail());
        $raw = (array) ($g->user ?? []);
        $googleVerified = (bool) ($raw['email_verified'] ?? $raw['verified_email'] ?? false);
        if ($email === '' || ! $googleVerified) {
            return redirect()->to(app_route('login'))->with('error', __('Your Google account does not have a verified email address.'));
        }

        $user = User::query()->where('google_id', $g->getId())->first() ?? User::query()->where('email', $email)->first();

        if ($user) {
            if ($user->isSuspended()) {
                return redirect()->to(app_route('login'))->with('error', $this->suspendedMessage($user));
            }

            $fill = [];
            if ($user->google_id === null) {
                $fill['google_id'] = $g->getId();
            }
            // A password account that was never verified could have been created by someone who does not own
            // the address. Google has now proved ownership, so the old password is wiped and the real owner takes over.
            if ($user->email_verified_at === null) {
                $fill['email_verified_at'] = now();
                $fill['password'] = null;
                $fill['session_version'] = $user->session_version + 1;
            }
            if ($user->avatar_url === null && $g->getAvatar()) {
                $fill['avatar_url'] = mb_substr((string) $g->getAvatar(), 0, 500);
            }
            if ($fill) {
                $user->forceFill($fill)->save();
            }
        } else {
            $user = User::query()->create([
                'name' => trim((string) ($g->getName() ?: strstr($email, '@', true))),
                'email' => $email,
                'signup_method' => 'google',
                'signup_ip' => $request->ip(),
                'locale' => app()->getLocale(),
                'country' => app()->bound('pz.country') ? app('pz.country') : null,
                'display_currency' => app()->bound('pz.currency') ? app('pz.currency') : null,
                'avatar_url' => $g->getAvatar() ? mb_substr((string) $g->getAvatar(), 0, 500) : null,
                'marketing_opt_in' => false,
            ]);
            $user->forceFill(['google_id' => $g->getId(), 'email_verified_at' => now()])->save();
            $legal->recordSignupAcceptance($user, $request);
        }

        return $this->loginOrChallenge($request, $user->refresh(), true);
    }
}
