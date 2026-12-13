<?php

declare(strict_types=1);

namespace App\Models;

class FeatureOverride extends BaseModel
{
    protected function casts(): array
    {
        return ['expires_at'=>'datetime','enabled'=>'boolean'];
    }
    public function feature() { return $this->belongsTo(Feature::class); }
    public function user() { return $this->belongsTo(User::class); }
}
