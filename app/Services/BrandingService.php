<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\MediaFile;
use Illuminate\Support\Facades\Cache;

/** Logos, favicon, Open Graph image and site name. Everything comes from Admin > Settings > Branding. */
class BrandingService
{
    public function __construct(private readonly SettingsService $settings) {}

    /** @return array{name: string, tagline: string, logo_light: ?string, logo_dark: ?string, favicon: ?string, og: ?string} */
    public function all(): array
    {
        return Cache::rememberForever('pagezo.branding', function () {
            $url = function (string $key): ?string {
                $id = $this->settings->get($key);

                return $id ? MediaFile::query()->find($id)?->url() : null;
            };

            return [
                'name' => (string) $this->settings->get('site.name', config('pagezo.defaults.site_name')),
                'tagline' => (string) $this->settings->get('site.tagline', config('pagezo.defaults.tagline')),
                'logo_light' => $url('branding.logo_light'),
                'logo_dark' => $url('branding.logo_dark'),
                'favicon' => $url('branding.favicon'),
                'og' => $url('branding.og'),
            ];
        });
    }

    public function name(): string
    {
        return $this->all()['name'];
    }

    public function flush(): void
    {
        Cache::forget('pagezo.branding');
    }
}
