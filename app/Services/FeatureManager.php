<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Feature;
use App\Models\FeatureOverride;
use App\Models\FeaturePause;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Decides whether a user may use a feature. Code never checks plan names; it asks this class.
 * Order: retired/paused by owner first (a pause beats everything, including overrides), then a personal override, then the plan matrix.
 */
class FeatureManager
{
    /** @var array<string, Collection> */
    private array $cache = [];

    public function __construct(private readonly PlanResolver $plans) {}

    public function forget(): void
    {
        $this->cache = [];
    }

    private function features(): Collection
    {
        return $this->cache['features'] ??= Feature::query()->get()->keyBy('key');
    }

    private function pauses(): Collection
    {
        return $this->cache['pauses'] ??= FeaturePause::query()->where('active', true)->where(fn ($q) => $q->whereNull('resume_at')->orWhere('resume_at', '>', now()))->get()->groupBy('feature_id');
    }

    /** The reason a feature is unavailable right now (pause or retired), or null. */
    public function pausedReason(string $key, ?User $user = null): ?array
    {
        $feature = $this->features()->get($key);
        if (! $feature) {
            return null;
        }
        if ($feature->status === 'retired') {
            return ['message' => 'This tool is no longer available.', 'resume_at' => null, 'retired' => true];
        }
        if ($feature->status === 'paused' && (! $feature->resume_at || $feature->resume_at->isFuture())) {
            return ['message' => $feature->pause_message ?: 'This tool is paused for a short while.', 'resume_at' => $feature->resume_at, 'retired' => false];
        }
        $plan = $user ? $this->plans->planFor($user) : null;
        foreach ($this->pauses()->get($feature->getKey(), collect()) as $pause) {
            $hit = match ($pause->scope) {
                'all' => true,
                'plan' => $plan && $plan->slug === $pause->scope_value,
                'country' => $user && $user->country && strtoupper($user->country) === strtoupper((string) $pause->scope_value),
                'user' => $user && $user->getKey() === $pause->scope_value,
                default => false,
            };
            if ($hit) {
                return ['message' => $pause->message ?: 'This tool is paused for a short while.', 'resume_at' => $pause->resume_at, 'retired' => false];
            }
        }

        return null;
    }

    public function override(string $key, User $user): ?FeatureOverride
    {
        $feature = $this->features()->get($key);
        if (! $feature) {
            return null;
        }

        return FeatureOverride::query()->where('user_id', $user->getKey())->where('feature_id', $feature->getKey())
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))->first();
    }

    public function enabled(string $key, ?User $user = null): bool
    {
        return $this->check($key, $user)['allowed'];
    }

    /** @return array{allowed: bool, reason: string, message: ?string, limit: ?int, resume_at: mixed} reason: ok|paused|not_in_plan|unknown */
    public function check(string $key, ?User $user = null): array
    {
        $feature = $this->features()->get($key);
        if (! $feature) {
            return ['allowed' => false, 'reason' => 'unknown', 'message' => 'Unknown feature.', 'limit' => null, 'resume_at' => null];
        }
        if ($paused = $this->pausedReason($key, $user)) {
            return ['allowed' => false, 'reason' => 'paused', 'message' => $paused['message'], 'limit' => null, 'resume_at' => $paused['resume_at']];
        }
        if ($user && ($o = $this->override($key, $user))) {
            return ['allowed' => (bool) $o->enabled, 'reason' => $o->enabled ? 'ok' : 'not_in_plan', 'message' => null, 'limit' => $o->limit_value, 'resume_at' => null];
        }
        $plan = $user ? $this->plans->planFor($user) : $this->plans->freePlan();
        $row = $plan?->features()->where('features.id', $feature->getKey())->first();
        $on = (bool) ($row?->pivot->enabled);

        return ['allowed' => $on, 'reason' => $on ? 'ok' : 'not_in_plan', 'message' => $on ? null : 'Not included in your plan.', 'limit' => $row?->pivot->limit_value, 'resume_at' => null];
    }

    /** Numeric limit for a feature (batch size, brand kits...), or null for unlimited / not set. */
    public function limit(string $key, ?User $user = null): ?int
    {
        return $this->check($key, $user)['limit'];
    }

    /** Move a feature to another set of plans in one go (used by the matrix screen). */
    public function setPlanAccess(Feature $feature, Plan $plan, bool $enabled, ?int $limit = null): void
    {
        $feature->plans()->syncWithoutDetaching([$plan->getKey() => ['enabled' => $enabled, 'limit_value' => $limit, 'id' => (string) \Illuminate\Support\Str::orderedUuid()]]);
        $feature->plans()->updateExistingPivot($plan->getKey(), ['enabled' => $enabled, 'limit_value' => $limit]);
        $this->forget();
    }
}
