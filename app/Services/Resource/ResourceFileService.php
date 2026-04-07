<?php declare(strict_types=1);

// app/Services/Resource/ResourceFileService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceFileHelperService;
use App\Contracts\Resource\IResourceFileService;
use App\Contracts\Resource\IResourceFileUploadService;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceFileService implements IResourceFileService
{
    /**
     * @param IResourceFileHelperService $fileHelperService
     * @param IResourceFileUploadService $fileUploadService
     */
    public function __construct(
        protected IResourceFileHelperService $fileHelperService,
        protected IResourceFileUploadService $fileUploadService
    ) {}

    /**
     * @param  string|null  $path
     * @return string|null
     */
    public function getFileUrl(?string $path): ?string
    {
        return $this->fileHelperService->getFileUrl($path);
    }

    /**
     * @param  string  $resourceUuid
     * @param  string  $mediaKey
     * @return string|null
     */
    public function resolveStoredPathForMediaKey(
        string $resourceUuid,
        string $mediaKey
    ): ?string {
        return $this->fileHelperService->resolveStoredPathForMediaKey(
            $resourceUuid,
            $mediaKey
        );
    }

    /**
     * @param  Resource  $resource
     * @return array
     */
    public function getResourceFileUrls(Resource $resource): array
    {
        return $this->fileHelperService->getResourceFileUrls($resource);
    }

    /**
     * @param  Resource  $resource
     * @return Resource
     */
    public function appendResourceFileUrls(Resource $resource): Resource
    {
        return $this->fileHelperService->appendResourceFileUrls($resource);
    }

    /**
     * @return int
     */
    public function getChunkSizeBytes(): int
    {
        return $this->fileUploadService->getChunkSizeBytes();
    }

    /**
     * @param  Request  $request
     * @return array
     */
    public function uploadChunkedFile(Request $request): array
    {
        return $this->fileUploadService->uploadChunkedFile($request);
    }
}
