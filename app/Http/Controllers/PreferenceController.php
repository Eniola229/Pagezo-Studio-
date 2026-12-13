<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\CurrencyService;
use App\Services\LocaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/** Powers the globe popup: language, currency and theme. Works on marketing and app hosts. */
class PreferenceController extends Controller
{
    public function update(Request $request, string $kind, LocaleService $locales, CurrencyService $currencies): JsonResponse
    {
        abort_unless(in_array($kind, ['locale', 'currency', 'theme'], true), 404);
        $value = (string) $request->input('value');

        $valid = match ($kind) {
            'locale' => $locales->isActive($value),
            'currency' => $currencies->isEnabled($value),
            'theme' => in_array($value, ['system', 'light', 'dark'], true),
        };
        abort_unless($valid, 422, 'Unsupported value.');

        if ($kind === 'currency') {
            $value = strtoupper($value);
        }

        $cookie = 'pz_'.$kind;
        // Not encrypted and not HttpOnly on purpose: the theme is read by script before first paint.
        Cookie::queue(Cookie::make($cookie, $value, 60 * 24 * 365, '/', config('pagezo.cookie_domain') ?: null, $request->isSecure(), false, false, 'lax'));

        if ($user = $request->user()) {
            $column = ['locale' => 'locale', 'currency' => 'display_currency', 'theme' => 'theme'][$kind];
            $user->forceFill([$column => $value])->save();
        }

        return response()->json(['ok' => true]);
    }
}
