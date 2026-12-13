<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;

/** Which plan a user is on right now: their access-granting subscription's plan, otherwise Free. */
class PlanResolver
{
    private array $memo = [];

    public function freePlan(): ?Plan
    {
        return $this->memo['free'] ??= Plan::query()->where('usd_monthly_cents', 0)->where('status', 'active')->orderBy('sort')->first();
    }

    public function subscriptionFor(User $user): ?Subscription
    {
        return $this->memo['sub:'.$user->getKey()] ??= Subscription::query()->where('user_id', $user->getKey())
            ->whereIn('status', ['trialing', 'active', 'past_due', 'cancel_at_period_end'])->latest('created_at')->first();
    }

    public function planFor(User $user): ?Plan
    {
        $sub = $this->subscriptionFor($user);

        return ($sub && $sub->grantsAccess() ? $sub->plan : null) ?? $this->freePlan();
    }

    public function forget(): void
    {
        $this->memo = [];
    }
}
