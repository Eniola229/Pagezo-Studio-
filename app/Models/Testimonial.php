<?php

declare(strict_types=1);

namespace App\Models;

class Testimonial extends BaseModel
{
    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
