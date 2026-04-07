<?php declare(strict_types=1);

namespace App\Services;

use App\Contracts\IResourceAdminValidationService;
use App\Contracts\IResourceFileUploadService;
use App\Contracts\IResourceMediaPersistenceService;
use App\Contracts\IResourcePayloadBuilderService;
use App\Contracts\IResourceService;
use App\Models\Resource;
use App\Repositories\ResourceRepository;
use App\Repositories\ResourceVideoRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ResourceService implements IResourceService
{
    public function __construct(
        private readonly ResourceRepository $resourceRepository,
        private readonly IResourceFileUploadService $resourceFileUploadService,
        private readonly IResourceMediaPersistenceService $resourceMediaPersistenceService,
        private readonly IResourceAdminValidationService $resourceAdminValidationService,
        private readonly IResourcePayloadBuilderService $resourcePayloadBuilderService,
    ) {
    }


    public function getFileUrl(?string $path): ?string
    {
        return $this->resourceFileUploadService->getFileUrl($path);
    }

    public function resolveStoredPathForMediaKey(string $resourceUuid, string $mediaKey): ?string
    {
        return $this->resourceMediaPersistenceService->resolveStoredPathForMediaKey(
            $resourceUuid,
            $mediaKey
        );
    }

    public function getResourceFileUrls(Resource $resource): array
    {
        return $this->resourceMediaPersistenceService->getResourceFileUrls($resource);
    }

    public function appendResourceFileUrls(Resource $resource): Resource
    {
        return $this->resourceMediaPersistenceService->appendResourceFileUrls($resource);
    }

    public function getChunkSizeBytes(): int
    {
        return $this->resourceFileUploadService->getChunkSizeBytes();
    }

    public function uploadChunkedFile(Request $request): array
    {
        return $this->resourceFileUploadService->uploadChunkedFile($request);
    }

    public function createResource(array $resourceData): Model
    {
        $section = $this->resourceAdminValidationService->findSectionForCategoryOrFailValidation(
            (int) $resourceData['section_id'],
            (int) $resourceData['category_id']
        );
        $sectionType = (string) $section->resource_type;

        $this->resourceAdminValidationService->assertResourceDataValidForSectionType(
            $resourceData,
            $sectionType,
            null
        );

        $payload = $this->resourcePayloadBuilderService->buildPayload(
            $resourceData,
            $sectionType
        );

        /** @var Resource $resource */
        $resource = $this->resourceRepository->create($payload);
        $this->resourceMediaPersistenceService->syncMedia(
            $resource,
            $resourceData,
            $sectionType
        );

        return $resource;
    }

    public function updateResource(string $resourceUuid, array $resourceData): bool
    {
        /** @var Resource $resource */
        $resource = $this->resourceRepository->findByUuid($resourceUuid, ['*'], ['media']);

        $section = $this->resourceAdminValidationService->findSectionForCategoryOrFailValidation(
            (int) ($resourceData['section_id'] ?? $resource->section_id),
            (int) ($resourceData['category_id'] ?? $resource->category_id)
        );
        $sectionType = (string) $section->resource_type;

        $this->resourceAdminValidationService->assertResourceDataValidForSectionType(
            $resourceData,
            $sectionType,
            $resource
        );

        $payload = $this->resourcePayloadBuilderService->buildPayload(
            $resourceData,
            $sectionType,
            $resource
        );
        $updated = $resource->update($payload);

        $this->resourceMediaPersistenceService->syncMedia(
            $resource,
            $resourceData,
            $sectionType
        );

        return $updated;
    }


    public function deleteResourceByUuid(string $resourceUuid): bool
    {
        /** @var Resource $resource */
        $resource = $this->resourceRepository->findByUuid($resourceUuid, ['*'], ['media']);
        $resource->media()->delete();

        return $resource->delete();
    }

}
