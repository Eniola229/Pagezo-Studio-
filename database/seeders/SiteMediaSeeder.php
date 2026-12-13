<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Services\SiteMediaService;
use Illuminate\Database\Seeder;

class SiteMediaSeeder extends Seeder
{
    public function run(): void
    {
        app(SiteMediaService::class)->sync();
    }
}
