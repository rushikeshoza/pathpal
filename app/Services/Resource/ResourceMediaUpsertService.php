<?php declare(strict_types=1);

// app/Services/Resource/ResourceMediaUpsertService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceFileUploadService;
use App\Models\Resource;
use App\Repositories\ResourceMediaRepository;

class ResourceMediaUpsertService
{
    /**
     * @param ResourceMediaRepository $resourceMediaRepository
     * @param IResourceFileUploadService $fileUploadService
     */
    public function __construct(
        protected ResourceMediaRepository $resourceMediaRepository,
        protected IResourceFileUploadService $fileUploadService
    ) {}

    /**
     * @param Resource $resource
     * @param \Illuminate\Http\UploadedFile|null $file
     * @param string $mediaType
     * @param int|null $duration
     * @param string $basePath
     * @return void
     */
    public function upsertFromUpload(
        Resource $resource,
        ?\Illuminate\Http\UploadedFile $file,
        string $mediaType,
        ?int $duration,
        string $basePath
    ): void {
        if (! $file) {
            return;
        }

        $filePath = $this->fileUploadService->uploadFile($file, $basePath);
        $this->updateOrCreateMedia($resource, $mediaType, $duration, [
            'file_url' => $filePath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType(),
        ]);
    }

    /**
     * @param Resource $resource
     * @param string|null $filePath
     * @param string $mediaType
     * @param int|null $duration
     * @return void
     */
    public function upsertFromPath(
        Resource $resource,
        ?string $filePath,
        string $mediaType,
        ?int $duration
    ): void {
        if (empty($filePath)) {
            return;
        }

        $this->updateOrCreateMedia($resource, $mediaType, $duration, [
            'file_url' => $filePath,
            'file_size' => null,
            'mime_type' => null,
        ]);
    }

    /**
     * @param Resource $resource
     * @param string $mediaType
     * @param int|null $duration
     * @param array $data
     * @return void
     */
    private function updateOrCreateMedia(
        Resource $resource,
        string $mediaType,
        ?int $duration,
        array $data
    ): void {
        /** @var \App\Models\ResourceMedia|null $existingMedia */
        $existingMedia = $resource->media()
            ->where('media_type', '=', $mediaType)
            ->where('duration_minutes', '=', $duration)
            ->first();

        if ($existingMedia) {
            $existingMedia->update($data);

            return;
        }

        $this->resourceMediaRepository->create(array_merge([
            'resource_id' => $resource->id,
            'media_type' => $mediaType,
            'duration_minutes' => $duration,
        ], $data));
    }
}
