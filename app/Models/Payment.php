<?php

declare(strict_types=1);

namespace App\Models;

class Payment extends BaseModel
{
    protected function casts(): array
    {
        return ['paid_at'=>'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function plan() { return $this->belongsTo(Plan::class); }
    public function pack() { return $this->belongsTo(CreditPack::class, 'credit_pack_id'); }
    public function subscription() { return $this->belongsTo(Subscription::class); }
    public function invoice() { return $this->hasOne(Invoice::class); }
}
