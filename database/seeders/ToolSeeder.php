<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tool;
use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $sort = 0;
        foreach (require __DIR__.'/data/tools.php' as $slug => [$name, $category, $icon, $feature, $summary, $body]) {
            Tool::query()->firstOrCreate(['slug' => $slug], [
                'name' => $name, 'category' => $category, 'icon' => $icon, 'feature_key' => $feature,
                'summary' => $summary, 'body' => $body, 'available' => false, 'active' => true, 'sort' => $sort++,
            ]);
        }
    }
}
