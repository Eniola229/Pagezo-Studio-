<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** 15 categories with 2 starter templates each. Add more any time from Admin > Templates. */
class TemplateSeeder extends Seeder
{
    private const CATEGORIES = [
        'Product launch', 'Sale and discount', 'Restock announcement', 'Festive greeting', 'Event promo',
        'Fashion and clothing', 'Beauty and skincare', 'Food and restaurant', 'Electronics and gadgets', 'Real estate',
        'Church and community', 'NGO and appeal', 'Education and courses', 'Fitness and wellness', 'Delivery and logistics',
    ];

    private const STYLES = ['Bold' => 'bold', 'Soft' => 'soft'];

    public function run(): void
    {
        $sort = 0;
        foreach (self::CATEGORIES as $category) {
            foreach (self::STYLES as $label => $layout) {
                $slug = Str::slug($category.' '.$label);
                Template::query()->firstOrCreate(['slug' => $slug], [
                    'kind' => 'flyer', 'category' => $category, 'name' => $category.' - '.$label,
                    'content' => ['size' => '1080x1350', 'layout' => $layout], 'tier' => 'free', 'active' => true, 'sort' => $sort++,
                ]);
            }
        }
    }
}
