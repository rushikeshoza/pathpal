<?php declare(strict_types=1);

// app/Contracts/IResourceRepository.php

namespace App\Contracts;

use App\Models\Workshop;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface IResourceRepository
{
    /**
     * @return Builder
     */
    public function queryWithRelations(): Builder;

    /**
     * @return Collection
     */
    public function getPastWorkshopOptions(): Collection;

    /**
     * @param  int  $workshopId
     * @return Workshop|null
     */
    public function getPastWorkshopById(int $workshopId): ?Workshop;

    /**
     * @param  int  $limit
     * @return Collection
     */
    public function getLatestResources(int $limit): Collection;

    /**
     * @param  int  $userId
     * @param  int  $resourceId
     * @return void
     */
    public function trackResourceView(int $userId, int $resourceId): void;

    /**
     * @param  int  $userId
     * @param  int  $limit
     * @param  int  $hours
     * @return Collection
     */
    public function getRecentlyViewedResources(int $userId, int $limit, int $hours): Collection;

    /**
     * @param  string  $uuid
     * @param  array   $columns
     * @param  array   $relations
     * @return Model|null
     */
    public function findByUuid(
        string $uuid,
        array $columns = ['*'],
        array $relations = []
    ): ?Model;

    /**
     * @param  array  $data
     * @return Model
     */
    public function create(array $data): Model;
}
