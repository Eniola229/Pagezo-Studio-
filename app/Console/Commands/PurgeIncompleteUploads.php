<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\DeleteMediaObject;
use App\Models\MediaFile;
use Illuminate\Console\Command;

class PurgeIncompleteUploads extends Command
{
    protected $signature = 'uploads:purge';

    protected $description = 'Remove uploads that never completed, and their stored parts.';

    public function handle(): int
    {
        $cutoff = now()->subHours((int) config('pagezo.media.incomplete_purge_hours'));
        $count = 0;

        MediaFile::query()->whereIn('status', ['pending', 'uploading', 'failed'])->where('created_at', '<', $cutoff)
            ->chunkById(100, function ($files) use (&$count) {
                foreach ($files as $file) {
                    DeleteMediaObject::dispatch($file->getKey());
                    $count++;
                }
            });

        $this->info("Queued {$count} incomplete uploads for removal.");

        return self::SUCCESS;
    }
}
