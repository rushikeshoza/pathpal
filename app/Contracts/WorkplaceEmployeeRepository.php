<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;

/**
 * Contract for workplace employee roster persistence.
 */
interface WorkplaceEmployeeRepository
{
    /**
     * Whether a non-deleted roster row exists for this workplace and email.
     *
     * @param int    $workplaceId Workplace primary key.
     * @param string $email       Employee email (exact match).
     * @return bool
     */
    public function isEmployeeEmailValid(int $workplaceId, string $email): bool;

    /**
     * Eloquent query for admin employee listing (eager loads + signup exists flag).
     *
     * @param int $workplaceId Workplace primary key.
     * @return Builder
     */
    public function getAdminListingQueryForWorkplace(int $workplaceId): Builder;

    /**
     * Count non-deleted roster rows for a workplace.
     *
     * @param int $workplaceId Workplace primary key.
     * @return int
     */
    public function countActiveForWorkplace(int $workplaceId): int;

    /**
     * Ensure an active roster row exists for (workplace_id, email).
     *
     * @param int    $workplaceId
     * @param string $email
     * @return void
     */
    public function createActiveIfMissing(int $workplaceId, string $email): void;

    /**
     * Deactivate active roster rows for (workplace_id, email).
     *
     * Soft deletes the matching row(s) so the (workplace_id, LOWER(email))
     * unique index allows a future active row for a changed email.
     *
     * @param int    $workplaceId
     * @param string $email
     * @return void
     */
    public function deactivateActiveByWorkplaceIdAndEmail(int $workplaceId, string $email): void;

    /**
     * Lowercased emails for active roster rows (for bulk import duplicate checks).
     *
     * @param int $workplaceId Workplace primary key.
     * @return array<string, true> Map of lowercase email => true.
     */
    public function existingActiveEmailLowercaseMap(int $workplaceId): array;

    /**
     * Attach user id to active roster row(s) for workplace + email (case-insensitive).
     *
     * @param int    $workplaceId
     * @param string $email
     * @param int    $userId
     * @return void
     */
    public function linkActiveRosterEmailToUser(int $workplaceId, string $email, int $userId): void;

    /**
     * Active roster row by UUID (for reassignment).
     *
     * @return array{id:int, workplace_id:int, email:string, user_id:int|null}|null
     */
    public function findActiveRosterPayloadByUuid(string $rosterUuid): ?array;

    /**
     * Whether another active roster on the workplace already uses this email (excluding one row).
     */
    public function existsConflictingActiveRosterOnWorkplace(
        int $workplaceId,
        string $email,
        int $excludeRosterId,
    ): bool;

    /**
     * Move an active roster row to another workplace (caller validates conflicts).
     */
    public function updateActiveRosterWorkplaceId(int $rosterId, int $newWorkplaceId): bool;

    /**
     * Create or fetch active roster row and return its UUID.
     *
     * @param int    $workplaceId
     * @param string $email
     * @return string UUID
     */
    public function createActiveIfMissingAndReturnUuid(int $workplaceId, string $email): string;

    /**
     * Update the active roster email for a roster row.
     *
     * @param int    $rosterId
     * @param string $email
     * @return bool
     */
    public function updateActiveRosterEmail(int $rosterId, string $email): bool;

    /**
     * Soft delete an active roster row by id.
     *
     * @param int $rosterId
     * @return bool
     */
    public function softDeleteActiveRosterById(int $rosterId): bool;
}
