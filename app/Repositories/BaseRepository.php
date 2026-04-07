<?php

namespace App\Repositories;

use App\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class BaseRepository
 *
 * This class provides a base implementation for repository pattern using Eloquent models.
 * It implements common CRUD operations and provides methods for handling soft deletes.
 *
 * @package App\Repositories
 */
class BaseRepository implements BaseRepositoryInterface
{
    /**
     * @var Model The Eloquent model instance.
     */
    protected $model;

    /**
     * BaseRepository constructor.
     *
     * @param Model $model The Eloquent model instance.
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * Get the query builder instance.
     *
     * @param array $columns   The columns to be selected.
     * @param array $relations The relationships to be eager loaded.
     *
     * @return Builder
     */
    public function query(array $columns = ['*'], array $relations = []): Builder
    {
        return $this->model->query()->select($columns)->with($relations);
    }

    /**
     * Retrieve all models from the database.
     *
     * @param array $columns   The columns to be selected.
     * @param array $relations The relationships to be eager loaded.
     *
     * @return Collection
     */
    public function all(array $columns = ['*'], array $relations = []): Collection
    {
        return $this->query($columns, $relations)->get();
    }

    /**
     * Retrieve all trashed models from the database.
     *
     * @return Collection
     */
    public function allTrashed(): Collection
    {
        return $this->model->onlyTrashed()->get();
    }

    /**
     * Find a model by its primary key.
     *
     * @param int   $modelId   The ID of the model.
     * @param array $columns   The columns to be selected.
     * @param array $relations The relationships to be eager loaded.
     * @param array $appends   The attributes to append to the model.
     *
     * @return Model|null
     */
    public function findById(
        int $modelId,
        array $columns = ['*'],
        array $relations = [],
        array $appends = []
    ): ?Model {
        return $this->model->select($columns)->with($relations)->findOrFail($modelId)->append($appends);
    }

    /**
     * Find a model by its UUID.
     *
     * @param string $modelUuid The UUID of the model.
     * @param array  $columns   The columns to be selected.
     * @param array  $relations The relationships to be eager loaded.
     * @param array  $appends   The attributes to append to the model.
     *
     * @return Model|null
     */
    public function findByUuid(
        string $modelUuid,
        array $columns = ['*'],
        array $relations = [],
        array $appends = []
    ): ?Model {
        return $this->model->select($columns)->with($relations)->where('uuid', $modelUuid)
            ->firstOrFail()->append($appends);
    }

    /**
     * Find a trashed model by its primary key.
     *
     * @param int $modelId The ID of the trashed model.
     *
     * @return Model|null
     */
    public function findTrashedById(int $modelId): ?Model
    {
        return $this->model->withTrashed()->findOrFail($modelId);
    }

    /**
     * Find a trashed model by its primary key.
     *
     * @param int $modelId The ID of the trashed model.
     *
     * @return Model|null
     */
    public function findOnlyTrashedById(int $modelId): ?Model
    {
        return $this->model->onlyTrashed()->findOrFail($modelId);
    }

    /**
     * Create a new model and persist it to the database.
     *
     * @param array $payload The data for the new model.
     *
     * @return Model
     */
    public function create(array $payload): Model
    {
        return tap(
            $this->model->create($payload),
            function ($model) {
                $model->refresh();
            }
        );
    }

    /**
     * Update an existing model in the database.
     *
     * @param int   $modelId The ID of the model to be updated.
     * @param array $payload The updated attributes.
     *
     * @return bool
     */
    public function update(int $modelId, array $payload): bool
    {
        $model = $this->findById($modelId);

        return $model->update($payload);
    }

    /**
     * Update an existing model in the database by UUID.
     *
     * @param string $modelUuid The UUID of the model to be updated.
     * @param array  $payload   The updated attributes.
     *
     * @return bool
     */
    public function updateByUuid(string $modelUuid, array $payload): bool
    {
        $model = $this->findByUuid($modelUuid);

        return $model->update($payload);
    }

    /**
     * Delete a model from the database by its primary key.
     *
     * @param int $modelId The ID of the model to be deleted.
     *
     * @return bool
     */
    public function deleteById(int $modelId): bool
    {
        return $this->findById($modelId)->delete();
    }

    /**
     * Delete a model from the database by its UUID.
     *
     * @param string $modelUuid The UUID of the model to be deleted.
     *
     * @return bool
     */
    public function deleteByUuid(string $modelUuid): bool
    {
        return $this->findByUuid($modelUuid)->delete();
    }

    /**
     * Restore a soft-deleted model by its primary key.
     *
     * @param int $modelId The ID of the model to be restored.
     *
     * @return bool
     */
    public function restoreById(int $modelId): bool
    {
        return $this->findOnlyTrashedById($modelId)->restore();
    }

    /**
     * Permanently delete a trashed model by its primary key.
     *
     * @param int $modelId The ID of the trashed model to be permanently deleted.
     *
     * @return bool
     */
    public function permanentlyDeleteById(int $modelId): bool
    {
        return $this->findTrashedById($modelId)->forceDelete();
    }
}
