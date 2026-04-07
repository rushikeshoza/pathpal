<?php declare(strict_types=1);

// app/Services/Resource/ResourceCreateService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceCreateService;
use App\Contracts\Resource\IResourceValidationService;
use Illuminate\Database\Eloquent\Model;

class ResourceCreateService implements IResourceCreateService
{
    /**
     * @param IResourceValidationService $validationService
     * @param ResourceMutationService $resourceMutationService
     */
    public function __construct(
        protected IResourceValidationService $validationService,
        protected ResourceMutationService $resourceMutationService
    ) {}

    /**
     * @param array $resourceData
     * @return Model
     */
    public function createResource(array $resourceData): Model
    {
        $section = $this->validationService->validateSectionForCategory(
            (int) $resourceData['section_id'],
            (int) $resourceData['category_id']
        );

        $sectionType = (string) $section->resource_type;
        $this->validationService->assertResourceDataValid($resourceData, $sectionType, null);

        return $this->resourceMutationService->createResource($resourceData, $sectionType);
    }
}
