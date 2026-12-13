<?php

declare(strict_types=1);

namespace App\Models;

class SubscriptionEvent extends BaseModel
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['data'=>'array','created_at'=>'datetime'];
    }
    public function user() { return $this->belongsTo(User::class); }
}
