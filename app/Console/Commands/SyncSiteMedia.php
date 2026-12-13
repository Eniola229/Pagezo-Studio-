<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\SiteMediaService;
use Illuminate\Console\Command;

class SyncSiteMedia extends Command
{
    protected $signature = 'pagezo:sync-site-media';

    protected $description = 'Create any missing image and video slots for the public site. Uploaded files are never touched.';

    public function handle(SiteMediaService $media): int
    {
        $this->info('Created '.$media->sync().' new slots.');

        return self::SUCCESS;
    }
}
