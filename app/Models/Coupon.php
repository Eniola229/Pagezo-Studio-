<?php

declare(strict_types=1);

namespace App\Models;

class Coupon extends BaseModel
{
    protected function casts(): array
    {
        return ['plan_slugs'=>'array','starts_at'=>'datetime','ends_at'=>'datetime','stackable'=>'boolean','active'=>'boolean'];
    }

    public function isAutomatic(): bool
    {
        return blank($this->code);
    }

    public function liveNow(): bool
    {
        return $this->active
            && (! $this->starts_at || $this->starts_at->isPast())
            && (! $this->ends_at || $this->ends_at->isFuture())
            && (! $this->max_redemptions || $this->redeemed_count < $this->max_redemptions);
    }

    public function appliesTo(string $kind, ?string $planSlug = null): bool
    {
        return match ($this->applies_to) {
            'plans' => $kind === 'plan' && (blank($this->plan_slugs) || in_array($planSlug, (array) $this->plan_slugs, true)),
            'packs' => $kind === 'pack',
            default => true,
        };
    }

    /** Discount in USD cents on a USD-cents price. */
    public function discountOn(int $usdCents): int
    {
        $off = $this->type === 'percent' ? (int) round($usdCents * min(100, (int) $this->value) / 100) : (int) $this->value; // fixed value is in USD cents

        return max(0, min($usdCents, $off));
    }
}
