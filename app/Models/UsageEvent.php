<?php

declare(strict_types=1);

namespace App\Models;

class UsageEvent extends BaseModel
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['created_at'=>'datetime'];
    }
}
