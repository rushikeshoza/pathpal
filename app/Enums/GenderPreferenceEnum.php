<?php declare(strict_types=1);

namespace App\Enums;

/**
 * Enum for gender preference in search.
 */
enum GenderPreferenceEnum: string
{
    case MEN = 'men';
    case WOMEN = 'women';
    case TRANS_MEN = 'trans men';
    case TRANS_WOMEN = 'trans women';
    case NON_BINARY = 'non-binary';
    case ANYONE = 'anyone';
}
