<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LocaleService
{
    /** @return array<string, array{name: string, native: string, dir: string, default: bool}> */
    public function active(): array
    {
        $list = Cache::remember('languages.active', 600, function () {
            try {
                return Language::query()->where('active', true)->orderBy('sort')->get()
                    ->mapWithKeys(fn ($l) => [$l->code => ['name' => $l->name, 'native' => $l->native_name, 'dir' => $l->direction, 'default' => (bool) $l->is_default]])
                    ->all();
            } catch (\Throwable) {
                return [];
            }
        });

        return $list ?: ['en' => ['name' => 'English', 'native' => 'English', 'dir' => 'ltr', 'default' => true]];
    }

    public function default(): string
    {
        foreach ($this->active() as $code => $lang) {
            if ($lang['default']) {
                return $code;
            }
        }

        return array_key_first($this->active()) ?: 'en';
    }

    public function isActive(?string $code): bool
    {
        return $code !== null && isset($this->active()[$code]);
    }

    public function direction(string $code): string
    {
        return $this->active()[$code]['dir'] ?? 'ltr';
    }

    /** Account setting, then cookie, then the browser's Accept-Language, then the site default. */
    public function resolve(Request $request): string
    {
        $user = $request->user();
        if ($user && $this->isActive($user->locale ?? null)) {
            return $user->locale;
        }

        $cookie = $request->cookie('pz_locale');
        if ($this->isActive($cookie)) {
            return $cookie;
        }

        foreach ($request->getLanguages() as $lang) {
            $lang = strtolower(str_replace('_', '-', $lang));
            if ($this->isActive($lang)) {
                return $lang;
            }
            $base = explode('-', $lang)[0];
            if ($this->isActive($base)) {
                return $base;
            }
        }

        return $this->default();
    }

    public function flush(): void
    {
        Cache::forget('languages.active');
    }
}
