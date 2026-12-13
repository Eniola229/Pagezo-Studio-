<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\LegalAcceptance;
use App\Models\LegalDocument;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LegalService
{
    public function __construct(private readonly SettingsService $settings) {}

    public function current(string $slug): ?LegalDocument
    {
        return LegalDocument::query()->where('slug', $slug)->where('is_current', true)->first();
    }

    /** Fill {{tokens}} from Admin > Settings. Unset values stay visibly marked so nothing ships by accident. */
    public function render(LegalDocument $doc): string
    {
        $values = [
            'site_name' => brand()->name(),
            'site_url' => site_url('/'),
            'company_name' => $this->settings->get('company.legal_name', '[company name - set in Admin > Settings]'),
            'company_address' => $this->settings->get('company.address', '[company address - set in Admin > Settings]'),
            'support_email' => $this->settings->get('site.support_email', config('pagezo.defaults.support_email')),
            'governing_law' => $this->settings->get('company.governing_law', '[governing law - set in Admin > Settings]'),
            'effective_date' => optional($doc->published_at)->format('j F Y') ?? now()->format('j F Y'),
        ];

        $body = preg_replace_callback('/\{\{\s*(\w+)\s*\}\}/', fn ($m) => (string) ($values[$m[1]] ?? $m[0]), $doc->body) ?? $doc->body;

        return Str::markdown($body, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }

    /** Record that a user accepted the current Terms and Privacy Policy. */
    public function recordSignupAcceptance(User $user, Request $request): void
    {
        foreach (['terms', 'privacy'] as $slug) {
            $doc = $this->current($slug);
            if ($doc) {
                LegalAcceptance::query()->create([
                    'user_id' => $user->getKey(),
                    'legal_document_id' => $doc->getKey(),
                    'ip' => $request->ip(),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
                    'accepted_at' => now(),
                ]);
            }
        }
    }
}
