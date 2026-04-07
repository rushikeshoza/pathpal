<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\WorkplaceEmployeeUserRepository as WorkplaceEmployeeUserRepositoryContract;
use App\DTO\Workplace\WorkplaceEmployeeUsersListFilterDTO;
use App\Models\User;
use App\Models\WorkplaceEmployee;
use App\Repositories\Concerns\UserSoftDeleteTrait;
use App\Repositories\WorkplaceEmployeeUser\WorkplaceEmployeeAccountRepository;
use App\Repositories\WorkplaceEmployeeUser\WorkplaceEmployeeUserListingRepository;
use Illuminate\Database\Eloquent\Builder;

/**
 * Workplace employee user repository (thin delegator).
 */
class WorkplaceEmployeeUserRepository extends BaseRepository implements WorkplaceEmployeeUserRepositoryContract
{
    use UserSoftDeleteTrait;

    private WorkplaceEmployeeUserListingRepository $listingRepo;
    private WorkplaceEmployeeAccountRepository $accountRepo;

    /**
     * @param User $model
     * @param WorkplaceEmployeeUserListingRepository $listingRepo
     * @param WorkplaceEmployeeAccountRepository $accountRepo
     */
    public function __construct(
        User $model,
        WorkplaceEmployeeUserListingRepository $listingRepo,
        WorkplaceEmployeeAccountRepository $accountRepo,
    ) {
        $this->model = $model;
        $this->listingRepo = $listingRepo;
        $this->accountRepo = $accountRepo;
    }

    /**
     * @return Builder<WorkplaceEmployee>
     */
    public function listingQuery(): Builder
    {
        return $this->listingRepo->listingQuery();
    }

    public function applyListingFilters(Builder $query, WorkplaceEmployeeUsersListFilterDTO $filters): void
    {
        $this->listingRepo->applyListingFilters($query, $filters);
    }

    public function findMetaByUuid(string $userUuid): ?array
    {
        return $this->accountRepo->findMetaByUuid($userUuid);
    }

    public function createEmployeeUser(array $payload): array
    {
        return $this->accountRepo->createEmployeeUser($payload);
    }

    /**
     * @param string $email
     * @return bool
     */
    public function activeUserExistsWithEmail(string $email): bool
    {
        return $this->accountRepo->activeUserExistsWithEmail($email);
    }

    public function updateEmployeeUser(string $userUuid, array $payload): bool
    {
        return $this->accountRepo->updateEmployeeUser($userUuid, $payload);
    }

    public function deleteEmployeeUser(string $userUuid): bool
    {
        return $this->accountRepo->deleteEmployeeUser($userUuid);
    }

    public function updateStatus(string $userUuid, string $status): bool
    {
        return $this->accountRepo->updateStatus($userUuid, $status);
    }

    public function invalidateUserSessions(int $userId): int
    {
        return $this->accountRepo->invalidateUserSessions($userId);
    }

    public function revokeUserTokens(int $userId): int
    {
        return $this->accountRepo->revokeUserTokens($userId);
    }

    public function updateWorkplaceIdForWorkplaceAccountUser(int $userId, int $workplaceId): bool
    {
        return $this->accountRepo->updateWorkplaceIdForWorkplaceAccountUser($userId, $workplaceId);
    }

    public function findWorkplaceAccountUserIdByWorkplaceIdAndEmail(int $workplaceId, string $email): ?int
    {
        return $this->accountRepo->findWorkplaceAccountUserIdByWorkplaceIdAndEmail($workplaceId, $email);
    }

    public function updateEmailForWorkplaceAccountUser(int $userId, string $email): bool
    {
        return $this->accountRepo->updateEmailForWorkplaceAccountUser($userId, $email);
    }

    public function deleteWorkplaceAccountUserById(int $userId): bool
    {
        $user = $this->accountRepo->findActiveWorkplaceAccountUserById($userId);
        if ($user === null) {
            return false;
        }

        return $this->softDeleteWithEmailPrefix($user);
    }

    public function updateStatusForWorkplaceAccountUserById(int $userId, string $status): bool
    {
        return $this->accountRepo->updateStatusForWorkplaceAccountUserById($userId, $status);
    }
}
