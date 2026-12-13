<?php

declare(strict_types=1);

namespace App\Models;

class Invoice extends BaseModel
{
    protected function casts(): array
    {
        return ['lines'=>'array','billed_to'=>'array','issued_at'=>'datetime'];
    }
    public function user() { return $this->belongsTo(User::class); }
    public function payment() { return $this->belongsTo(Payment::class); }
}
