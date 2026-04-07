<?php declare(strict_types=1);

// app/Services/Resource/ResourceUpdateService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceUpdateService;
use App\Contracts\Resource\IResourceValidationService;
use App\Contracts\IResourceRepository;
use App\Models\Resource;

class ResourceUpdateService implements IResourceUpdateService
{
    /**
     * @param IResourceRepository $resourceRepository
     * @param IResourceValidationService $validationService
     * @param ResourceMutationService $resourceMutationService
     */
    public function __construct(
        protected IResourceRepository $resourceRepository,
        protected IResourceValidationService $validationService,
        protected ResourceMutationService $resourceMutationService
    ) {}

    /**
     * @param string $resourceUuid
     * @param array $resourceData
     * @return bool
     */
    public function updateResource(string $resourceUuid, array $resourceData): bool
    {
        /** @var Resource $resource */
        $resource = $this->resourceRepository->findByUuid($resourceUuid, ['*'], ['media']);

        $sectionId = (int) ($resourceData['section_id'] ?? $resource->section_id);
        $categoryId = (int) ($resourceData['category_id'] ?? $resource->category_id);
        $section = $this->validationService->validateSectionForCategory($sectionId, $categoryId);

        $sectionType = (string) $section->resource_type;
        $this->validationService->assertResourceDataValid($resourceData, $sectionType, $resource);

        return $this->resourceMutationService->updateResource(
            $resource,
            $resourceData,
            $sectionType
        );
    }
}
