<?php

declare(strict_types=1);

namespace App\Models;

class TrackingEvent extends BaseModel
{
    protected function casts(): array
    {
        return ['payload'=>'array','response'=>'array','sent_at'=>'datetime'];
    }
}
