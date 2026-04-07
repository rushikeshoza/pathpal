<?php

namespace App\Repositories;

use App\Models\Role;

/**
 * Class RoleRepository
 *
 * This class represents the repository for handling database operations related to roles.
 *
 * @package App\Repositories
 */
class RoleRepository extends BaseRepository
{
    /**
     * RoleRepository constructor.
     *
     * @param Role $roleModel The model associated with this repository.
     */
    public function __construct(Role $roleModel)
    {
        $this->model = $roleModel;
    }
}
