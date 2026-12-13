<?php

declare(strict_types=1);

namespace App\Models;

class Tool extends BaseModel
{
    protected function casts(): array
    {
        return ['available' => 'boolean', 'active' => 'boolean'];
    }
}
