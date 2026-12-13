<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteMedia extends BaseModel
{
    protected $table = 'site_media';

    public function file(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'media_file_id');
    }

    public function poster(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'poster_media_file_id');
    }
}
