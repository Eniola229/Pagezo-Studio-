<?php

declare(strict_types=1);

namespace App\Models;

class LegalDocument extends BaseModel
{
    protected function casts(): array
    {
        return ['is_current' => 'boolean', 'published_at' => 'datetime'];
    }
}
