<?php declare(strict_types=1);

namespace App\Repositories;

use App\Repositories\Concerns\WorkplaceDeletionCleanupConcern;
use App\Enums\WorkplaceStatusEnum;
use App\Contracts\WorkplaceEmployeeRepository;
use App\Models\Workplace;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Class WorkplaceRepository
 *
 * Repository class for interacting with the `Workplace` model.
 *
 * @package App\Repositories
 */
class WorkplaceRepository extends BaseRepository
{
    use WorkplaceDeletionCleanupConcern;

    private const WORKPLACE_USER_ACCOUNT_TYPES = ['WORKPLACE', 'WORKPLACE_EMPLOYEE'];

    /**
     * WorkplaceRepository constructor.
     *
     * @param Workplace                    $model                       The underlying model.
     * @param WorkplaceEmployeeRepository $workplaceEmployeeRepository Roster lookups.
     */
    public function __construct(
        Workplace $model,
        private readonly WorkplaceEmployeeRepository $workplaceEmployeeRepository,
    ) {
        $this->model = $model;
    }

    /**
     * @return array<int, string>
     */
    protected function workplaceUserAccountTypes(): array
    {
        return self::WORKPLACE_USER_ACCOUNT_TYPES;
    }

    /**
     * Get all active workplaces.
     *
     * @return Collection
     */
    public function getAllActiveWorkplaces(): Collection
    {
        return $this->model->where('status', WorkplaceStatusEnum::ACTIVE->value)->get();
    }

    /**
     * Check if an employee email is valid for a workplace.
     *
     * @param int    $workplaceId
     * @param string $email
     * @return bool
     */
    public function isEmployeeEmailValid(int $workplaceId, string $email): bool
    {
        return $this->workplaceEmployeeRepository->isEmployeeEmailValid($workplaceId, $email);
    }

    /**
     * Get query for workplace listing in admin panel.
     */
    public function getWorkplacesListingQuery(): Builder
    {
        return $this->model->newQuery()
            ->select([
                'id',
                'uuid',
                'name',
                'address',
                'subscription_plan',
                'subscription_start',
                'subscription_end',
                'created_at',
            ])
            ->withCount(['employees as total_employees'])
            ->orderByDesc('created_at');
    }

    /**
     * Get active workplace id + name by UUID for admin views.
     *
     * @param string $workplaceUuid
     * @return array{id:int,uuid:string,name:string}|null
     */
    public function getActiveWorkplaceMetaByUuid(string $workplaceUuid): ?array
    {
        /** @var Model|null $workplace */
        $workplace = $this->model->newQuery()
            ->select(['id', 'uuid', 'name'])
            ->where('uuid', $workplaceUuid)
            ->whereNull('deleted_at')
            ->first();

        return $workplace ? $workplace->toArray() : null;
    }

    /**
     * Whether a workplace row is active, non-deleted, and matches the primary key.
     */
    public function existsActiveNonDeletedById(int $workplaceId): bool
    {
        return $this->model->newQuery()
            ->whereKey($workplaceId)
            ->where('status', WorkplaceStatusEnum::ACTIVE->value)
            ->whereNull('deleted_at')
            ->exists();
    }

    /**
     * Resolve workplace id by UUID including soft-deleted workplaces.
     *
     * @param string $workplaceUuid
     * @return int|null
     */
    public function getWorkplaceIdByUuidIncludingTrashed(string $workplaceUuid): ?int
    {
        /** @var Model|null $workplace */
        $workplace = $this->model->newQuery()
            ->withTrashed()
            ->select(['id'])
            ->where('uuid', $workplaceUuid)
            ->first();

        return $workplace && $workplace->id !== null ? (int) $workplace->id : null;
    }

    /**
     * Get active workplace id + uuid + name by id for admin flows.
     *
     * @param int $workplaceId
     * @return array{id:int,uuid:string,name:string}|null
     */
    public function getActiveWorkplaceMetaById(int $workplaceId): ?array
    {
        /** @var Model|null $workplace */
        $workplace = $this->model->newQuery()
            ->select(['id', 'uuid', 'name'])
            ->whereKey($workplaceId)
            ->whereNull('deleted_at')
            ->first();

        return $workplace ? $workplace->toArray() : null;
    }

    /**
     * Create a workplace record.
     *
     * @param string $name
     * @param string|null $address
     * @param int $createdBy
     * @return void
     */
    public function createWorkplace(string $name, ?string $address, int $createdBy): void
    {
        $table = $this->model->getTable();

        $createData = [
            'name' => $name,
            'address' => $address !== null && trim($address) !== '' ? $address : null,
            'subscription_plan' => null,
            'subscription_start' => null,
            'subscription_end' => null,
            'status' => WorkplaceStatusEnum::ACTIVE->value,
        ];

        if ($createdBy > 0 && Schema::hasColumn($table, 'created_by')) {
            $createData['created_by'] = $createdBy;
        }

        $this->model->newQuery()->create($createData);
    }

    /**
     * Get active workplace details for edit screen.
     *
     * @param int $workplaceId
     * @return array{id:int,name:string,address:?string}|null
     */
    public function getActiveWorkplaceDetailsForEdit(int $workplaceId): ?array
    {
        $workplace = $this->model->newQuery()
            ->select(['id', 'uuid', 'name', 'address'])
            ->whereKey($workplaceId)
            ->whereNull('deleted_at')
            ->first();

        return $workplace ? $workplace->toArray() : null;
    }

    /**
     * Get workplace deletion lock row including trashed state.
     *
     * @param int $workplaceId
     * @return array{id:int,deleted_at:string|null}|null
     */
    public function lockWorkplaceForDeletion(int $workplaceId): ?array
    {
        $workplace = $this->model->newQuery()
            ->withTrashed()
            ->select(['id', 'deleted_at'])
            ->whereKey($workplaceId)
            ->lockForUpdate()
            ->first();

        return $workplace ? $workplace->toArray() : null;
    }

    /**
     * Get workplace deletion meta (without locking).
     *
     * @param int $workplaceId
     * @return array{id:int,deleted_at:string|null}|null
     */
    public function getWorkplaceDeletionMeta(int $workplaceId): ?array
    {
        $workplace = $this->model->newQuery()
            ->withTrashed()
            ->select(['id', 'deleted_at'])
            ->whereKey($workplaceId)
            ->first();

        return $workplace ? $workplace->toArray() : null;
    }

    /**
     * Soft delete workplace by setting deleted_at timestamp.
     *
     * @param int $workplaceId
     * @return string|null The deleted_at timestamp when deleted, otherwise null.
     */
    public function softDeleteActiveWorkplace(int $workplaceId): ?string
    {
        $deletedAt = $this->model->freshTimestampString();

        $updated = $this->model->newQuery()
            ->whereKey($workplaceId)
            ->whereNull('deleted_at')
            ->update([
                'deleted_at' => $deletedAt,
                'updated_at' => $deletedAt,
            ]);

        return $updated > 0 ? $deletedAt : null;
    }

    /**
     * Update active workplace details.
     *
     * @param int $workplaceId
     * @param string $name
     * @param string|null $address
     * @return bool
     */
    public function updateActiveWorkplaceDetails(int $workplaceId, string $name, ?string $address): bool
    {
        $addressValue = $address !== null && trim($address) !== '' ? $address : null;

        $updated = $this->model->newQuery()
            ->whereKey($workplaceId)
            ->whereNull('deleted_at')
            ->update([
                'name' => $name,
                'address' => $addressValue,
                'updated_at' => $this->model->freshTimestampString(),
            ]);

        if ($updated > 0) {
            return true;
        }

        return $this->model->newQuery()
            ->whereKey($workplaceId)
            ->whereNull('deleted_at')
            ->exists();
    }
}
