<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Feature extends BaseModel
{
    protected function casts(): array
    {
        return ['resume_at' => 'datetime'];
    }

    /** Feature::enabled('clipper', $user) - the only way code should ask whether something is available. */
    public static function enabled(string $key, ?User $user = null): bool
    {
        return app(\App\Services\FeatureManager::class)->enabled($key, $user ?? auth()->user());
    }

    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, 'plan_features')->withPivot(['enabled', 'limit_value']);
    }
}
