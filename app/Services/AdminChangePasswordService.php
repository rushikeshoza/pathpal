<?php

namespace App\Services;

use App\Contracts\PasswordChangeInterface;
use App\Enums\AdminEnum;
use App\Repositories\AdminUserRepository;
use Illuminate\Support\Facades\Auth;

/**
 * Class AdminChangePasswordService
 *
 * This class provides services for changing the password of the admin user.
 *
 * @package App\Services
 */
class AdminChangePasswordService implements PasswordChangeInterface
{
    /**
     * @var AdminUserRepository
     */
    protected $adminUserRepository;

    /**
     * AdminChangePasswordService constructor.
     *
     * @param AdminUserRepository $adminUserRepository
     */
    public function __construct(AdminUserRepository $adminUserRepository)
    {
        $this->adminUserRepository = $adminUserRepository;
    }

    /**
     * Change the password for the authenticated admin user.
     *
     * @param mixed $request
     * @return bool
     */
    public function changePassword($request)
    {
        $userId = Auth::guard(AdminEnum::GuardName->value)->user()->id;
        $data = ['password' => $request['new_password']];
        $this->adminUserRepository->update($userId, $data);
        return true;
    }
}
