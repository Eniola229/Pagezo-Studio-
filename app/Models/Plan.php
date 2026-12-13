<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends BaseModel
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['limits' => 'array', 'credits_one_time' => 'boolean'];
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'plan_features')->withPivot(['enabled', 'limit_value'])->withTimestamps();
    }

    public function usdYearlyMonthlyCents(): int
    {
        return (int) round($this->usd_monthly_cents * (100 - $this->yearly_discount_percent) / 100);
    }

    public function usdYearlyTotalCents(): int
    {
        return $this->usdYearlyMonthlyCents() * 12;
    }

    public function limit(string $key, mixed $default = null): mixed
    {
        return ($this->limits ?? [])[$key] ?? $default;
    }
}
