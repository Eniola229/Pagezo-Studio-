<?php

declare(strict_types=1);

namespace App\Models;

class Template extends BaseModel
{
    protected function casts(): array
    {
        return ['content' => 'array', 'active' => 'boolean'];
    }
}
