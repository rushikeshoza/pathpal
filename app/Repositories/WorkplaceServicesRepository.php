<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\WorkplaceService;
use App\Contracts\WorkplaceServicesRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class WorkplaceServicesRepository implements WorkplaceServicesRepositoryInterface
{
    /**
     * @param WorkplaceService $model
     */
    public function __construct(private readonly WorkplaceService $model)
    {
    }

    /**
     * @inheritDoc
     */
    public function paginateByWorkplaceId(int $workplaceId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->select([
                'id',
                'workplace_id',
                'title',
                'service_type',
                'service_url',
                'csv_path',
                'created_at',
            ])
            ->where('workplace_id', $workplaceId)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    /**
     * @inheritDoc
     */
    public function getListingQuery(int $workplaceId): Builder
    {
        return $this->model->newQuery()
            ->select([
                'id',
                'uuid',
                'workplace_id',
                'title',
                'service_type',
                'service_url',
                'csv_path',
                'content_body',
                'created_at',
            ])
            ->where('workplace_id', $workplaceId)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at');
    }

    /**
     * @inheritDoc
     */
    public function findActiveByUuidForWorkplace(int $workplaceId, string $serviceUuid): ?WorkplaceService
    {
        return $this->model->newQuery()
            ->where('uuid', $serviceUuid)
            ->where('workplace_id', $workplaceId)
            ->whereNull('deleted_at')
            ->first();
    }

    /**
     * @inheritDoc
     */
    public function create(array $data): WorkplaceService
    {
        /** @var WorkplaceService $service */
        return $this->model->newQuery()->create($data);
    }

    /**
     * @inheritDoc
     */
    public function update(WorkplaceService $service, array $data): bool
    {
        return (bool) $service->fill($data)->save();
    }

    /**
     * @inheritDoc
     */
    public function updateByIdForWorkplace(int $workplaceId, int $serviceId, array $data): bool
    {
        $service = $this->model->newQuery()
            ->whereKey($serviceId)
            ->where('workplace_id', $workplaceId)
            ->whereNull('deleted_at')
            ->first();

        if ($service === null) {
            return false;
        }

        return $this->update($service, $data);
    }

    /**
     * @inheritDoc
     */
    public function softDelete(WorkplaceService $service, int $deletedBy): bool
    {
        if ($service->isFillable('updated_by')) {
            $service->updated_by = $deletedBy;
            $service->save();
        }

        return (bool) $service->delete();
    }

    /**
     * @inheritDoc
     */
    public function getByWorkplaceId(int $id): ?Collection
    {
       return $this->getListingQuery($id)->get();
    }
}
