<?php declare(strict_types=1);

// app/Services/Resource/ResourceWriteService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceCreateService;
use App\Contracts\Resource\IResourceDeleteService;
use App\Contracts\Resource\IResourceUpdateService;
use App\Contracts\Resource\IResourceWriteService;
use Illuminate\Database\Eloquent\Model;

class ResourceWriteService implements IResourceWriteService
{
    /**
     * @param IResourceCreateService $createService
     * @param IResourceUpdateService $updateService
     * @param IResourceDeleteService $deleteService
     */
    public function __construct(
        protected IResourceCreateService $createService,
        protected IResourceUpdateService $updateService,
        protected IResourceDeleteService $deleteService
    ) {}

    /**
     * @param array $resourceData
     * @return Model
     */
    public function createResource(array $resourceData): Model
    {
        return $this->createService->createResource($resourceData);
    }

    /**
     * @param string $resourceUuid
     * @param array $resourceData
     * @return bool
     */
    public function updateResource(string $resourceUuid, array $resourceData): bool
    {
        return $this->updateService->updateResource($resourceUuid, $resourceData);
    }

    /**
     * @param string $resourceUuid
     * @return bool
     */
    public function deleteResourceByUuid(string $resourceUuid): bool
    {
        return $this->deleteService->deleteResourceByUuid($resourceUuid);
    }
}
