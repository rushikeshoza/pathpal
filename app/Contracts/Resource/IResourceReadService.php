<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceReadService.php

namespace App\Contracts\Resource;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface IResourceReadService
{
    /**
     * @return Builder
     */
    public function getResourcesQuery(): Builder;

    /**
     * @return Collection
     */
    public function getVideoOptions(): Collection;

    /**
     * @return Collection
     */
    public function getPastWorkshopOptions(): Collection;

    /**
     * @param  string  $uuid
     * @return Model|null
     */
    public function findByResourceUuid(string $uuid): ?Model;

    /**
     * @param  int  $limit
     * @return Collection
     */
    public function getLatestResources(int $limit): Collection;

    /**
     * @param  int  $userId
     * @param  int  $limit
     * @param  int  $hours
     * @return Collection
     */
    public function getRecentlyViewedResources(int $userId, int $limit = 4, int $hours = 48): Collection;
}
