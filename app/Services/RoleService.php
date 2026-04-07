<?php

namespace App\Services;

use App\Repositories\RoleRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RoleService
 *
 * This class provides services related to roles, such as retrieval, creation, updating, and deletion.
 *
 * @package App\Services
 */
class RoleService
{
    /**
     * @var RoleRepository The repository for interacting with role data.
     */
    protected $roleRepository;

    /**
     * RoleService constructor.
     *
     * @param RoleRepository $roleRepository The repository for interacting with role data.
     */
    public function __construct(RoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    /**
     * Build the role query
     *
     * @return Builder
     */
    public function getRoleQuery(): Builder
    {
        return $this->roleRepository->query();
    }

    /**
     * Find a role by its UuiD.
     *
     * @param string $roleUuid The UUID of the role.
     *
     * @return Model|null The role model or null if not found.
     */
    public function findByRoleUuid(string $roleUuid): ?Model
    {
        return $this->roleRepository->findByUuid($roleUuid, ['*'], ['permissions']);
    }

    /**
     * Get all roles.
     *
     * @return Collection The collection of role models.
     */
    public function getAllRoles(): Collection
    {
        return $this->roleRepository->all();
    }

    /**
     * Create a new role.
     *
     * @param array $roleData The data for creating the role.
     *
     * @return Model The created role model.
     */
    public function createRole(array $roleData): Model
    {
        return $this->roleRepository->create($roleData);
    }

    /**
     * Update an existing role.
     *
     * @param string $roleUuid The UUID of the role to be updated.
     * @param array  $roleData The data for updating the role.
     *
     * @return bool True on successful update, false otherwise.
     */
    public function updateRole(string $roleUuid, array $roleData): bool
    {
        return $this->roleRepository->updateByUuid($roleUuid, $roleData);
    }

    /**
     * Create a role with its associated permissions.
     *
     * @param array $roleData      The data for updating the role.
     * @param array $permissionIds The IDs of the associated permissions.
     *
     * @return Model The updated role model.
     */
    public function createRoleWithPermissions(array $roleData, array $permissionIds): Model
    {
        $roleData = $this->createRole($roleData);
        $this->syncPermissions($roleData->uuid ?? null, $permissionIds);
        return $this->findByRoleUuid($roleData->uuid ?? null);
    }

    /**
     * Update a role with its associated permissions.
     *
     * @param string $roleUuid      The UUID of the role to be updated.
     * @param array  $roleData      The data for updating the role.
     * @param array  $permissionIds The IDs of the associated permissions.
     *
     * @return Model The updated role model.
     */
    public function updateRoleWithPermissions(string $roleUuid, array $roleData, array $permissionIds): Model
    {
        $this->updateRole($roleUuid, $roleData);
        $this->syncPermissions($roleUuid, $permissionIds);
        return $this->findByRoleUuid($roleUuid);
    }

    /**
     * Delete a role by UUID.
     *
     * @param string $roleUuid The UUID of the role to be deleted.
     *
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteRole(string $roleUuid): bool
    {
        return $this->roleRepository->deleteByUuid($roleUuid);
    }

    /**
     * Sync permissions for a role.
     *
     * @param string $roleUuid      The UUID of the role.
     * @param array  $permissionIds The IDs of the associated permissions.
     *
     * @return Model The role model after syncing permissions.
     */
    public function syncPermissions(string $roleUuid, array $permissionIds): Model
    {
        $role = $this->findByRoleUuid($roleUuid);
        $role->permissions()->sync($permissionIds);
        return $role;
    }
}
