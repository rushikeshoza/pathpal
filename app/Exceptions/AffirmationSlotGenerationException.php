<?php declare(strict_types=1);

// app/Exceptions/AffirmationSlotGenerationException.php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when bulk slot generation cannot proceed (validation or business rules).
 */
class AffirmationSlotGenerationException extends RuntimeException
{
}
