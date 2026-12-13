<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Every seeder is idempotent: running it again never duplicates rows or overwrites admin edits to uploaded media. */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            SettingsSeeder::class,
            LanguageSeeder::class,
            CurrencySeeder::class,
            PlanSeeder::class,
            ToolSeeder::class,
            TemplateSeeder::class,
            ContentSeeder::class,
            LegalDocumentSeeder::class,
            SiteMediaSeeder::class,
        ]);
    }
}
