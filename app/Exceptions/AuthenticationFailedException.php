<?php declare(strict_types=1);

namespace App\Exceptions;

use Exception;

/**
 * Class AuthenticationFailedException
 *
 * Thrown when an authentication attempt fails due to invalid credentials.
 */
class AuthenticationFailedException extends Exception
{
}
