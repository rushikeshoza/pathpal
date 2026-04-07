<?php

namespace App\Contracts;

use Laravel\Socialite\Contracts\User as SocialiteUser;

/**
 * Interface GoogleLoginInterface
 *
 * Defines the contract for Google Login operations.
 */
interface GoogleLoginInterface
{
    /**
     * Authenticate a user based on their Google profile.
     *
     * @param SocialiteUser $googleUser The Google user data.
     * @return void
     * @throws \App\Exceptions\AuthenticationFailedException
     * @throws \App\Exceptions\BlockedUserException
     */
    public function login(SocialiteUser $googleUser): void;
}
