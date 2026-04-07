<?php declare(strict_types=1);

// app/Services/Resource/ResourceReadService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceReadService;
use App\Contracts\Resource\IResourceFileHelperService;
use App\Contracts\IResourceRepository;
use App\Models\Resource;
use App\Repositories\ResourceVideoRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ResourceReadService implements IResourceReadService
{
    /**
     * @param IResourceRepository $resourceRepository
     * @param ResourceVideoRepository $resourceVideoRepository
     * @param IResourceFileHelperService $resourceFileHelperService
     */
    public function __construct(
        protected IResourceRepository $resourceRepository,
        protected ResourceVideoRepository $resourceVideoRepository,
        protected IResourceFileHelperService $resourceFileHelperService
    ) {}

    /**
     * @return Builder
     */
    public function getResourcesQuery(): Builder
    {
        return $this->resourceRepository->queryWithRelations();
    }

    /**
     * @return Collection
     */
    public function getVideoOptions(): Collection
    {
        return $this->resourceVideoRepository->getActiveOptions();
    }

    /**
     * @return Collection
     */
    public function getPastWorkshopOptions(): Collection
    {
        return $this->resourceRepository->getPastWorkshopOptions();
    }

    /**
     * @param  string  $uuid
     * @return Model|null
     */
    public function findByResourceUuid(string $uuid): ?Model
    {
        $resource = $this->resourceRepository->findByUuid($uuid, ['*'], ['media', 'section', 'category', 'workshop']);
        if (! $resource instanceof \App\Models\Resource) {
            return $resource;
        }

        return $this->resourceFileHelperService->appendResourceFileUrls($resource);
    }

    /**
     * @param  int  $limit
     * @return Collection
     */
    public function getLatestResources(int $limit): Collection
    {
        $resources = $this->resourceRepository->getLatestResources($limit);
        
        return $resources->map(
            fn (\App\Models\Resource $resource) => $this->resourceFileHelperService->appendResourceFileUrls($resource)
        );
    }

    /**
     * @param  int  $userId
     * @param  int  $limit
     * @param  int  $hours
     * @return Collection
     */
    public function getRecentlyViewedResources(int $userId, int $limit = 4, int $hours = 48): Collection
    {
        $resources = $this->resourceRepository->getRecentlyViewedResources($userId, $limit, $hours);

        return $resources->map(
            fn (Resource $resource) => $this->resourceFileHelperService->appendResourceFileUrls($resource)
        );
    }
}
