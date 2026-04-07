<?php declare(strict_types=1);

namespace App\Enums;

/**
 * Result of an admin roster row workplace reassignment attempt.
 */
enum WorkplaceEmployeeRosterReassignOutcome: string
{
    case Success = 'success';
    case RosterNotFound = 'roster_not_found';
    case WorkplaceInvalid = 'workplace_invalid';
    case DuplicateEmail = 'duplicate_email';
    case NoChange = 'no_change';
    case PersistFailed = 'persist_failed';
}
