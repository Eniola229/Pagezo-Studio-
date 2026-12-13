<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class MediaFile extends BaseModel
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['meta' => 'array', 'variants' => 'array', 'size' => 'integer'];
    }

    public function isReady(): bool
    {
        return $this->status === 'ready';
    }

    public function isPublic(): bool
    {
        return $this->visibility === 'public';
    }

    /** Public files go through the CDN or public disk URL; private files get a short-lived signed URL. */
    public function url(): ?string
    {
        if (! $this->isReady()) {
            return null;
        }

        $disk = Storage::disk($this->disk);

        if ($this->isPublic()) {
            return $disk->url($this->path);
        }

        if ($this->disk === 'r2') {
            return $disk->temporaryUrl($this->path, now()->addMinutes((int) config('pagezo.media.signed_url_ttl_minutes')));
        }

        return app_signed_route('media.private', ['media' => $this->getKey()], now()->addMinutes((int) config('pagezo.media.signed_url_ttl_minutes')));
    }

    public function humanSize(): string
    {
        $bytes = (int) $this->size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, $i === 0 ? 0 : 1).' '.$units[$i];
    }
}
