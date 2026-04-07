<?php declare(strict_types=1);

namespace App\Contracts;

use App\Models\Resource;

/**
 * Resource media rows, URLs, sync after create/update, and admin media-key path resolution.
 */
interface IResourceMediaPersistenceService
{
    /**
     * @return string|null
     */
    public function resolveStoredPathForMediaKey(string $resourceUuid, string $mediaKey): ?string;

    /**
     * @return array<string, string|null>
     */
    public function getResourceFileUrls(Resource $resource): array;

    /**
     * @return Resource
     */
    public function appendResourceFileUrls(Resource $resource): Resource;

    /**
     * @param array<string, mixed> $resourceData
     */
    public function syncMedia(Resource $resource, array $resourceData, string $sectionType): void;
}
