<?php

declare(strict_types=1);

namespace App\Models;

class SupportedCurrency extends BaseModel
{
    protected function casts(): array
    {
        return ['enabled' => 'boolean', 'synced_at' => 'datetime'];
    }
}
