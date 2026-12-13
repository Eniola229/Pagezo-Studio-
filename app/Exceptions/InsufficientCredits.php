<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class InsufficientCredits extends RuntimeException
{
    public function __construct(public readonly int $needed, public readonly int $available)
    {
        parent::__construct("This needs {$needed} credits but only {$available} are available.");
    }
}
