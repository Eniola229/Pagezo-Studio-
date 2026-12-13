<?php

declare(strict_types=1);

namespace App\Models;

class AuditLog extends BaseModel
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['old_values' => 'array', 'new_values' => 'array', 'created_at' => 'datetime'];
    }
}
