<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class CreditPack extends BaseModel
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function totalCredits(): int
    {
        return $this->credits + $this->bonus_credits;
    }
}
