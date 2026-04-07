<?php declare(strict_types=1);

// app/Services/Resource/ResourcePayloadService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceFileUploadService;
use App\Contracts\IResourceRepository;
use App\Enums\ResourceTypeEnum;
use App\Models\Resource;

class ResourcePayloadService
{
    private const PATH_IMAGES = 'resources/images';

    /**
     * @param IResourceRepository $resourceRepository
     * @param IResourceFileUploadService $fileUploadService
     */
    public function __construct(
        protected IResourceRepository $resourceRepository,
        protected IResourceFileUploadService $fileUploadService
    ) {}

    /**
     * @param array $resourceData
     * @param string $sectionType
     * @param Resource|null $existingResource
     * @return array
     */
    public function buildPayload(
        array $resourceData,
        string $sectionType,
        ?Resource $existingResource = null
    ): array {
        $title = (string) ($resourceData['title'] ?? $existingResource?->title);
        $description = $this->sanitizeRichText(
            $resourceData['content_text'] ?? $existingResource?->description
        );

        $payload = [
            'title' => $title,
            'slug' => null,
            'category_id' => (int) $resourceData['category_id'],
            'section_id' => (int) $resourceData['section_id'],
            'description' => $description,
            'resource_type' => $this->mapSectionTypeToResourceType($sectionType),
            'is_published' => true,
            'resource_video_id' => $resourceData['resource_video_id']
                ?? $existingResource?->resource_video_id,
            'published_at' => $resourceData['content_created_date'] ?? null,
            'display_image_path' => $this->resolveDisplayImagePath(
                $resourceData,
                $existingResource
            ),
        ];

        if ($sectionType === ResourceTypeEnum::WORKSHOP->value) {
            return $this->applyWorkshopData(
                $payload,
                (int) ($resourceData['workshop_id'] ?? 0)
            );
        }

        $payload['workshop_id'] = null;

        if ($sectionType !== ResourceTypeEnum::AUDIO_VIDEO->value) {
            $payload['resource_video_id'] = null;
        }

        return $payload;
    }

    /**
     * @param array $resourceData
     * @param Resource|null $existingResource
     * @return string|null
     */
    private function resolveDisplayImagePath(
        array $resourceData,
        ?Resource $existingResource
    ): ?string {
        if (($resourceData['display_image'] ?? null) instanceof \Illuminate\Http\UploadedFile) {
            return $this->fileUploadService->uploadFile(
                $resourceData['display_image'],
                self::PATH_IMAGES
            );
        }

        if (! empty($resourceData['display_image_uploaded_path'])) {
            return (string) $resourceData['display_image_uploaded_path'];
        }

        return $existingResource?->display_image_path;
    }

    /**
     * @param array $payload
     * @param int $workshopId
     * @return array
     */
    private function applyWorkshopData(array $payload, int $workshopId): array
    {
        $workshop = $this->resourceRepository->getPastWorkshopById($workshopId);

        if (! $workshop) {
            $payload['workshop_id'] = null;

            return $payload;
        }

        $payload['workshop_id'] = $workshop->id;
        $payload['title'] = $workshop->title;
        $payload['display_image_path'] = $workshop->workshop_image_path
            ?? $payload['display_image_path']
            ?? null;

        return $payload;
    }

    /**
     * @param string $sectionType
     * @return string
     */
    private function mapSectionTypeToResourceType(string $sectionType): string
    {
        return match ($sectionType) {
            ResourceTypeEnum::PDF->value => 'PDF',
            ResourceTypeEnum::AUDIO_VIDEO->value => 'AUDIO',
            ResourceTypeEnum::WORKSHOP->value => 'WORKSHOP',
            default => 'CONTENT',
        };
    }

    /**
     * @param string|null $html
     * @return string|null
     */
    private function sanitizeRichText(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><a><blockquote><h1><h2><h3><h4><h5><h6>';
        $sanitized = (string) strip_tags(trim($html), $allowedTags);
        $sanitized = (string) preg_replace(
            '/\son\w+\s*=\s*("[^"]*+"|\'[^\']*+\'|[^\s>]+)/iu',
            '',
            $sanitized
        );

        return (string) preg_replace_callback(
            '/\s(href|src)\s*=\s*("[^"]*+"|\'[^\']*+\'|[^\s>]+)/iu',
            static function (array $matches): string {
                $attribute = strtolower((string) $matches[1]);
                $quote = (string) $matches[2];
                $value = trim((string) $matches[3], "\"'");

                if (str_starts_with(strtolower($value), 'javascript:')) {
                    return '';
                }

                return " {$attribute}={$quote}{$value}{$quote}";
            },
            $sanitized
        );
    }
}
