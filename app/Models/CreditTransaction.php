<?php

declare(strict_types=1);

namespace App\Models;

class CreditTransaction extends BaseModel
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['expires_at'=>'datetime','created_at'=>'datetime'];
    }
    public function user() { return $this->belongsTo(User::class); }
}
