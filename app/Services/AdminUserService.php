<?php

namespace App\Services;

use App\Repositories\AdminUserRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminUserService
 *
 * Service class for managing admin users, including retrieval, creation, updating, and deletion.
 *
 * @package App\Services
 */
class AdminUserService
{
    /**
     * @var AdminUserRepository The repository for interacting with admin user data.
     */
    protected $adminUserRepository;

    /**
     * AdminUserService constructor.
     *
     * @param AdminUserRepository $adminUserRepository The repository for interacting with admin user data.
     */
    public function __construct(AdminUserRepository $adminUserRepository)
    {
        $this->adminUserRepository = $adminUserRepository;
    }

    /**
     * Get the query builder for admin users.
     *
     * @return Builder
     */
    public function getAdminUsersQuery(): Builder
    {
        return $this->adminUserRepository->query();
    }

    /**
     * Find an admin user by their UUID.
     *
     * @param string $adminUserUuid The UUID of the admin user.
     *
     * @return Model|null The admin user model or null if not found.
     */
    public function findByAdminUserUuid(string $adminUserUuid): ?Model
    {
        return $this->adminUserRepository->findByUuid($adminUserUuid);
    }

    /**
     * Create a new admin user.
     *
     * @param array $adminUserData The data for creating the admin user.
     *
     * @return Model The created admin user model.
     */
    public function createAdminUser(array $adminUserData): Model
    {
        return $this->adminUserRepository->create($adminUserData);
    }

    /**
     * Update an existing admin user.
     *
     * @param string $adminUserUuid The UUID of the admin user to be updated.
     * @param array  $adminUserData The data for updating the admin user.
     *
     * @return bool True on successful update, false otherwise.
     */
    public function updateAdminUser(string $adminUserUuid, array $adminUserData): bool
    {
        return $this->adminUserRepository->updateByUuid($adminUserUuid, $adminUserData);
    }

    /**
     * Delete an admin user by UUID.
     *
     * @param string $adminUserUuid The UUID of the admin user to be deleted.
     *
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteAdminUser(string $adminUserUuid): bool
    {
        return $this->adminUserRepository->deleteByUuid($adminUserUuid);
    }
}
