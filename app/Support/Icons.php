<?php

declare(strict_types=1);

namespace App\Support;

final class Icons
{
    /** @var array<string, string>|null */
    private static ?array $set = null;

    public static function get(string $name): string
    {
        self::$set ??= require resource_path('icons.php');

        return self::$set[$name] ?? '<circle cx="12" cy="12" r="9"/>';
    }

    /** @return list<string> */
    public static function names(): array
    {
        self::$set ??= require resource_path('icons.php');

        return array_keys(self::$set);
    }
}
