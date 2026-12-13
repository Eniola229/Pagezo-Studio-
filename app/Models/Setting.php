<?php

declare(strict_types=1);

namespace App\Models;

class Setting extends BaseModel
{
    protected function casts(): array
    {
        return ['value' => 'json'];
    }
}
