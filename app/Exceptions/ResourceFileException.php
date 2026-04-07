<?php declare(strict_types=1);

// app/Exceptions/ResourceFileException.php

namespace App\Exceptions;

use Exception;

/**
 * Class ResourceFileException
 * @package App\Exceptions
 */
class ResourceFileException extends Exception
{
    /**
     * @param string $message
     * @return self
     */
    public static function chunkMissing(string $message): self
    {
        return new self($message);
    }

    /**
     * @param string $message
     * @return self
     */
    public static function uploadFailed(string $message): self
    {
        return new self($message);
    }
}
