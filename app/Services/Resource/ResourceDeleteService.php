<?php declare(strict_types=1);

// app/Services/Resource/ResourceDeleteService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceDeleteService;
use App\Contracts\IResourceRepository;
use App\Models\Resource;

class ResourceDeleteService implements IResourceDeleteService
{
    /**
     * @param IResourceRepository $resourceRepository
     */
    public function __construct(
        protected IResourceRepository $resourceRepository
    ) {}

    /**
     * @param string $resourceUuid
     * @return bool
     */
    public function deleteResourceByUuid(string $resourceUuid): bool
    {
        /** @var Resource $resource */
        $resource = $this->resourceRepository->findByUuid($resourceUuid, ['*'], ['media']);
        $resource->media()->delete();

        return $resource->delete();
    }
}
