<?php

declare(strict_types=1);

namespace App\Models;

class ExchangeRate extends BaseModel
{
    protected function casts(): array
    {
        return ['rate' => 'decimal:8', 'fetched_at' => 'datetime'];
    }
}
