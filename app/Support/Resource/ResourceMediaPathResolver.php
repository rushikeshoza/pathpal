<?php declare(strict_types=1);

namespace App\Support\Resource;

use App\Models\Resource;
use Illuminate\Support\Collection;

class ResourceMediaPathResolver
{
    /**
     * @param Resource $resource
     *
     * @return array{
     *     existingAudio2Path: string|null,
     *     existingAudio5Path: string|null,
     *     existingAudio10Path: string|null,
     *     existingPdfPath: string|null,
     *     hasAudio2Min: bool,
     *     hasAudio5Min: bool,
     *     hasAudio10Min: bool,
     *     hasPdfFile: bool
     * }
     */
    public function resolveForView(Resource $resource): array
    {
        /** @var Collection<int, mixed> $media */
        $media = $resource->media ?? collect();

        $existingAudio2Path = $this->firstMediaFileUrl($media, 'AUDIO', 2);
        $existingAudio5Path = $this->firstMediaFileUrl($media, 'AUDIO', 5);
        $existingAudio10Path = $this->firstMediaFileUrl($media, 'AUDIO', 10);
        $existingPdfPath = $this->firstMediaFileUrl($media, 'PDF', null);

        return [
            'existingAudio2Path' => $existingAudio2Path,
            'existingAudio5Path' => $existingAudio5Path,
            'existingAudio10Path' => $existingAudio10Path,
            'existingPdfPath' => $existingPdfPath,
            'hasAudio2Min' => $existingAudio2Path !== null && $existingAudio2Path !== '',
            'hasAudio5Min' => $existingAudio5Path !== null && $existingAudio5Path !== '',
            'hasAudio10Min' => $existingAudio10Path !== null && $existingAudio10Path !== '',
            'hasPdfFile' => $existingPdfPath !== null && $existingPdfPath !== '',
        ];
    }

    /**
     * @param Collection<int, mixed> $media
     * @param string                $mediaType
     * @param int|null              $durationMinutes
     */
    private function firstMediaFileUrl(Collection $media, string $mediaType, ?int $durationMinutes): ?string
    {
        $match = $media->first(static function ($m) use ($mediaType, $durationMinutes) {
            $isObject = is_object($m);
            $hasMediaType = $isObject
                && isset($m->media_type)
                && (string) $m->media_type === $mediaType;
            $matchesDuration = $durationMinutes === null
                || ($isObject
                    && isset($m->duration_minutes)
                    && (int) $m->duration_minutes === $durationMinutes);

            return $hasMediaType && $matchesDuration;
        });

        $url = is_object($match) && isset($match->file_url)
            ? trim((string) $match->file_url)
            : '';

        return $url !== '' ? $url : null;
    }
}
