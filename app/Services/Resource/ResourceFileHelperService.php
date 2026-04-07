<?php declare(strict_types=1);

// app/Services/Resource/ResourceFileHelperService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceFileHelperService;
use App\Models\Resource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class ResourceFileHelperService implements IResourceFileHelperService
{
    /**
     * @param  string|null  $path
     * @return string|null
     */
    public function getFileUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $diskName = $this->resolveDisk();
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk($diskName);

        if ($diskName === 's3') {
            $expiryMinutes = (int) config('resources.temporary_url_expiry_minutes', 10);
            return $disk->temporaryUrl($path, now()->addMinutes($expiryMinutes));
        }

        return $disk->url($path);
    }

    /**
     * @param  string  $resourceUuid
     * @param  string  $mediaKey
     * @return string|null
     */
    public function resolveStoredPathForMediaKey(string $resourceUuid, string $mediaKey): ?string
    {
        /** @var Resource|null $resource */
        $resource = Resource::query()
            ->where('uuid', '=', $resourceUuid)
            ->with(['media'])
            ->first();
        
        if (! $resource instanceof Resource) {
            return null;
        }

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
     * @param  Resource  $resource
     * @return array
     */
    public function getResourceFileUrls(Resource $resource): array
    {
        $resource->loadMissing('media');
        $media = $resource->media;

        return [
            'display_image_url' => $this->getFileUrl($resource->display_image_path),
            'audio_2_min_url' => $this->getFileUrl($this->firstMediaStoredPath($media, 'AUDIO', 2)),
            'audio_5_min_url' => $this->getFileUrl($this->firstMediaStoredPath($media, 'AUDIO', 5)),
            'audio_10_min_url' => $this->getFileUrl($this->firstMediaStoredPath($media, 'AUDIO', 10)),
            'pdf_file_url' => $this->getFileUrl($this->firstMediaStoredPath($media, 'PDF', null)),
        ];
    }

    /**
     * @param  Resource  $resource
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
     * @param Collection $media
     * @param string $mediaType
     * @param int|null $durationMinutes
     * @return string|null
     */
    private function firstMediaStoredPath(Collection $media, string $mediaType, ?int $durationMinutes): ?string
    {
        foreach ($media as $m) {
            if (! is_object($m) || (string) ($m->media_type ?? '') !== $mediaType) {
                continue;
            }
            
            if ($durationMinutes !== null && (int) ($m->duration_minutes ?? 0) !== $durationMinutes) {
                continue;
            }

            $path = trim((string) ($m->file_url ?? ''));
            if ($path !== '') {
                return $path;
            }
        }

        return null;
    }

    /**
     * @param mixed $value
     * @return string|null
     */
    private function trimmedNullableString(mixed $value): ?string
    {
        $trimmed = trim((string) $value);
        return ($trimmed !== '') ? $trimmed : null;
    }

    /**
     * @return string
     */
    private function resolveDisk(): string
    {
        return (string) config('resources.uploads.disk', config('filesystems.default'));
    }
}
