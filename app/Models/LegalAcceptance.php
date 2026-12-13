<?php

declare(strict_types=1);

namespace App\Models;

class LegalAcceptance extends BaseModel
{
    protected function casts(): array
    {
        return ['accepted_at' => 'datetime'];
    }
}
