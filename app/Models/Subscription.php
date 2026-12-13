<?php

declare(strict_types=1);

namespace App\Models;

class Subscription extends BaseModel
{
    protected function casts(): array
    {
        return ['current_period_start'=>'datetime','current_period_end'=>'datetime','trial_ends_at'=>'datetime','canceled_at'=>'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function plan() { return $this->belongsTo(Plan::class); }

    public function grantsAccess(): bool
    {
        if (! in_array($this->status, ['active', 'trialing', 'cancel_at_period_end', 'past_due'], true)) {
            return false;
        }
        if ($this->current_period_end === null) {
            return true;
        }
        $graceDays = $this->status === 'past_due' ? (int) config('billing.past_due_grace_days', 14) : (int) config('billing.expiry_grace_days', 2);

        return $this->current_period_end->copy()->addDays($graceDays)->isFuture();
    }
}
