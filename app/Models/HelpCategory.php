<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class HelpCategory extends BaseModel
{
    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(HelpArticle::class)->orderBy('sort');
    }
}
