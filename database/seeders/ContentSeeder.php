<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\HelpArticle;
use App\Models\HelpCategory;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = json_decode((string) file_get_contents(__DIR__.'/content/faqs.json'), true, 512, JSON_THROW_ON_ERROR);
        foreach ($faqs as $i => $row) {
            Faq::query()->firstOrCreate(['question' => $row['question']], [
                'answer' => $row['answer'], 'group' => $row['group'] ?? 'general', 'sort' => $row['sort'] ?? $i, 'active' => true,
            ]);
        }

        $help = json_decode((string) file_get_contents(__DIR__.'/content/help.json'), true, 512, JSON_THROW_ON_ERROR);
        $categories = [];
        foreach ($help['categories'] as $i => $row) {
            $categories[$row['slug']] = HelpCategory::query()->firstOrCreate(['slug' => $row['slug']], [
                'name' => $row['name'], 'icon' => $row['icon'] ?? 'help-circle', 'description' => $row['description'] ?? null,
                'sort' => $row['sort'] ?? $i, 'active' => true,
            ]);
        }

        foreach ($help['articles'] as $i => $row) {
            $category = $categories[$row['category']] ?? null;
            if (! $category) {
                continue;
            }
            HelpArticle::query()->firstOrCreate(['slug' => $row['slug']], [
                'help_category_id' => $category->getKey(), 'title' => $row['title'], 'summary' => $row['summary'] ?? null,
                'body' => $row['body'], 'sort' => $row['sort'] ?? $i, 'active' => true,
            ]);
        }
    }
}
