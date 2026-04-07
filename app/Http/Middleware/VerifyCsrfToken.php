<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

/**
 * Class VerifyCsrfToken
 *
 * Middleware to verify CSRF tokens.
 *
 * @package App\Http\Middleware
 */
class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string> The URIs to be excluded from CSRF verification.
     */
    protected $except = [
        'stripe/webhook',
        'zoom/webhook',
    ];
}
