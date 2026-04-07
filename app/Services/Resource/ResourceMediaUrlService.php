<?php declare(strict_types=1);

// app/Services/Resource/ResourceMediaUrlService.php

namespace App\Services\Resource;

use App\Contracts\IResourceFileUploadService;
use App\Models\Resource;
use App\Repositories\ResourceRepository;
use Illuminate\Support\Collection;

class ResourceMediaUrlService
{
    /**
     * @param ResourceRepository $resourceRepository
     * @param IResourceFileUploadService $resourceFileUploadService
     */
    public function __construct(
        private readonly ResourceRepository $resourceRepository,
        private readonly IResourceFileUploadService $resourceFileUploadService,
    ) {
    }

    /**
     * @param string $resourceUuid
     * @param string $mediaKey
     * @return string|null
     */
    public function resolveStoredPathForMediaKey(
        string $resourceUuid,
        string $mediaKey
    ): ?string {
        /** @var Resource $resource */
        $resource = $this->resourceRepository->findByUuid($resourceUuid, ['*'], ['media']);

        if (! $resource instanceof Resource) {
            return null;
        }

        $resource->loadMissing('media');
        $media = $resource->media ?? collect();

        return match ($mediaKey) {
            'display-image' => $this->trimmedNullableString($resource->display_image_path),
            'audio-2' => $this->firstMediaStoredPath($media, 'AUDIO', 2),
            'audio-5' => $this->firstMediaStoredPath($media, 'AUDIO', 5),
            'audio-10' => $this->firstMediaStoredPath($media, 'AUDIO', 10),
            'pdf' => $this->firstMediaStoredPath($media, 'PDF', null),
            default => null,
        };
    }

    /**
     * @param Resource $resource
     * @return array<string, string|null>
     */
    public function getResourceFileUrls(Resource $resource): array
    {
        $resource->loadMissing('media');

        $media = $resource->media;
        $audio2 = $media->first(
            fn ($item) => $item->media_type === 'AUDIO' && (int) $item->duration_minutes === 2
        )?->file_url;
        $audio5 = $media->first(
            fn ($item) => $item->media_type === 'AUDIO' && (int) $item->duration_minutes === 5
        )?->file_url;
        $audio10 = $media->first(
            fn ($item) => $item->media_type === 'AUDIO' && (int) $item->duration_minutes === 10
        )?->file_url;
        $pdf = $media->first(fn ($item) => $item->media_type === 'PDF')?->file_url;

        return [
            'display_image_url' => $this->resourceFileUploadService->getFileUrl($resource->display_image_path),
            'audio_2_min_url' => $this->resourceFileUploadService->getFileUrl($audio2),
            'audio_5_min_url' => $this->resourceFileUploadService->getFileUrl($audio5),
            'audio_10_min_url' => $this->resourceFileUploadService->getFileUrl($audio10),
            'pdf_file_url' => $this->resourceFileUploadService->getFileUrl($pdf),
        ];
    }

    /**
     * @param Resource $resource
     * @return Resource
     */
    public function appendResourceFileUrls(Resource $resource): Resource
    {
        foreach ($this->getResourceFileUrls($resource) as $key => $value) {
            $resource->setAttribute($key, $value);
        }

        return $resource;
    }

    /**
     * @param Collection<int, mixed> $media
     * @param string $mediaType
     * @param int|null $durationMinutes
     * @return string|null
     */
    private function firstMediaStoredPath(
        Collection $media,
        string $mediaType,
        ?int $durationMinutes
    ): ?string {
        foreach ($media as $mediaItem) {
            if (! $this->matchesStoredPathCriteria($mediaItem, $mediaType, $durationMinutes)) {
                continue;
            }

            $path = isset($mediaItem->file_url) ? trim((string) $mediaItem->file_url) : '';

            if ($path !== '') {
                return $path;
            }
        }

        return null;
    }

    /**
     * @param mixed $mediaItem
     * @param string $mediaType
     * @param int|null $durationMinutes
     * @return bool
     */
    private function matchesStoredPathCriteria(
        mixed $mediaItem,
        string $mediaType,
        ?int $durationMinutes
    ): bool {
        if (
            ! is_object($mediaItem)
            || ! isset($mediaItem->media_type)
            || (string) $mediaItem->media_type !== $mediaType
        ) {
            return false;
        }

        return $durationMinutes === null
            || (isset($mediaItem->duration_minutes)
                && (int) $mediaItem->duration_minutes === $durationMinutes);
    }

    /**
     * @param mixed $value
     * @return string|null
     */
    private function trimmedNullableString(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
