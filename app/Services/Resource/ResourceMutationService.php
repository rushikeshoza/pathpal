<?php declare(strict_types=1);

// app/Services/Resource/ResourceMutationService.php

namespace App\Services\Resource;

use App\Contracts\IResourceRepository;
use App\Models\Resource;

class ResourceMutationService
{
    /**
     * @param IResourceRepository $resourceRepository
     * @param ResourcePayloadService $resourcePayloadService
     * @param ResourceMediaSyncService $resourceMediaSyncService
     */
    public function __construct(
        protected IResourceRepository $resourceRepository,
        protected ResourcePayloadService $resourcePayloadService,
        protected ResourceMediaSyncService $resourceMediaSyncService
    ) {}

    /**
     * @param array $resourceData
     * @param string $sectionType
     * @return Resource
     */
    public function createResource(array $resourceData, string $sectionType): Resource
    {
        /** @var Resource $resource */
        $resource = $this->resourceRepository->create(
            $this->resourcePayloadService->buildPayload($resourceData, $sectionType)
        );

        $this->resourceMediaSyncService->syncMedia(
            $resource,
            $resourceData,
            $sectionType
        );

        return $resource;
    }

    /**
     * @param Resource $resource
     * @param array $resourceData
     * @param string $sectionType
     * @return bool
     */
    public function updateResource(
        Resource $resource,
        array $resourceData,
        string $sectionType
    ): bool {
        $updated = $resource->update(
            $this->resourcePayloadService->buildPayload(
                $resourceData,
                $sectionType,
                $resource
            )
        );

        $this->resourceMediaSyncService->syncMedia(
            $resource,
            $resourceData,
            $sectionType
        );

        return $updated;
    }
}
