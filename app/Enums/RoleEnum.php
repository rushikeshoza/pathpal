<?php
namespace App\Enums;

/**
 * Class RoleEnum
 *
 * Enumeration class for role values.
 */
enum RoleEnum 
{
    /**
     * The guard name used for admin authentication.
     */
    case Slugs;

    /**
     * The Role slug array.
     */

    public function getAll(): array
    {
        return match ($this) {
            self::Slugs => [
                'Admin',
            ]
        };
    }
}
