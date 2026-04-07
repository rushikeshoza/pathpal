<?php declare(strict_types=1);

namespace App\Exceptions;

use Exception;

/**
 * Class BlockedUserException
 *
 * Thrown when an inactive user attempts to log in.
 *
 * @package App\Exceptions
 */
class BlockedUserException extends Exception
{
    //
}
