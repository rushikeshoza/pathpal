<?php declare(strict_types=1);

namespace App\Enums;

/**
 * Supported workplace service types shown in "My Services".
 */
enum WorkplaceServiceTypeEnum: string
{
    case URL = 'url';
    case CONTENT = 'content';
    case CSV = 'csv';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::URL->value,
            self::CONTENT->value,
            self::CSV->value,
        ];
    }
}

