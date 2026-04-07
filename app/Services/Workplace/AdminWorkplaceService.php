<?php declare(strict_types=1);

namespace App\Services\Workplace;

use App\Jobs\DeactivateWorkplaceUsersJob;
use App\Repositories\WorkplaceRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AdminWorkplaceService
{
    /**
     * @param WorkplaceRepository             $workplaceRepository             Workplace persistence.
     * @param AdminWorkplaceEmployeeService   $adminWorkplaceEmployeeService   Roster list + counts.
     */
    public function __construct(
        private readonly WorkplaceRepository $workplaceRepository,
        private readonly AdminWorkplaceEmployeeService $adminWorkplaceEmployeeService,
    ) {
    }

    /**
     * Get workplaces listing query for admin management screen.
     */
    public function getWorkplacesListingQuery(): Builder
    {
        return $this->workplaceRepository->getWorkplacesListingQuery();
    }

    /**
     * Get workplace context for employees list screen (resolved by workplace UUID).
     *
     * @param string $workplaceUuid
     * @return array{status:string,workplace:array{id:int,uuid:string,name:string}|null,totalEmployees:int}
     */
    public function getWorkplaceEmployeesContext(string $workplaceUuid): array
    {
        $workplace = $this->workplaceRepository->getActiveWorkplaceMetaByUuid($workplaceUuid);
        if ($workplace === null) {
            return [
                'status' => 'not_found',
                'workplace' => null,
                'totalEmployees' => 0,
            ];
        }

        return [
            'status' => 'active',
            'workplace' => $workplace,
            'totalEmployees' => $this->adminWorkplaceEmployeeService->countActive((int) $workplace['id']),
        ];
    }

    /**
     * Get listing query for workplace employees screen.
     *
     * @param int $workplaceId
     * @return Builder
     */
    public function getWorkplaceEmployeesListingQuery(int $workplaceId): Builder
    {
        return $this->adminWorkplaceEmployeeService->listingQuery($workplaceId);
    }

    /**
     * Resolve active workplace id by UUID.
     *
     * @param string $workplaceUuid
     * @return int|null
     */
    public function getActiveWorkplaceIdByUuid(string $workplaceUuid): ?int
    {
        $meta = $this->workplaceRepository->getActiveWorkplaceMetaByUuid($workplaceUuid);

        return $meta ? (int) $meta['id'] : null;
    }

    /**
     * Resolve workplace id by UUID including soft-deleted workplaces.
     *
     * @param string $workplaceUuid
     * @return int|null
     */
    public function getWorkplaceIdByUuidIncludingTrashed(string $workplaceUuid): ?int
    {
        return $this->workplaceRepository->getWorkplaceIdByUuidIncludingTrashed($workplaceUuid);
    }

    /**
     * Display workplace edit screen data.
     *
     * @param int $workplaceId
     * @return array{status:string,workplace:array<string,mixed>|null}
     */
    public function getWorkplaceForEdit(int $workplaceId): array
    {
        $workplace = $this->workplaceRepository->getActiveWorkplaceDetailsForEdit($workplaceId);
        if ($workplace) {
            return [
                'status' => 'active',
                'workplace' => $workplace,
            ];
        }

        $meta = $this->workplaceRepository->getWorkplaceDeletionMeta($workplaceId);

        return [
            'status' => $meta && $meta['deleted_at'] !== null ? 'already_deleted' : 'not_found',
            'workplace' => null,
        ];
    }

    /**
     * Update active workplace.
     *
     * @param int $workplaceId
     * @param string $name
     * @param string|null $address
     * @return array{status:string}
     */
    public function updateWorkplaceDetails(int $workplaceId, string $name, ?string $address): array
    {
        $updated = $this->workplaceRepository->updateActiveWorkplaceDetails($workplaceId, $name, $address);

        if ($updated) {
            return ['status' => 'updated'];
        }

        $meta = $this->workplaceRepository->getWorkplaceDeletionMeta($workplaceId);

        return [
            'status' => $meta && $meta['deleted_at'] !== null ? 'already_deleted' : 'not_found',
        ];
    }

    /**
     * Delete workplace and deactivate related users.
     *
     * @param int $workplaceId
     * @param int $deletedBy
     * @return array{status:string,deletedAt:string|null,deactivatedEmployees:int}
     */
    public function deleteWorkplaceAndDeactivateEmployees(int $workplaceId, int $deletedBy): array
    {
        return DB::transaction(function () use ($workplaceId, $deletedBy): array {
            $status = 'failed';
            $deletedAt = null;

            $workplaceMeta = $this->workplaceRepository->lockWorkplaceForDeletion($workplaceId);

            if ($workplaceMeta === null) {
                $status = 'not_found';
            } elseif ($workplaceMeta['deleted_at'] !== null) {
                $status = 'already_deleted';
            } else {
                $deletedAt = $this->workplaceRepository->softDeleteActiveWorkplace($workplaceId);

                if ($deletedAt !== null) {
                    $status = 'deleted';
                    $this->logWorkplaceDeletion($workplaceId, $deletedBy, $deletedAt);
                    DB::afterCommit(function () use ($workplaceId, $deletedBy, $deletedAt): void {
                        dispatch(new DeactivateWorkplaceUsersJob($workplaceId, $deletedBy, $deletedAt));
                    });
                }
            }

            return [
                'status' => $status,
                'deletedAt' => $deletedAt,
                'deactivatedEmployees' => 0,
            ];
        });
    }

    /**
     * Create a new workplace for admin panel.
     *
     * @param string $name
     * @param string|null $address
     * @param int $createdBy
     * @return void
     */
    public function createWorkplace(string $name, ?string $address, int $createdBy): void
    {
        $this->workplaceRepository->createWorkplace($name, $address, $createdBy);
    }

    /**
     * Log workplace deletion details for audit purposes.
     *
     * @param int $workplaceId
     * @param int $deletedBy
     * @param string $deletedAt
     * @return void
     */
    private function logWorkplaceDeletion(int $workplaceId, int $deletedBy, string $deletedAt): void
    {
        app('logging')->logInfo(
            sprintf(
                'Workplace deletion: workplace_id=%d deleted_by=%d deleted_at=%s',
                $workplaceId,
                $deletedBy,
                $deletedAt
            )
        );
    }
}
