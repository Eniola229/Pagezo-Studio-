<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Admin;
use App\Models\ExchangeRate;
use App\Models\LegalDocument;
use App\Models\SiteMedia;
use Illuminate\Support\Facades\Cache;

/** What still needs doing before launch. Shown as a banner and on Admin > Setup. */
class SetupChecklist
{
    public function __construct(private readonly SettingsService $settings) {}

    /** @return list<array{key: string, label: string, status: string, detail: string, route: ?string}> status: ok | todo | warn */
    public function items(?Admin $admin = null): array
    {
        $items = [];
        $add = function (string $key, string $label, string $status, string $detail, ?string $route = null) use (&$items) {
            $items[] = compact('key', 'label', 'status', 'detail', 'route');
        };

        $add('hosts', 'Hosts configured', config('pagezo.app_host') !== config('pagezo.admin_host') ? 'ok' : 'todo',
            config('pagezo.app_host') !== config('pagezo.admin_host') ? 'Marketing: '.implode(', ', config('pagezo.domains')).' | App: '.config('pagezo.app_host').' | Admin: '.config('pagezo.admin_host') : 'The admin host must differ from the app host. Edit PAGEZO_ADMIN_HOST in .env.');

        $mode = config('pagezo.media.disk');
        $r2ok = filled(config('filesystems.disks.r2.bucket')) && filled(config('filesystems.disks.r2.key')) && filled(config('filesystems.disks.r2.endpoint')) && filled(config('filesystems.disks.r2_public.bucket'));
        $add('storage', 'Media storage', $mode === 'r2' ? ($r2ok ? 'ok' : 'todo') : 'warn',
            $mode === 'r2' ? ($r2ok ? 'Cloudflare R2 connected.' : 'MEDIA_DISK is r2 but the R2 settings in .env are incomplete.') : 'Using local disk. Switch MEDIA_DISK to r2 before launch.');

        $mailer = config('mail.default');
        $add('mail', 'Email delivery', in_array($mailer, ['brevo', 'smtp', 'failover'], true) && ($mailer !== 'brevo' || filled(config('services.brevo.key'))) ? 'ok' : 'todo',
            in_array($mailer, ['log', 'array'], true) ? 'Mail is written to the log only. Set MAIL_MAILER=brevo and BREVO_API_KEY.' : 'Mailer: '.$mailer);

        $add('google', 'Google sign-in', filled(config('services.google.client_id')) && filled(config('services.google.client_secret')) ? 'ok' : 'warn',
            'Optional but recommended. Set GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET.');

        $brand = brand()->all();
        $add('branding', 'Logo and favicon uploaded', $brand['logo_light'] && $brand['favicon'] ? 'ok' : 'todo',
            $brand['logo_light'] ? ($brand['favicon'] ? 'Uploaded.' : 'Favicon missing.') : 'A placeholder logo is showing.', 'admin.settings.branding');

        $company = filled($this->settings->get('company.legal_name')) && filled($this->settings->get('company.address')) && filled($this->settings->get('company.governing_law'));
        $add('company', 'Company details for legal documents', $company ? 'ok' : 'todo', $company ? 'Complete.' : 'Add the legal name, address and governing law.', 'admin.settings.general');

        $legalCurrent = LegalDocument::query()->where('is_current', true)->count();
        $add('legal', 'Legal documents published', $legalCurrent >= 8 ? 'ok' : 'todo', $legalCurrent.' of 8 current. Have a lawyer review them before launch.', 'admin.legal.index');

        $latest = ExchangeRate::query()->max('fetched_at');
        $fresh = $latest && now()->diffInHours($latest, true) < (int) config('pagezo.currency.stale_hours');
        $add('rates', 'Exchange rates', $fresh ? 'ok' : 'warn', $latest ? 'Last updated '.\Illuminate\Support\Carbon::parse($latest)->diffForHumans().'.' : 'No live rates yet. Run php artisan currency:sync-rates.', 'admin.settings.currency');

        $q = Cache::get('heartbeat.queue');
        $add('queue', 'Queue worker running', $q && now()->timestamp - $q < 900 ? 'ok' : 'todo', $q ? 'Last job processed '.\Illuminate\Support\Carbon::createFromTimestamp($q)->diffForHumans().'.' : 'No heartbeat yet. Start php artisan queue:work.');

        $s = Cache::get('heartbeat.scheduler');
        $add('scheduler', 'Scheduler running', $s && now()->timestamp - $s < 180 ? 'ok' : 'todo', $s ? 'Last run '.\Illuminate\Support\Carbon::createFromTimestamp($s)->diffForHumans().'.' : 'No heartbeat yet. Add the schedule:run cron entry.');

        $slots = SiteMedia::query()->count();
        $filled = SiteMedia::query()->where(fn ($q) => $q->whereNotNull('media_file_id')->orWhereNotNull('fallback_url'))->count();
        $add('site_media', 'Site images and videos', $slots > 0 && $filled >= $slots ? 'ok' : 'warn', "{$filled} of {$slots} slots filled. Empty slots show a designed placeholder.", 'admin.site-media.index');

        if ($admin) {
            $add('two_factor', 'Your two-factor authentication', $admin->hasTwoFactor() ? 'ok' : 'todo', $admin->hasTwoFactor() ? 'Enabled.' : 'Required for admin accounts.');
        }

        $add('debug', 'Debug mode off', config('app.debug') && app()->isProduction() ? 'todo' : 'ok', config('app.debug') ? 'APP_DEBUG is on.' : 'Off.');

        return $items;
    }

    public function pendingCount(?Admin $admin = null): int
    {
        return count(array_filter($this->items($admin), fn ($i) => $i['status'] === 'todo'));
    }
}
