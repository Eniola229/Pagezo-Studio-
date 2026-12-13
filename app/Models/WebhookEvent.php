<?php

declare(strict_types=1);

namespace App\Models;

class WebhookEvent extends BaseModel
{
    protected function casts(): array
    {
        return ['processed_at'=>'datetime'];
    }
}
