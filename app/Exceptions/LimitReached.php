<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/** A usage limit stopped an action. Carries how long until capacity frees up so the UI never fails silently. */
class LimitReached extends RuntimeException
{
    public function __construct(string $message, public readonly string $limit, public readonly int $retryAfterSeconds = 0, public readonly bool $upgradeHelps = true)
    {
        parent::__construct($message);
    }
}
