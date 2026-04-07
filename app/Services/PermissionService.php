<?php

namespace App\Services;

use App\Repositories\PermissionRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

/**
 * Class PermissionService
 *
 * This class provides services related to permissions, such as retrieval, creation, updating, and deletion.
 *
 * @package App\Services
 */
class PermissionService
{
    /**
     * @var PermissionRepository The repository for interacting with permission data.
     */
    protected $permissionRepository;

    /**
     * PermissionService constructor.
     *
     * @param PermissionRepository $permissionRepository The repository for interacting with permission data.
     */
    public function __construct(PermissionRepository $permissionRepository)
    {
        $this->permissionRepository = $permissionRepository;
    }

    /**
     * Get all permissions.
     *
     * @return Collection All permissions.
     */
    public function getAllPermissions(): Collection
    {
        return $this->permissionRepository->all();
    }

    /**
     * Get all permissions with associated roles.
     *
     * @return Collection All permissions with associated roles.
     */
    public function getAllPermissionWithRoles(): Collection
    {
        return $this->permissionRepository->all(['*'], ['roles']);
    }

    /**
     * Check whether the given user has the provided ability.
     *
     * Uses cache to avoid repeated permission-role queries on every request.
     */
    public function userHasPermission($user, string $ability): bool
    {
        return Cache::remember(
            "perm_{$user->role_id}_{$ability}",
            3600,
            function () use ($user, $ability) {
                return DB::table('permissions')
                    ->join('permission_role', 'permissions.id', '=', 'permission_role.permission_id')
                    ->where('permissions.slug', $ability)
                    ->where('permission_role.role_id', $user->role_id)
                    ->exists();
            }
        );
    }
}
