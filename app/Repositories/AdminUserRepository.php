<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\AdminUserRepositoryContract;
use App\Models\AdminUser;

/**
 * Class AdminUserRepository
 *
 * Repository class for interacting with the `AdminUser` model.
 *
 * @package App\Repositories
 */
class AdminUserRepository extends BaseRepository implements AdminUserRepositoryContract
{
    /**
     * AdminUserRepository constructor.
     *
     * @param AdminUser $model The underlying model for the repository.
     */
    public function __construct(AdminUser $model)
    {
        $this->model = $model;
    }

    /**
     * @param int $id
     * @return string|null
     */
    public function findEmailAddressById(int $id): ?string
    {
        $email = $this->model->newQuery()
            ->whereKey($id)
            ->whereNull('deleted_at')
            ->value('email');

        return $email !== null ? (string) $email : null;
    }
}

