<?php declare(strict_types=1);

namespace App\Support;

final class EmailDeletedAddressBuilder
{
    private const DEFAULT_PREFIX = 'del+';

    /**
     * Build a deleted email address (e.g. del+user@x.com) that is unique for the given exists-check.
     *
     * @param string        $email
     * @param callable      $existsFn function (string $candidate): bool
     * @param string|null   $prefix
     * @return string
     */
    public static function build(string $email, callable $existsFn, ?string $prefix = null): string
    {
        $trimmed = trim($email);
        $prefixValue = $prefix ?? self::DEFAULT_PREFIX;

        $base = str_starts_with($trimmed, $prefixValue) ? $trimmed : $prefixValue . $trimmed;
        if (!self::exists($existsFn, $base)) {
            return $base;
        }

        $suffix = now()->format('YmdHis');
        $withSuffix = $base . '+' . $suffix;
        if (!self::exists($existsFn, $withSuffix)) {
            return $withSuffix;
        }

        return $withSuffix . '+' . bin2hex(random_bytes(2));
    }

    /**
     * @param callable $existsFn
     * @param string   $candidate
     * @return bool
     */
    private static function exists(callable $existsFn, string $candidate): bool
    {
        return (bool) $existsFn($candidate);
    }
}

