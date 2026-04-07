<?php declare(strict_types=1);

namespace App\Services\Auth;

use App\Contracts\GoogleLoginInterface;
use App\Exceptions\AuthenticationFailedException;
use App\Exceptions\BlockedUserException;
use App\Repositories\UserRepository;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use App\Enums\UserStatusEnum;
use Illuminate\Auth\AuthManager;

/**
 * Class GoogleLoginService
 *
 * Implements authentication logic for Google Login.
 */
class GoogleLoginService implements GoogleLoginInterface
{
    /**
     * @var AuthManager The security manager.
     */
    protected AuthManager $auth;

    /**
     * GoogleLoginService constructor.
     *
     * @param UserRepository $userRepository
     * @param AuthManager    $auth
     */
    public function __construct(
        protected readonly UserRepository $userRepository,
        AuthManager $auth
    ) {
        $this->auth = $auth;
    }

    /**
     * Authenticate a user using their Google data.
     *
     * @param SocialiteUser $googleUser
     * @return void
     * @throws AuthenticationFailedException
     * @throws BlockedUserException
     */
    public function login(SocialiteUser $googleUser): void
    {
        $user = $this->userRepository->findByEmail($googleUser->getEmail());

        if (!$user) {
            throw new AuthenticationFailedException(trans('auth.failed'));
        }

        if ($user->status === UserStatusEnum::SUSPENDED->value) {
            throw new BlockedUserException(trans('validation.blocked', ['attribute' => route('frontend.help.center')]));
        }
        $this->auth->guard('web')->login($user);
    }
}
