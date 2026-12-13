<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $sort = 0;
        foreach (config('countries.languages') as $code => [$name, $native, $dir]) {
            Language::query()->firstOrCreate(
                ['code' => $code],
                ['name' => $name, 'native_name' => $native, 'direction' => $dir, 'active' => true, 'is_default' => $code === 'en', 'sort' => $sort],
            );
            $sort++;
        }
    }
}
