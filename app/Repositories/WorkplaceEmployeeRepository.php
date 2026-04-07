<?php

declare(strict_types=1);

// app/Repositories/WorkplaceEmployeeRepository.php

namespace App\Repositories;

use App\Contracts\WorkplaceEmployeeRepository as WorkplaceEmployeeRepositoryContract;
use App\Models\WorkplaceEmployee;
use App\Repositories\WorkplaceEmployee\WorkplaceEmployeeRosterQueryRepository;
use App\Repositories\WorkplaceEmployee\WorkplaceEmployeeRosterWriteRepository;
use Illuminate\Database\Eloquent\Builder;

/**
 * Workplace employee roster repository (thin delegator).
 */
class WorkplaceEmployeeRepository extends BaseRepository implements WorkplaceEmployeeRepositoryContract
{
    private WorkplaceEmployeeRosterQueryRepository $queryRepo;
    private WorkplaceEmployeeRosterWriteRepository $writeRepo;

    /**
     * @param WorkplaceEmployee $model
     * @param WorkplaceEmployeeRosterQueryRepository $queryRepo
     * @param WorkplaceEmployeeRosterWriteRepository $writeRepo
     */
    public function __construct(
        WorkplaceEmployee $model,
        WorkplaceEmployeeRosterQueryRepository $queryRepo,
        WorkplaceEmployeeRosterWriteRepository $writeRepo,
    ) {
        $this->model = $model;
        $this->queryRepo = $queryRepo;
        $this->writeRepo = $writeRepo;
    }

    /**
     * @param int $workplaceId
     * @param string $email
     */
    public function isEmployeeEmailValid(int $workplaceId, string $email): bool
    {
        return $this->queryRepo->isEmployeeEmailValid($workplaceId, $email);
    }

    /**
     * @param int $workplaceId
     * @return Builder
     */
    public function getAdminListingQueryForWorkplace(int $workplaceId): Builder
    {
        return $this->queryRepo->getAdminListingQueryForWorkplace($workplaceId);
    }

    /**
     * @param int $workplaceId
     */
    public function countActiveForWorkplace(int $workplaceId): int
    {
        return $this->queryRepo->countActiveForWorkplace($workplaceId);
    }

    /**
     * @param int $workplaceId
     * @param string $email
     */
    public function createActiveIfMissing(int $workplaceId, string $email): void
    {
        $this->writeRepo->createActiveIfMissing($workplaceId, $email);
    }

    /**
     * @param int $workplaceId
     * @param string $email
     */
    public function createActiveIfMissingAndReturnUuid(int $workplaceId, string $email): string
    {
        return $this->writeRepo->createActiveIfMissingAndReturnUuid($workplaceId, $email);
    }

    /**
     * @param int $rosterId
     * @param string $email
     */
    public function updateActiveRosterEmail(int $rosterId, string $email): bool
    {
        return $this->writeRepo->updateActiveRosterEmail($rosterId, $email);
    }

    /**
     * @param int $rosterId
     */
    public function softDeleteActiveRosterById(int $rosterId): bool
    {
        return $this->writeRepo->softDeleteActiveRosterById($rosterId);
    }

    /**
     * @param int $workplaceId
     * @param string $email
     */
    public function deactivateActiveByWorkplaceIdAndEmail(int $workplaceId, string $email): void
    {
        $this->writeRepo->deactivateActiveByWorkplaceIdAndEmail($workplaceId, $email);
    }

    /**
     * @param  int  $workplaceId
     * @return array<string, true>
     */
    public function existingActiveEmailLowercaseMap(int $workplaceId): array
    {
        return $this->queryRepo->existingActiveEmailLowercaseMap($workplaceId);
    }

    /**
     * @param  int     $workplaceId
     * @param  string  $email
     * @param  int     $userId
     * @return void
     */
    public function linkActiveRosterEmailToUser(int $workplaceId, string $email, int $userId): void
    {
        $this->writeRepo->linkActiveRosterEmailToUser($workplaceId, $email, $userId);
    }

    /**
     * @return array{id:int, workplace_id:int, email:string, user_id:int|null}|null
     */
    public function findActiveRosterPayloadByUuid(string $rosterUuid): ?array
    {
        return $this->queryRepo->findActiveRosterPayloadByUuid($rosterUuid);
    }

    /**
     * @param int $workplaceId
     * @param string $email
     * @param int $excludeRosterId
     */
    public function existsConflictingActiveRosterOnWorkplace(
        int $workplaceId,
        string $email,
        int $excludeRosterId,
    ): bool {
        return $this->queryRepo->existsConflictingActiveRosterOnWorkplace(
            $workplaceId,
            $email,
            $excludeRosterId,
        );
    }

    /**
     * @param int $rosterId
     * @param int $newWorkplaceId
     */
    public function updateActiveRosterWorkplaceId(int $rosterId, int $newWorkplaceId): bool
    {
        return $this->writeRepo->updateActiveRosterWorkplaceId($rosterId, $newWorkplaceId);
    }
}
