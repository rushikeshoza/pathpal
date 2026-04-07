<?php declare(strict_types=1);

// app/Exceptions/ResourceUploadChunkMissingException.php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when an expected chunk file is missing on disk during assembled upload.
 */
final class ResourceUploadChunkMissingException extends RuntimeException
{
}
