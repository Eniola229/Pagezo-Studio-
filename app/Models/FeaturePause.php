<?php

declare(strict_types=1);

namespace App\Models;

class FeaturePause extends BaseModel
{
    protected function casts(): array
    {
        return ['resume_at'=>'datetime','active'=>'boolean'];
    }
    public function feature() { return $this->belongsTo(Feature::class); }
}
