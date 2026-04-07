<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\Workplace\WorkplaceEmployeeUsersListFilterDTO;
use Illuminate\Database\Eloquent\Builder;

interface WorkplaceEmployeeUserRepository
{
    /**
     * Query for listing workplace roster rows with linked WORKPLACE user accounts when present.
     *
     * @return Builder<\App\Models\WorkplaceEmployee>
     */
    public function listingQuery(): Builder;

    /**
     * Apply validated list filters to the employee users listing query.
     *
     * @param Builder $query Base listing query (workplace employee roster + optional user join).
     * @param \App\DTO\Workplace\WorkplaceEmployeeUsersListFilterDTO $filters Validated filter DTO.
     * @return void
     */
    public function applyListingFilters(Builder $query, WorkplaceEmployeeUsersListFilterDTO $filters): void;

    /**
     * Find employee user by UUID.
     *
     * @param string $userUuid
     * @return array<string, mixed>|null
     */
    public function findMetaByUuid(string $userUuid): ?array;

    /**
     * Create employee user.
     *
     * @param array<string, mixed> $payload
     * @return array{id:int, uuid:string}
     */
    public function createEmployeeUser(array $payload): array;

    /**
     * Whether a non-deleted user already owns this email (any account type).
     *
     * @param string $email
     * @return bool
     */
    public function activeUserExistsWithEmail(string $email): bool;

    /**
     * Update employee user.
     *
     * @param string $userUuid
     * @param array<string, mixed> $payload
     * @return bool
     */
    public function updateEmployeeUser(string $userUuid, array $payload): bool;

    /**
     * Soft-delete employee user.
     *
     * @param string $userUuid
     * @return bool
     */
    public function deleteEmployeeUser(string $userUuid): bool;

    /**
     * Update employee user status.
     *
     * @param string $userUuid
     * @param string $status
     * @return bool
     */
    public function updateStatus(string $userUuid, string $status): bool;

    /**
     * Delete active sessions for a user (database driver only).
     *
     * @param int $userId
     * @return int
     */
    public function invalidateUserSessions(int $userId): int;

    /**
     * Revoke all Sanctum tokens for a user.
     *
     * @param int $userId
     * @return int
     */
    public function revokeUserTokens(int $userId): int;

    /**
     * Updates workplace_id for an active WORKPLACE account user.
     */
    public function updateWorkplaceIdForWorkplaceAccountUser(int $userId, int $workplaceId): bool;

    /**
     * Find an active WORKPLACE account user id by workplace and email (case-insensitive).
     *
     * @param int    $workplaceId
     * @param string $email
     * @return int|null
     */
    public function findWorkplaceAccountUserIdByWorkplaceIdAndEmail(int $workplaceId, string $email): ?int;

    /**
     * Update email for an active WORKPLACE account user.
     *
     * @param int    $userId
     * @param string $email
     * @return bool
     */
    public function updateEmailForWorkplaceAccountUser(int $userId, string $email): bool;

    /**
     * Soft delete an active WORKPLACE account user by id.
     *
     * @param int $userId
     * @return bool
     */
    public function deleteWorkplaceAccountUserById(int $userId): bool;

    /**
     * Update status for an active WORKPLACE account user by id.
     *
     * @param int    $userId
     * @param string $status
     * @return bool
     */
    public function updateStatusForWorkplaceAccountUserById(int $userId, string $status): bool;
}
