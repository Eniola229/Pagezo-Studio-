<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\LimitReached;
use App\Models\CreditReservation;
use App\Models\UsageEvent;
use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * Plan limits, all read from plans.limits (edited in the admin panel).
 * Rolling window: caps are counted over the last `window_hours` (3 to 5, default 4), not a calendar day, so a heavy user is told exactly when capacity returns.
 *   window_jobs, window_credits, window_video_seconds, window_images  : per user
 *   project_window_jobs, project_window_credits                         : per project
 *   concurrent_jobs                                                     : jobs running at once (held credit reservations)
 *   max_video_seconds, max_resolution, watermark, storage_gb            : simple values
 * A missing or zero cap means no cap of that kind.
 */
class PlanLimits
{
    private const WINDOW_TYPES = ['jobs' => 'window_jobs', 'credits' => 'window_credits', 'video_seconds' => 'window_video_seconds', 'images' => 'window_images'];

    public function __construct(private readonly PlanResolver $plans, private readonly SettingsService $settings) {}

    public function value(User $user, string $key, mixed $default = null): mixed
    {
        return $this->plans->planFor($user)?->limit($key, $default) ?? $default;
    }

    public function windowHours(User $user): int
    {
        $hours = (int) $this->value($user, 'window_hours', $this->settings->get('limits.window_hours', 4));

        return max(3, min(5, $hours ?: 4));
    }

    public function watermark(User $user): bool
    {
        return (bool) $this->value($user, 'watermark', false);
    }

    public function maxVideoSeconds(User $user): int
    {
        return (int) $this->value($user, 'max_video_seconds', 10);
    }

    public function maxResolution(User $user): int
    {
        return (int) $this->value($user, 'max_resolution', 720);
    }

    /** Throws LimitReached if adding $amount of $type now would pass a cap. */
    public function assertCanStart(User $user, string $type = 'jobs', int $amount = 1, ?string $projectId = null): void
    {
        $this->assertConcurrency($user);
        $this->assertWindow($user, $type, $amount, null);
        if ($projectId) {
            $this->assertWindow($user, $type, $amount, $projectId);
        }
    }

    public function assertConcurrency(User $user): void
    {
        $max = (int) $this->value($user, 'concurrent_jobs', 0);
        if ($max > 0 && CreditReservation::query()->where('user_id', $user->getKey())->where('status', 'held')->count() >= $max) {
            throw new LimitReached("You already have $max jobs running. Wait for one to finish, or upgrade to run more at once.", 'concurrent_jobs', 60);
        }
    }

    private function assertWindow(User $user, string $type, int $amount, ?string $projectId): void
    {
        $key = $projectId ? 'project_'.(self::WINDOW_TYPES[$type] ?? '') : (self::WINDOW_TYPES[$type] ?? '');
        $cap = (int) $this->value($user, $key, 0);
        if ($cap <= 0) {
            return;
        }
        $since = now()->subHours($this->windowHours($user));
        $q = UsageEvent::query()->where('user_id', $user->getKey())->where('type', $type)->where('created_at', '>', $since);
        if ($projectId) {
            $q->where('project_id', $projectId);
        }
        $used = (int) $q->sum('amount');
        if ($used + $amount <= $cap) {
            return;
        }

        $wait = $this->secondsUntilRoom($q->clone(), $cap, $used, $amount, $this->windowHours($user));
        $when = $wait > 0 ? 'Try again in about '.$this->human($wait).'.' : '';
        throw new LimitReached("You have reached the $type limit for the last {$this->windowHours($user)} hours. $when", $key, $wait);
    }

    /** Walk the oldest usage forward until enough of it has aged out of the window. */
    private function secondsUntilRoom($query, int $cap, int $used, int $amount, int $hours): int
    {
        $need = $used + $amount - $cap;
        $freed = 0;
        foreach ($query->orderBy('created_at')->get(['amount', 'created_at']) as $event) {
            $freed += $event->amount;
            if ($freed >= $need) {
                return max(0, (int) now()->diffInSeconds(Carbon::parse($event->created_at)->addHours($hours), false));
            }
        }

        return 0;
    }

    public function record(User $user, string $type, int $amount, ?string $projectId = null): void
    {
        UsageEvent::query()->create(['user_id' => $user->getKey(), 'project_id' => $projectId, 'type' => $type, 'amount' => max(1, $amount), 'created_at' => now()]);
    }

    private function human(int $seconds): string
    {
        return $seconds >= 3600 ? round($seconds / 3600, 1).' hours' : max(1, (int) ceil($seconds / 60)).' minutes';
    }
}
