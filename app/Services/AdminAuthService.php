<?php

namespace App\Services;

use App\Enums\AdminEnum;

/**
 * Class AdminAuthService
 *
 * This class provides authentication-related services for the admin user.
 *
 * @package App\Services
 */
class AdminAuthService
{
    /**
     * Get the guard name associated with the admin user.
     *
     * @return string
     */
    protected function getGuardName()
    {
        return AdminEnum::GuardName->value;
    }
}
