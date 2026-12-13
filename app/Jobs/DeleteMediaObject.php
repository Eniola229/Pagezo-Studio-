<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\MediaFile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

/** Removes the stored object (and any half-finished multipart upload) for a deleted media row. */
class DeleteMediaObject implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public string $mediaId)
    {
        $this->onQueue('media');
    }

    public function backoff(): array
    {
        return [30, 120, 600];
    }

    public function handle(): void
    {
        $file = MediaFile::withTrashed()->find($this->mediaId);
        if (! $file) {
            return;
        }

        $disk = Storage::disk($file->disk);

        if ($file->upload_id && in_array($file->disk, ['r2', 'r2_public'], true)) {
            try {
                $disk->getClient()->abortMultipartUpload([
                    'Bucket' => config("filesystems.disks.{$file->disk}.bucket"),
                    'Key' => $file->path,
                    'UploadId' => $file->upload_id,
                ]);
            } catch (\Throwable) {
                // The upload may already be completed or aborted.
            }
        }

        $disk->delete($file->path);
        $file->forceDelete();
    }
}
