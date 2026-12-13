<?php

declare(strict_types=1);

namespace App\Models;

class Language extends BaseModel
{
    protected function casts(): array
    {
        return ['active' => 'boolean', 'is_default' => 'boolean'];
    }
}
