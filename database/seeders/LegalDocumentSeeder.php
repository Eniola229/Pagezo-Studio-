<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\LegalDocument;
use Illuminate\Database\Seeder;

/** Loads the real legal text from database/seeders/legal/*.md. Edit and re-version it in Admin > Legal documents. */
class LegalDocumentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (glob(__DIR__.'/legal/*.md') ?: [] as $file) {
            $raw = (string) file_get_contents($file);
            if (! preg_match('/\A---\R(.*?)\R---\R(.*)\z/s', $raw, $m)) {
                continue;
            }

            $meta = [];
            foreach (preg_split('/\R/', trim($m[1])) ?: [] as $line) {
                [$k, $v] = array_pad(explode(':', $line, 2), 2, '');
                $meta[trim($k)] = trim($v);
            }
            if (empty($meta['slug'])) {
                continue;
            }

            LegalDocument::query()->firstOrCreate(
                ['slug' => $meta['slug'], 'version' => (int) ($meta['version'] ?? 1)],
                ['title' => $meta['title'] ?? $meta['slug'], 'body' => trim($m[2]), 'is_current' => true, 'published_at' => now(), 'changelog' => 'Initial version'],
            );
        }
    }
}
