<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site.name' => config('pagezo.defaults.site_name'),
            'site.tagline' => config('pagezo.defaults.tagline'),
            'site.support_email' => config('pagezo.defaults.support_email'),
            'limits.user_storage_mb' => config('pagezo.media.default_user_quota_mb'),
            'maintenance.enabled' => false,
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
