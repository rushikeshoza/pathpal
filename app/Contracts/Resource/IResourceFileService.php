<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceFileService.php

namespace App\Contracts\Resource;

use App\Models\Resource;
use Illuminate\Http\Request;

interface IResourceFileService
{
    /**
     * @param  string|null  $path
     * @return string|null
     */
    public function getFileUrl(?string $path): ?string;

    /**
     * @param  string  $resourceUuid
     * @param  string  $mediaKey
     * @return string|null
     */
    public function resolveStoredPathForMediaKey(string $resourceUuid, string $mediaKey): ?string;

    /**
     * @param  Resource  $resource
     * @return array
     */
    public function getResourceFileUrls(Resource $resource): array;

    /**
     * @param  Resource  $resource
     * @return Resource
     */
    public function appendResourceFileUrls(Resource $resource): Resource;

    /**
     * @return int
     */
    public function getChunkSizeBytes(): int;

    /**
     * @param  Request  $request
     * @return array
     */
    public function uploadChunkedFile(Request $request): array;
}
