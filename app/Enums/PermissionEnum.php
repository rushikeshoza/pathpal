<?php declare(strict_types=1);

// app/Enums/PermissionEnum.php

namespace App\Enums;

use App\Support\Admin\PermissionSlugGroupsPartOne;
use App\Support\Admin\PermissionSlugGroupsPartTwo;

/**
 * Permission slug map grouped by admin module and action.
 */
enum PermissionEnum
{
    case Slugs;

    /**
     * @return array<string, array<string, string>>
     */
    public function getAll(): array
    {
        return match ($this) {
            self::Slugs => [
                ...PermissionSlugGroupsPartOne::all(),
                ...PermissionSlugGroupsPartTwo::all(),
            ],
        };
    }
}
