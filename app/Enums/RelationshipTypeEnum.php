<?php declare(strict_types=1);

namespace App\Enums;

/**
 * Enum for relationship type preference.
 */
enum RelationshipTypeEnum: string
{
    case CONNECTION = 'connection';
    case COMPANIONSHIP = 'companionship';
    case FRIENDSHIP = 'friendship';
    case OPEN_TO_ALL = 'open to all';
    case UNSURE = 'unsure';
}
