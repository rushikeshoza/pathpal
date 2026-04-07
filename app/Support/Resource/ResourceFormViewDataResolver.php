<?php declare(strict_types=1);

namespace App\Support\Resource;

use App\Services\ResourceCategoryService;
use App\Services\ResourceSectionService;
use App\Services\ResourceService;

class ResourceFormViewDataResolver
{
    public function __construct(
        private readonly ResourceCategoryService $resourceCategoryService,
        private readonly ResourceSectionService $resourceSectionService,
        private readonly ResourceService $resourceService,
    ) {
    }

    /**
     * @return array{
     *     categories: array<mixed>,
     *     resourceTypes: array<mixed>
     * }
     */
    public function resolveIndexData(): array
    {
        return [
            'categories' => $this->resourceCategoryService->getCategoryOptions(),
            'resourceTypes' => $this->resourceSectionService->getResourceTypeOptions(),
        ];
    }

    /**
     * @param string $adminRoutePrefix
     *
     * @return array{
     *     categories: array<mixed>,
     *     sections: array<mixed>,
     *     resourceTypes: array<mixed>,
     *     videoOptions: array<mixed>,
     *     workshops: array<mixed>,
     *     chunkUploadUrl: string,
     *     chunkSizeBytes: int
     * }
     */
    public function resolveFormData(string $adminRoutePrefix): array
    {
        return [
            'categories' => $this->resourceCategoryService->getCategoryOptions(),
            'sections' => $this->resourceSectionService->getSectionOptions(),
            'resourceTypes' => $this->resourceSectionService->getResourceTypeOptions(),
            'videoOptions' => $this->resourceService->getVideoOptions(),
            'workshops' => $this->resourceService->getPastWorkshopOptions(),
            'chunkUploadUrl' => route($adminRoutePrefix . 'resources.upload-chunk'),
            'chunkSizeBytes' => $this->resourceService->getChunkSizeBytes(),
        ];
    }
}
