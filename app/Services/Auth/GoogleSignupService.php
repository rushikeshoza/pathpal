<?php

declare(strict_types=1);

// app/Services/Auth/GoogleSignupService.php

namespace App\Services\Auth;

use App\Enums\UserStatusEnum;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialiteUser;

/**
 * Class GoogleSignupService
 *
 * Service responsible for handling user registration via Google OAuth.
 */
class GoogleSignupService
{
    /**
     * GoogleSignupService constructor.
     *
     * @param UserRepository $userRepository The repository for interacting with user data.
     */
    public function __construct(
        protected UserRepository $userRepository
    ) {
    }

    /**
     * Register or retrieve a user using Google OAuth data.
     *
     * If a user with the given email already exists, that user is returned.
     * Otherwise, a new user is created using the Google profile information.
     *
     * @param SocialiteUser $googleUser The Google user data returned by Socialite.
     * @param string        $userType   The type of user account being created.
     *
     * @return Model|null The existing or newly created user model.
     */
    public function signup(SocialiteUser $googleUser, string $userType): ?Model
    {
        $email = $googleUser->getEmail();

        $existingUser = $this->userRepository
            ->query()
            ->where('email', $email)
            ->first();

        if ($existingUser !== null) {
            return $this->updateExistingUser($existingUser, $googleUser);
        }

        $nameData = $this->extractNameParts($googleUser);

        $user = $this->userRepository->create([
            'first_name'   => $nameData['first_name'],
            'last_name'    => $nameData['last_name'],
            'email'        => $email,
            'account_type' => strtoupper($userType),
            'avatar'       => $googleUser->getAvatar(),
            'password'     => Str::random(16),
            'status'       => UserStatusEnum::ACTIVE->value,
        ]);

        $user->forceFill([
            'email_verified_at' => now(),
        ])->save();

        return $user;
    }

    /**
     * Update missing fields for an existing user based on Google profile data.
     *
     * @param Model         $existingUser The existing user model.
     * @param SocialiteUser $googleUser   The Google user data.
     *
     * @return Model The updated existing user model.
     */
    protected function updateExistingUser(Model $existingUser, SocialiteUser $googleUser): Model
    {
        $updates = [];

        if (empty($existingUser->avatar) && $googleUser->getAvatar()) {
            $updates['avatar'] = $googleUser->getAvatar();
        }

        if (empty($existingUser->first_name) && empty($existingUser->last_name) && $googleUser->getName()) {
            $nameData = $this->extractNameParts($googleUser);
            $updates['first_name'] = $nameData['first_name'];
            $updates['last_name'] = $nameData['last_name'];
        }

        if (!empty($updates)) {
            $this->userRepository->update($existingUser->id, $updates);
            $existingUser->refresh();
        }

        return $existingUser;
    }

    /**
     * Extract first and last name from the Google user profile.
     *
     * @param SocialiteUser $googleUser The Google user data.
     *
     * @return array<string, string> Associative array containing 'first_name' and 'last_name'.
     */
    protected function extractNameParts(SocialiteUser $googleUser): array
    {
        $fullName = $googleUser->getName() ?? '';
        $nameParts = preg_split('/\s+/u', trim($fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return [
            'first_name' => array_shift($nameParts) ?: $googleUser->getNickname() ?? 'Google',
            'last_name'  => implode(' ', $nameParts),
        ];
    }
}
