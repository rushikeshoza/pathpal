<?php declare(strict_types=1);

// app/Services/Resource/ResourceAdminValidationService.php

namespace App\Services\Resource;

use App\Contracts\IResourceAdminValidationService;
use App\Enums\ResourceTypeEnum;
use App\Models\Resource;
use App\Repositories\ResourceSectionRepository;
use App\Repositories\WorkshopRepository as AdminWorkshopRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ResourceAdminValidationService implements IResourceAdminValidationService
{
    public function __construct(
        private readonly ResourceSectionRepository $resourceSectionRepository,
        private readonly AdminWorkshopRepository $workshopRepository,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function findSectionForCategoryOrFailValidation(int $sectionId, int $categoryId): Model
    {
        try {
            return $this->findSectionForCategory($sectionId, $categoryId);
        } catch (\Throwable) {
            throw ValidationException::withMessages([
                'section_id' => [trans('resources.validation.section_category_mismatch')],
            ]);
        }
    }

    private function findSectionForCategory(int $sectionId, int $categoryId): Model
    {
        return $this->resourceSectionRepository->query()
            ->whereKey($sectionId)
            ->where('category_id', $categoryId)
            ->firstOrFail();
    }

    /**
     * @inheritDoc
     */
    public function assertResourceDataValidForSectionType(
        array $resourceData,
        string $sectionType,
        ?Resource $existingResource
    ): void {
        $errors = match ($sectionType) {
            ResourceTypeEnum::AUDIO_VIDEO->value => $this->collectAudioVideoSectionValidationErrors(
                $resourceData,
                $existingResource
            ),
            ResourceTypeEnum::PDF->value => $this->collectPdfSectionValidationErrors($resourceData, $existingResource),
            ResourceTypeEnum::CONTENT->value => $this->collectContentSectionValidationErrors($resourceData),
            ResourceTypeEnum::WORKSHOP->value => $this->collectWorkshopSectionValidationErrors($resourceData),
            default => [],
        };

        if ($errors === []) {
            return;
        }

        throw ValidationException::withMessages($errors);
    }

    /**
     * @param array<string, mixed> $resourceData
     *
     * @return array<string, list<string>>
     */
    private function collectAudioVideoSectionValidationErrors(array $resourceData, ?Resource $existingResource): array
    {
        $errors = [];
        $existing = $existingResource?->loadMissing('media')->media;

        foreach ($this->audioVideoRequiredSlotDefinitions() as $minutes => $slot) {
            $hasExisting = $existingResource !== null && $this->resourceHasAudioDuration($existing, $minutes);
            if ($hasExisting || ! empty($resourceData[$slot['file']]) || ! empty($resourceData[$slot['path']])) {
                continue;
            }

            $errors[$slot['file']][] = trans($slot['messageKey']);
        }

        $hasVideo = $existingResource !== null && ! empty($existingResource->resource_video_id);
        if (! $hasVideo && empty($resourceData['resource_video_id'])) {
            $errors['resource_video_id'][] = trans('resources.validation.video_option_required');
        }

        return $errors;
    }

    /**
     * @return array<int, array{file: string, path: string, messageKey: string}>
     */
    private function audioVideoRequiredSlotDefinitions(): array
    {
        return [
            2 => [
                'file' => 'audio_2_min',
                'path' => 'audio_2_min_uploaded_path',
                'messageKey' => 'resources.validation.audio_2_required',
            ],
            5 => [
                'file' => 'audio_5_min',
                'path' => 'audio_5_min_uploaded_path',
                'messageKey' => 'resources.validation.audio_5_required',
            ],
            10 => [
                'file' => 'audio_10_min',
                'path' => 'audio_10_min_uploaded_path',
                'messageKey' => 'resources.validation.audio_10_required',
            ],
        ];
    }

    /**
     * @param array<string, mixed> $resourceData
     *
     * @return array<string, list<string>>
     */
    private function collectPdfSectionValidationErrors(array $resourceData, ?Resource $existingResource): array
    {
        $existing = $existingResource?->loadMissing('media')->media;
        $hasPdf = $existingResource !== null ? $this->resourceHasPdf($existing) : false;
        if ($hasPdf || ! empty($resourceData['pdf_file']) || ! empty($resourceData['pdf_file_uploaded_path'])) {
            return [];
        }

        return [
            'pdf_file' => [trans('resources.validation.pdf_required')],
        ];
    }

    /**
     * @param array<string, mixed> $resourceData
     *
     * @return array<string, list<string>>
     */
    private function collectContentSectionValidationErrors(array $resourceData): array
    {
        $errors = [];
        if (empty($resourceData['content_created_date'])) {
            $errors['content_created_date'][] = trans('resources.validation.content_date_required');
        }
        if (empty($resourceData['content_text'])) {
            $errors['content_text'][] = trans('resources.validation.content_text_required');
        }

        return $errors;
    }

    /**
     * @param array<string, mixed> $resourceData
     *
     * @return array<string, list<string>>
     */
    private function collectWorkshopSectionValidationErrors(array $resourceData): array
    {
        if (empty($resourceData['workshop_id'])) {
            return [
                'workshop_id' => [trans('resources.validation.workshop_required')],
            ];
        }

        $workshopOk = $this->workshopRepository->isValidPastWorkshopForResource(
            (int) $resourceData['workshop_id']
        );
        if (! $workshopOk) {
            return [
                'workshop_id' => [trans('resources.validation.workshop_invalid')],
            ];
        }

        return [];
    }

    /**
     * @param Collection<int, mixed>|null $media
     */
    private function resourceHasAudioDuration(?Collection $media, int $minutes): bool
    {
        if ($media === null) {
            return false;
        }

        return (bool) $media->first(
            static fn ($m) => is_object($m)
                && isset($m->media_type, $m->duration_minutes)
                && (string) $m->media_type === 'AUDIO'
                && (int) $m->duration_minutes === $minutes
        );
    }

    /**
     * @param Collection<int, mixed>|null $media
     */
    private function resourceHasPdf(?Collection $media): bool
    {
        if ($media === null) {
            return false;
        }

        return (bool) $media->first(
            static fn ($m) => is_object($m) && isset($m->media_type) && (string) $m->media_type === 'PDF'
        );
    }
}
