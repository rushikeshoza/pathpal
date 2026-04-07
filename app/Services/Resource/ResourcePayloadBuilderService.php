<?php declare(strict_types=1);

// app/Services/Resource/ResourcePayloadBuilderService.php

namespace App\Services\Resource;

use App\Contracts\IResourceFileUploadService;
use App\Contracts\IResourcePayloadBuilderService;
use App\Enums\ResourceTypeEnum;
use App\Models\Resource;
use App\Repositories\ResourceRepository;
use Illuminate\Http\UploadedFile;

class ResourcePayloadBuilderService implements IResourcePayloadBuilderService
{
    public function __construct(
        private readonly ResourceRepository $resourceRepository,
        private readonly IResourceFileUploadService $resourceFileUploadService,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function buildPayload(
        array $resourceData,
        string $sectionType,
        ?Resource $existingResource = null
    ): array {
        $title = (string) ($resourceData['title'] ?? $existingResource?->title);
        $description = $this->sanitizeRichText($resourceData['content_text'] ?? ($existingResource?->description));

        $payload = [
            'title' => $title,
            'slug' => null,
            'category_id' => (int) $resourceData['category_id'],
            'section_id' => (int) $resourceData['section_id'],
            'description' => $description,
            'resource_type' => $this->mapSectionTypeToResourceType($sectionType),
            'is_published' => true,
            'resource_video_id' => $resourceData['resource_video_id'] ?? $existingResource?->resource_video_id,
            'published_at' => $resourceData['content_created_date'] ?? null,
        ];

        if (($resourceData['display_image'] ?? null) instanceof UploadedFile) {
            $payload['display_image_path'] = $this->resourceFileUploadService->uploadFile(
                $resourceData['display_image'],
                'resources/images'
            );
        } elseif (! empty($resourceData['display_image_uploaded_path'])) {
            $payload['display_image_path'] = (string) $resourceData['display_image_uploaded_path'];
        } elseif ($existingResource?->display_image_path) {
            $payload['display_image_path'] = $existingResource->display_image_path;
        } else {
            // No new upload, staged path, or existing image; path may still be set for WORKSHOP below.
        }

        if ($sectionType === ResourceTypeEnum::WORKSHOP->value) {
            $workshop = $this->resourceRepository->getPastWorkshopById((int) ($resourceData['workshop_id'] ?? 0));

            if ($workshop) {
                $payload['workshop_id'] = $workshop->id;
                $payload['title'] = $workshop->title;
                $payload['display_image_path'] = $workshop->workshop_image_path
                    ?? ($payload['display_image_path'] ?? null);
            }
        } else {
            $payload['workshop_id'] = null;
        }

        if ($sectionType !== ResourceTypeEnum::AUDIO_VIDEO->value) {
            $payload['resource_video_id'] = null;
        }

        return $payload;
    }

    private function mapSectionTypeToResourceType(string $sectionType): string
    {
        return match ($sectionType) {
            ResourceTypeEnum::PDF->value => 'PDF',
            ResourceTypeEnum::AUDIO_VIDEO->value => 'AUDIO',
            ResourceTypeEnum::WORKSHOP->value => 'WORKSHOP',
            default => 'CONTENT',
        };
    }

    private function sanitizeRichText(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        $sanitized = trim($html);
        if ($sanitized === '') {
            return null;
        }

        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><a><blockquote><h1><h2><h3><h4><h5><h6>';
        $sanitized = strip_tags($sanitized, $allowedTags);

        $sanitized = (string) preg_replace(
            '/\son\w+\s*=\s*("[^"]*+"|\'[^\x27]*+\'|[^\s>]+)/iu',
            '',
            $sanitized
        );

        $sanitized = (string) preg_replace_callback(
            '/\s(href|src)\s*=\s*(["\'])(.*?)\2/iu',
            static function (array $matches): string {
                $attribute = strtolower((string) $matches[1]);
                $quote = (string) $matches[2];
                $value = trim((string) $matches[3]);

                if (str_starts_with(strtolower($value), 'javascript:')) {
                    return '';
                }

                return " {$attribute}={$quote}{$value}{$quote}";
            },
            $sanitized
        );

        return $sanitized;
    }
}
