<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRate;
use App\Models\MediaFile;
use App\Models\SupportedCurrency;
use App\Services\AuditLogger;
use App\Services\BrandingService;
use App\Services\CurrencyService;
use App\Services\MediaService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class SettingsController extends Controller
{
    /** setting key => [label, hint, accepts]. */
    private const BRAND_FILES = [
        'logo_light' => ['Logo for light mode', 'Shown on light backgrounds. SVG or PNG with a transparent background, about 320 by 80.'],
        'logo_dark' => ['Logo for dark mode', 'Shown on dark backgrounds and in the footer. If empty, the light logo is used.'],
        'favicon' => ['Favicon', 'The small icon in the browser tab. ICO, PNG or SVG, at least 64 by 64.'],
        'og' => ['Share image', 'Shown when a link is shared on WhatsApp, X and Facebook. 1200 by 630.'],
    ];

    public function __construct(
        private readonly SettingsService $settings,
        private readonly MediaService $media,
        private readonly BrandingService $branding,
        private readonly AuditLogger $audit,
    ) {}

    /* ---------------------------- branding ---------------------------- */

    public function branding(): View
    {
        $files = [];
        foreach (self::BRAND_FILES as $key => [$label, $hint]) {
            $id = $this->settings->get("branding.$key");
            $file = $id ? MediaFile::query()->find($id) : null;
            $files[$key] = ['label' => $label, 'hint' => $hint, 'file' => $file, 'url' => $file?->url()];
        }

        return view('admin.settings.branding', [
            'files' => $files,
            'name' => brand()->name(),
            'tagline' => $this->branding->all()['tagline'],
            'uploadEndpoint' => preg_replace('#/init$#', '', route('admin.uploads.init', [], false)),
        ]);
    }

    public function updateBranding(Request $request): RedirectResponse
    {
        $rules = ['site_name' => ['required', 'string', 'max:60'], 'tagline' => ['nullable', 'string', 'max:140']];
        foreach (array_keys(self::BRAND_FILES) as $key) {
            $rules[$key.'_id'] = ['nullable', 'uuid'];
            $rules['remove_'.$key] = ['nullable', 'boolean'];
        }
        $data = $request->validate($rules);

        $this->settings->setMany(['site.name' => $data['site_name'], 'site.tagline' => $data['tagline'] ?? '']);

        foreach (array_keys(self::BRAND_FILES) as $key) {
            $settingKey = "branding.$key";
            $current = $this->settings->get($settingKey);

            if ($request->boolean("remove_$key") && $current) {
                $this->release($current);
                $this->settings->forget($settingKey);

                continue;
            }

            $new = $data[$key.'_id'] ?? null;
            if ($new && $new !== $current) {
                $file = MediaFile::query()->whereKey($new)->where('status', 'ready')->where('kind', 'image')->first();
                if (! $file) {
                    throw ValidationException::withMessages([$key.'_id' => 'That upload is not finished or is not an image. Please upload it again.']);
                }
                $this->settings->set($settingKey, $file->getKey());
                if ($current) {
                    $this->release($current);
                }
            }
        }

        $this->branding->flush();
        $this->audit->log('settings.branding', null, [], ['site_name' => $data['site_name']]);

        return back()->with('status', 'Branding saved.');
    }

    private function release(string $id): void
    {
        if ($old = MediaFile::query()->find($id)) {
            $this->media->delete($old);
        }
    }

    /* ----------------------------- general ----------------------------- */

    private const GENERAL = [
        'site.contact_email' => 'nullable|email|max:190',
        'site.support_email' => 'nullable|email|max:190',
        'site.announcement' => 'nullable|string|max:200',
        'social.x' => 'nullable|url:https|max:255',
        'social.instagram' => 'nullable|url:https|max:255',
        'social.youtube' => 'nullable|url:https|max:255',
        'social.linkedin' => 'nullable|url:https|max:255',
        'company.legal_name' => 'nullable|string|max:160',
        'company.address' => 'nullable|string|max:300',
        'company.governing_law' => 'nullable|string|max:160',
    ];

    public function general(): View
    {
        $values = [];
        foreach (array_keys(self::GENERAL) as $key) {
            $values[$key] = $this->settings->get($key, $key === 'site.support_email' ? config('pagezo.defaults.support_email') : '');
        }

        return view('admin.settings.general', ['values' => $values]);
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        $flat = [];
        foreach (self::GENERAL as $key => $rule) {
            $flat[str_replace('.', '_', $key)] = $rule;
        }
        $input = [];
        foreach (array_keys(self::GENERAL) as $key) {
            $input[str_replace('.', '_', $key)] = $request->input(str_replace('.', '_', $key));
        }
        $data = validator($input, $flat)->validate();

        foreach (array_keys(self::GENERAL) as $key) {
            $v = trim((string) ($data[str_replace('.', '_', $key)] ?? ''));
            $v === '' ? $this->settings->forget($key) : $this->settings->set($key, $v);
        }
        $this->audit->log('settings.general', null, [], ['keys' => array_keys(self::GENERAL)]);

        return back()->with('status', 'Settings saved.');
    }

    /* ----------------------------- currency ----------------------------- */

    public function currency(): View
    {
        $rates = ExchangeRate::query()->where('base', 'USD')->get()->keyBy('currency');
        $latest = $rates->max('fetched_at');
        $staleHours = (int) config('pagezo.currency.stale_hours');

        return view('admin.settings.currency', [
            'currencies' => SupportedCurrency::query()->orderBy('sort')->orderBy('code')->get(),
            'rates' => $rates,
            'latest' => $latest,
            'stale' => ! $latest || now()->diffInHours($latest, true) >= $staleHours,
            'staleHours' => $staleHours,
        ]);
    }

    public function updateCurrency(Request $request, CurrencyService $currencies): RedirectResponse
    {
        $data = $request->validate([
            'enabled' => ['nullable', 'array'], 'enabled.*' => ['string', 'size:3'],
            'step' => ['nullable', 'array'], 'step.*' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'rate' => ['nullable', 'array'], 'rate.*' => ['nullable', 'numeric', 'gt:0', 'max:100000000'],
        ]);
        $enabled = array_flip($data['enabled'] ?? []);

        foreach (SupportedCurrency::query()->get() as $c) {
            $c->enabled = $c->code === 'USD' ? true : isset($enabled[$c->code]);
            if (isset($data['step'][$c->code]) && $data['step'][$c->code] !== null) {
                $c->rounding_step = (int) $data['step'][$c->code];
            }
            $c->save();

            $manual = $data['rate'][$c->code] ?? null;
            if ($c->code !== 'USD' && $manual !== null && $manual !== '') {
                $existing = ExchangeRate::query()->where(['base' => 'USD', 'currency' => $c->code])->first();
                if (! $existing || (float) $existing->rate !== (float) $manual) {
                    ExchangeRate::query()->updateOrCreate(['base' => 'USD', 'currency' => $c->code], ['rate' => $manual, 'source' => 'manual', 'fetched_at' => now()]);
                }
            }
        }

        $currencies->flush();
        $this->audit->log('settings.currency', null, [], ['enabled' => array_keys($enabled)]);

        return back()->with('status', 'Currency settings saved. A manual rate stays until the next daily refresh replaces it.');
    }

    public function refreshRates(CurrencyService $currencies): RedirectResponse
    {
        $code = Artisan::call('currency:sync-rates');
        $output = trim(Artisan::output());
        $currencies->flush();
        $this->audit->log('settings.rates_refreshed', null, [], ['result' => $code === 0 ? 'ok' : 'failed']);

        return back()->with($code === 0 ? 'status' : 'error', $code === 0 ? $output : 'Rates could not be fetched. The last known rates are still in use.');
    }
}
