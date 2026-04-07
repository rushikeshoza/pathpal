<?php declare(strict_types=1);

// app/Enums/AffirmationCanonicalType.php

namespace App\Enums;

/**
 * URL/API canonical values (morning|evening) mapped to DB enum (MORNING|EVENING).
 */
enum AffirmationCanonicalType: string
{
    case Morning = 'morning';
    case Evening = 'evening';

    /**
     * @return string
     */
    public function toDatabaseType(): string
    {
        return match ($this) {
            self::Morning => 'MORNING',
            self::Evening => 'EVENING',
        };
    }

    /**
     * @param string $value Route or query value (case-insensitive).
     */
    public static function tryFromRouteValue(string $value): ?self
    {
        return match (strtoupper(trim($value))) {
            'MORNING', 'AM' => self::Morning,
            'EVENING', 'PM' => self::Evening,
            default => null,
        };
    }

    /**
     * @param string|null $dbType `affirmations.type` (MORNING|EVENING).
     *
     * @return self|null
     */
    public static function tryFromDatabaseType(?string $dbType): ?self
    {
        return match (strtoupper(trim((string) $dbType))) {
            'MORNING' => self::Morning,
            'EVENING' => self::Evening,
            default => null,
        };
    }

    /**
     * @param string|null $dbType `affirmations.type` or other value for list display.
     *
     * @return string Route segment (morning|evening) or lowercased raw type.
     */
    public static function routeSegmentFromDatabaseType(?string $dbType): string
    {
        $canonical = static::tryFromDatabaseType($dbType);

        return $canonical !== null ? $canonical->value : strtolower((string) $dbType);
    }
}
