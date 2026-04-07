<?php declare(strict_types=1);

// app/Services/Resource/ResourceMediaPersistenceService.php

namespace App\Services\Resource;

use App\Contracts\IResourceMediaPersistenceService;
use App\Models\Resource;

class ResourceMediaPersistenceService implements IResourceMediaPersistenceService
{
    /**
     * @param ResourceMediaUrlService $resourceMediaUrlService
     * @param ResourceMediaSyncService $resourceMediaSyncService
     */
    public function __construct(
        private readonly ResourceMediaUrlService $resourceMediaUrlService,
        private readonly ResourceMediaSyncService $resourceMediaSyncService,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function resolveStoredPathForMediaKey(string $resourceUuid, string $mediaKey): ?string
    {
        return $this->resourceMediaUrlService->resolveStoredPathForMediaKey(
            $resourceUuid,
            $mediaKey
        );
    }

    /**
     * @inheritDoc
     */
    public function getResourceFileUrls(Resource $resource): array
    {
        return $this->resourceMediaUrlService->getResourceFileUrls($resource);
    }

    /**
     * @inheritDoc
     */
    public function appendResourceFileUrls(Resource $resource): Resource
    {
        return $this->resourceMediaUrlService->appendResourceFileUrls($resource);
    }

    /**
     * @inheritDoc
     */
    public function syncMedia(Resource $resource, array $resourceData, string $sectionType): void
    {
        $this->resourceMediaSyncService->syncMedia(
            $resource,
            $resourceData,
            $sectionType
        );
    }
}
