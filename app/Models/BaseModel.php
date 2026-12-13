<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/** Base for every table: ordered UUID primary key (UUIDv7 in Laravel 12), never an auto-increment id. */
abstract class BaseModel extends Model
{
    use HasUuids;

    protected $guarded = ['id'];
}
