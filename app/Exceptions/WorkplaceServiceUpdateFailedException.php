<?php declare(strict_types=1);

// app/Exceptions/WorkplaceServiceUpdateFailedException.php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a workplace service row cannot be persisted during update.
 */
class WorkplaceServiceUpdateFailedException extends RuntimeException
{
}
