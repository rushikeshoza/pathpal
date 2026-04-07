<?php

declare(strict_types=1);

namespace App\Services\Workplace;

use App\Contracts\WorkplaceEmployeeUserRepository;
use App\Contracts\WorkplaceEmployeeRepository as WorkplaceEmployeeRosterRepository;
use App\DTO\Workplace\WorkplaceEmployeeUsersListFilterDTO;
use App\Enums\UserStatusEnum;
use App\Enums\WorkplaceEmployeeRosterReassignOutcome;
use App\Repositories\WorkplaceRepository;
use Illuminate\Database\Eloquent\Builder;

class AdminWorkplaceEmployeeUserService
{
    /**
     * @param WorkplaceEmployeeUserRepository   $employeeUserRepository
     * @param WorkplaceEmployeeRosterRepository   $workplaceEmployeeRosterRepository
     * @param WorkplaceRepository                 $workplaceRepository
     */
    public function __construct(
        private readonly WorkplaceEmployeeUserRepository $employeeUserRepository,
        private readonly WorkplaceEmployeeRosterRepository $workplaceEmployeeRosterRepository,
        private readonly WorkplaceRepository $workplaceRepository,
    ) {
    }

    /**
     * @param WorkplaceEmployeeUsersListFilterDTO $filters
     * @return Builder<\App\Models\WorkplaceEmployee>
     */
    public function listingQuery(WorkplaceEmployeeUsersListFilterDTO $filters): Builder
    {
        $query = $this->employeeUserRepository->listingQuery();
        $this->employeeUserRepository->applyListingFilters($query, $filters);

        return $query;
    }

    /**
     * Resolves active workplace id from route UUID (employees list scoped by workplace).
     *
     * @param string|null $workplaceUuid Route parameter workplaceUuid when present.
     * @return int|null
     */
    public function resolveRouteWorkplaceIdForListing(?string $workplaceUuid): ?int
    {
        $uuid = trim((string) $workplaceUuid);
        if ($uuid === '') {
            return null;
        }

        $meta = $this->workplaceRepository->getActiveWorkplaceMetaByUuid($uuid);

        return $meta !== null ? (int) $meta['id'] : null;
    }

    /**
     * @param string $userUuid
     * @return array<string, mixed>|null
     */
    public function findForEdit(string $userUuid): ?array
    {
        $roster = $this->workplaceEmployeeRosterRepository->findActiveRosterPayloadByUuid($userUuid);
        if ($roster === null) {
            return null;
        }

        return [
            'roster_uuid' => (string) $userUuid,
            'workplace_id' => (int) $roster['workplace_id'],
            'email' => (string) $roster['email'],
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array{uuid:string}
     */
    public function create(array $data): array
    {
        $workplaceId = (int) $data['workplace_id'];
        $email = (string) $data['email'];

        $uuid = $this->workplaceEmployeeRosterRepository->createActiveIfMissingAndReturnUuid(
            $workplaceId,
            $email,
        );

        return ['uuid' => $uuid];
    }

    /**
     * @param string $userUuid
     * @param array<string, mixed> $data
     * @return bool
     */
    public function update(string $userUuid, array $data): bool
    {
        $ok = true;

        $roster = $this->workplaceEmployeeRosterRepository->findActiveRosterPayloadByUuid($userUuid);
        if ($roster === null) {
            $ok = false;
        } else {
            $newEmail = (string) $data['email'];
            $oldEmail = (string) $roster['email'];
            if ($oldEmail === $newEmail) {
                $ok = false;
            } else {
                $userId = $this->resolveLinkedWorkplaceAccountUserId($roster);
                if ($userId !== null && ! $this->employeeUserRepository->updateEmailForWorkplaceAccountUser(
                    $userId,
                    $newEmail,
                )) {
                    $ok = false;
                } else {
                    $ok = $this->workplaceEmployeeRosterRepository->updateActiveRosterEmail(
                        (int) $roster['id'],
                        $newEmail,
                    );
                }
            }
        }

        return $ok;
    }

    /**
     * Reassigns a roster row (and linked WORKPLACE user, if any) to another active workplace.
     */
    public function reassignRosterToWorkplace(
        string $rosterUuid,
        int $targetWorkplaceId,
    ): WorkplaceEmployeeRosterReassignOutcome {
        $roster = $this->workplaceEmployeeRosterRepository->findActiveRosterPayloadByUuid($rosterUuid);
        $blocked = $this->resolveReassignBlockReason($roster, $targetWorkplaceId);

        return $blocked ?? $this->finalizeReassignRoster($roster, $targetWorkplaceId);
    }

    /**
     * @param array{id:int, workplace_id:int, email:string, user_id:int|null}|null $roster
     */
    private function resolveReassignBlockReason(
        ?array $roster,
        int $targetWorkplaceId,
    ): ?WorkplaceEmployeeRosterReassignOutcome {
        $reason = null;
        if ($roster === null) {
            $reason = WorkplaceEmployeeRosterReassignOutcome::RosterNotFound;
        } elseif ((int) $roster['workplace_id'] === $targetWorkplaceId) {
            $reason = WorkplaceEmployeeRosterReassignOutcome::NoChange;
        } elseif (! $this->workplaceRepository->existsActiveNonDeletedById($targetWorkplaceId)) {
            $reason = WorkplaceEmployeeRosterReassignOutcome::WorkplaceInvalid;
        } elseif ($this->workplaceEmployeeRosterRepository->existsConflictingActiveRosterOnWorkplace(
            $targetWorkplaceId,
            (string) $roster['email'],
            (int) $roster['id'],
        )) {
            $reason = WorkplaceEmployeeRosterReassignOutcome::DuplicateEmail;
        } else {
            $reason = null;
        }

        return $reason;
    }

    /**
     * @param array{id:int, workplace_id:int, email:string, user_id:int|null} $roster
     */
    private function finalizeReassignRoster(
        array $roster,
        int $targetWorkplaceId,
    ): WorkplaceEmployeeRosterReassignOutcome {
        $ok = $this->persistRosterWorkplaceMove($roster, $targetWorkplaceId);

        return $ok
            ? WorkplaceEmployeeRosterReassignOutcome::Success
            : WorkplaceEmployeeRosterReassignOutcome::PersistFailed;
    }

    /**
     * @param array{id:int, workplace_id:int, email:string, user_id:int|null} $roster
     */
    private function persistRosterWorkplaceMove(array $roster, int $targetWorkplaceId): bool
    {
        $userId = $roster['user_id'];
        $shouldUpdateUser = $userId !== null && $userId > 0;
        if (
            $shouldUpdateUser
            && ! $this->employeeUserRepository->updateWorkplaceIdForWorkplaceAccountUser(
                (int) $userId,
                $targetWorkplaceId,
            )
        ) {
            return false;
        }

        return $this->workplaceEmployeeRosterRepository->updateActiveRosterWorkplaceId(
            (int) $roster['id'],
            $targetWorkplaceId,
        );
    }

    /**
     * @param string $userUuid
     * @return bool
     */
    public function delete(string $userUuid): bool
    {
        $roster = $this->workplaceEmployeeRosterRepository->findActiveRosterPayloadByUuid($userUuid);
        if ($roster === null) {
            return false;
        }

        $userId = $this->resolveLinkedWorkplaceAccountUserId($roster);
        if ($userId !== null) {
            $this->invalidateAccess($userId);
            if (! $this->employeeUserRepository->deleteWorkplaceAccountUserById($userId)) {
                return false;
            }
        }

        return $this->workplaceEmployeeRosterRepository->softDeleteActiveRosterById((int) $roster['id']);
    }

    /**
     * @param string $userUuid
     * @return bool
     */
    public function block(string $userUuid): bool
    {
        $roster = $this->workplaceEmployeeRosterRepository->findActiveRosterPayloadByUuid($userUuid);
        if ($roster === null) {
            return false;
        }

        $userId = $this->resolveLinkedWorkplaceAccountUserId($roster);
        if ($userId === null) {
            return false;
        }

        $updated = $this->employeeUserRepository->updateStatusForWorkplaceAccountUserById(
            $userId,
            UserStatusEnum::SUSPENDED->value,
        );
        if ($updated) {
            $this->invalidateAccess($userId);
        }

        return $updated;
    }

    /**
     * @param string $userUuid
     * @return bool
     */
    public function unblock(string $userUuid): bool
    {
        $roster = $this->workplaceEmployeeRosterRepository->findActiveRosterPayloadByUuid($userUuid);
        if ($roster === null) {
            return false;
        }

        $userId = $this->resolveLinkedWorkplaceAccountUserId($roster);
        if ($userId === null) {
            return false;
        }

        return $this->employeeUserRepository->updateStatusForWorkplaceAccountUserById(
            $userId,
            UserStatusEnum::ACTIVE->value,
        );
    }

    /**
     * @param int $userId
     * @return void
     */
    private function invalidateAccess(int $userId): void
    {
        $this->employeeUserRepository->invalidateUserSessions($userId);
        $this->employeeUserRepository->revokeUserTokens($userId);
    }

    /**
     * @param array{id:int, workplace_id:int, email:string, user_id:int|null} $roster
     * @return int|null
     */
    private function resolveLinkedWorkplaceAccountUserId(array $roster): ?int
    {
        $userId = $roster['user_id'];
        if ($userId !== null && $userId > 0) {
            return (int) $userId;
        }

        return $this->employeeUserRepository->findWorkplaceAccountUserIdByWorkplaceIdAndEmail(
            (int) $roster['workplace_id'],
            (string) $roster['email'],
        );
    }
}
