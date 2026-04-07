<?php declare(strict_types=1);

namespace App\Services;

use DomainException;
use App\Enums\ResourceTypeEnum;
use App\Repositories\ResourceSectionRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ResourceSectionService
{
    /**
     * @var ResourceSectionRepository The repository for dealing with resource section data.
     */
    protected ResourceSectionRepository $resourceSectionRepository;

    /**
       * @param ResourceSectionRepository $resourceSectionRepository
       * The repository for interacting with resource section data.
     */
    public function __construct(ResourceSectionRepository $resourceSectionRepository)
    {
        $this->resourceSectionRepository = $resourceSectionRepository;
    }

    /**
     * Get the query builder for resource section.
     * @return Builder
     */
    public function getResourceSectionsQuery(): Builder
    {
        return $this->resourceSectionRepository->query()->with('category:id,name');
    }

    public function getResourceTypeOptions(): array
    {
        return [
            ResourceTypeEnum::AUDIO_VIDEO->value => trans('resourceSection.types.audio_video'),
            ResourceTypeEnum::PDF->value => trans('resourceSection.types.pdf'),
            ResourceTypeEnum::CONTENT->value => trans('resourceSection.types.content'),
            ResourceTypeEnum::WORKSHOP->value => trans('resourceSection.types.workshop'),
        ];
    }

    /**
     * Get section options for dropdowns.
     *
     * @param int|null $categoryId
     * @return Collection
     */
    public function getSectionOptions(?int $categoryId = null): Collection
    {
        return $this->resourceSectionRepository->getSectionOptions($categoryId);
    }

    /**
     * Create a new resource section.
     * @param array $resourceSectionData The data for creating the resource section.
     * @return Model The created resource section data.
     */
    public function createResourceSection(array $resourceSectionData): Model
    {
        return $this->resourceSectionRepository->create($resourceSectionData);
    }

    /**
     * Update an existing resource section.
     * @param string $resourceSectionUuid The UUID of the resource section to be updated.
     * @param array  $resourceSectionData The data for updating the resource section.
     * @return bool True on successful update, false otherwise.
     */
    public function updateResourceSection(string $resourceSectionUuid, array $resourceSectionData): bool
    {
        return $this->resourceSectionRepository->updateByUuid($resourceSectionUuid, $resourceSectionData);
    }

    /**
     * Find a resource section by its UUID.
     * @param string $uuid The UUID of the resource section.
     * @return Model|null The resource section model or null if not found.
     */
    public function findByResourceSectionUuid(string $uuid): ?Model
    {
        return $this->resourceSectionRepository->findByUuid($uuid);
    }

    /**
     * Delete an existing resource section.
     * @param string $resourceSectionUuid The Uuid of the resource section to be deleted.
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteResourceSectionByUuid(string $resourceSectionUuid): bool
    {
        $resourceSection = $this->resourceSectionRepository->findByUuid($resourceSectionUuid);
        if (! $resourceSection) {
            return false;
        }

        $hasResources = $this->resourceSectionRepository->sectionHasResources($resourceSection->id);

        if ($hasResources) {
            throw new DomainException(trans('resourceSection.delete_not_allowed'));
        }

        return $this->resourceSectionRepository->deleteByUuid($resourceSectionUuid);
    }
}
