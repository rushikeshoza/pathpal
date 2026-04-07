<?php declare(strict_types=1);

namespace App\Contracts;

use App\Models\WorkplaceService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

interface WorkplaceServicesRepositoryInterface
{
    /**
     * @param int $workplaceId
     * @return Builder
     */
    public function getListingQuery(int $workplaceId): Builder;

    /**
     * @param int $workplaceId
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginateByWorkplaceId(int $workplaceId, int $perPage = 10): LengthAwarePaginator;

    /**
     * @param int $workplaceId
     * @param string $serviceUuid
     * @return WorkplaceService|null
     */
    public function findActiveByUuidForWorkplace(int $workplaceId, string $serviceUuid): ?WorkplaceService;

    /**
     * @param array<string, mixed> $data
     * @return WorkplaceService
     */
    public function create(array $data): WorkplaceService;

    /**
     * @param WorkplaceService $service
     * @param array<string, mixed> $data
     * @return bool
     */
    public function update(WorkplaceService $service, array $data): bool;

    /**
     * @param int $workplaceId
     * @param int $serviceId
     * @param array<string, mixed> $data
     * @return bool
     */
    public function updateByIdForWorkplace(int $workplaceId, int $serviceId, array $data): bool;

    /**
     * @param WorkplaceService $service
     * @param int $deletedBy
     * @return bool
     */
    public function softDelete(WorkplaceService $service, int $deletedBy): bool;
}

