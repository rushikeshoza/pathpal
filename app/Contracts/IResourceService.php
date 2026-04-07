<?php declare(strict_types=1);

namespace App\Contracts;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface IResourceService
{
    public function getFileUrl(?string $path): ?string;
    public function resolveStoredPathForMediaKey(string $resourceUuid, string $mediaKey): ?string;
    public function getResourceFileUrls(Resource $resource): array;
    public function appendResourceFileUrls(Resource $resource): Resource;
    public function getChunkSizeBytes(): int;
    public function uploadChunkedFile(\Illuminate\Http\Request $request): array;
    public function createResource(array $resourceData): Model;
    public function updateResource(string $resourceUuid, array $resourceData): bool;
    public function deleteResourceByUuid(string $resourceUuid): bool;
}
