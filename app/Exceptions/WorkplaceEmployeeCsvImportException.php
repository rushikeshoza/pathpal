<?php declare(strict_types=1);

// app/Exceptions/WorkplaceEmployeeCsvImportException.php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a queued CSV import step cannot read or parse expected files on disk.
 */
final class WorkplaceEmployeeCsvImportException extends RuntimeException
{
}
