<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public const FIELD = 'csrf_token';

    public static function token(): string
    {
        return $_SESSION[self::FIELD] ??= bin2hex(random_bytes(32));
    }

    public static function valid(mixed $value): bool
    {
        $expected = $_SESSION[self::FIELD] ?? null;
        return is_string($expected) && is_string($value) && hash_equals($expected, $value);
    }

    public static function reset(): void
    {
        unset($_SESSION[self::FIELD]);
    }
}
