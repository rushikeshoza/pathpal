<?php declare (strict_types = 1);

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceValidationService;
use App\Enums\ResourceTypeEnum;
use App\Models\Resource;
use App\Repositories\ResourceSectionRepository;
use App\Repositories\WorkshopRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ResourceValidationService implements IResourceValidationService
{
    /**
     * @param ResourceSectionRepository $resourceSectionRepository
     * @param WorkshopRepository $workshopRepository
     */
    public function __construct(
        protected ResourceSectionRepository $resourceSectionRepository,
        protected WorkshopRepository $workshopRepository
    ) {}

    /**
     * @param int $sectionId
     * @param int $categoryId
     * @return Model
     * @throws ValidationException
     */
    public function validateSectionForCategory(int $sectionId, int $categoryId): Model
    {
        try {
            return $this->resourceSectionRepository->query()
                ->whereKey($sectionId)
                ->whereRaw('category_id = ?', [$categoryId])
                ->firstOrFail();
        } catch (\Throwable) {
            throw ValidationException::withMessages([
                'section_id' => [trans('resources.validation.section_category_mismatch')],
            ]);
        }
    }

    /**
     * @param array $resourceData
     * @param string $sectionType
     * @param Resource|null $existingResource
     * @throws ValidationException
     */
    public function assertResourceDataValid(
        array $resourceData,
        string $sectionType,
        ?Resource $existingResource
    ): void {
        $errors = [];

        if ($sectionType === ResourceTypeEnum::AUDIO_VIDEO->value) {
            $this->validateAudioVideoData($resourceData, $existingResource, $errors);
        } elseif ($sectionType === ResourceTypeEnum::PDF->value) {
            $this->validatePdfData($resourceData, $existingResource, $errors);
        } elseif ($sectionType === ResourceTypeEnum::CONTENT->value) {
            $this->validateContentData($resourceData, $errors);
        } elseif ($sectionType === ResourceTypeEnum::WORKSHOP->value) {
            $this->validateWorkshopData($resourceData, $errors);
        } else {
            // No specific data validation required for default content type
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * Summary of validateAudioVideoData
     * @param array $resourceData
     * @param mixed $existingResource
     * @param array $errors
     * @return void
     */
    private function validateAudioVideoData(array $resourceData, ?Resource $existingResource, array &$errors): void
    {
        $existing   = $existingResource?->loadMissing('media')->media;
        $hasAudio2  = $existingResource !== null ? $this->resourceHasAudioDuration($existing, 2) : false;
        $hasAudio5  = $existingResource !== null ? $this->resourceHasAudioDuration($existing, 5) : false;
        $hasAudio10 = $existingResource !== null ? $this->resourceHasAudioDuration($existing, 10) : false;
        $hasVideo   = $existingResource !== null && ! empty($existingResource->resource_video_id);

        if (! $hasAudio2 && empty($resourceData['audio_2_min']) && empty($resourceData['audio_2_min_uploaded_path'])) {
            $errors['audio_2_min'][] = trans('resources.validation.audio_2_required');
        }
        if (! $hasAudio5 && empty($resourceData['audio_5_min']) && empty($resourceData['audio_5_min_uploaded_path'])) {
            $errors['audio_5_min'][] = trans('resources.validation.audio_5_required');
        }
        if (! $hasAudio10 && empty($resourceData['audio_10_min'])
            && empty($resourceData['audio_10_min_uploaded_path'])) {
            $errors['audio_10_min'][] = trans('resources.validation.audio_10_required');
        }
        if (! $hasVideo && empty($resourceData['resource_video_id'])) {
            $errors['resource_video_id'][] = trans('resources.validation.video_option_required');
        }
    }

    /**
     * Summary of validatePdfData
     * @param array $resourceData
     * @param mixed $existingResource
     * @param array $errors
     * @return void
     */
    private function validatePdfData(array $resourceData, ?Resource $existingResource, array &$errors): void
    {
        $existing = $existingResource?->loadMissing('media')->media;
        $hasPdf   = $existingResource !== null ? $this->resourceHasPdf($existing) : false;
        if (! $hasPdf && empty($resourceData['pdf_file']) && empty($resourceData['pdf_file_uploaded_path'])) {
            $errors['pdf_file'][] = trans('resources.validation.pdf_required');
        }
    }

    /**
     * Summary of validateContentData
     * @param array $resourceData
     * @param array $errors
     * @return void
     */
    private function validateContentData(array $resourceData, array &$errors): void
    {
        if (empty($resourceData['content_created_date'])) {
            $errors['content_created_date'][] = trans('resources.validation.content_date_required');
        }
        if (empty($resourceData['content_text'])) {
            $errors['content_text'][] = trans('resources.validation.content_text_required');
        }
    }

    /**
     * Summary of validateWorkshopData
     * @param array $resourceData
     * @param array $errors
     * @return void
     */
    private function validateWorkshopData(array $resourceData, array &$errors): void
    {
        if (empty($resourceData['workshop_id'])) {
            $errors['workshop_id'][] = trans('resources.validation.workshop_required');
        } else {
            $workshopOk = $this->workshopRepository->isValidPastWorkshopForResource(
                (int) $resourceData['workshop_id']
            );
            if (! $workshopOk) {
                $errors['workshop_id'][] = trans('resources.validation.workshop_invalid');
            }
        }
    }

    /**
     * Summary of resourceHasAudioDuration
     * @param mixed $media
     * @param int $minutes
     * @return bool
     */
    private function resourceHasAudioDuration(?Collection $media, int $minutes): bool
    {
        return $media !== null && (bool) $media->first(
            static fn($m) => is_object($m)
            && isset($m->media_type, $m->duration_minutes)
            && (string) $m->media_type === 'AUDIO'
            && (int) $m->duration_minutes === $minutes
        );
    }

    /**
     * Summary of resourceHasPdf
     * @param mixed $media
     * @return bool
     */
    private function resourceHasPdf(?Collection $media): bool
    {
        return $media !== null && (bool) $media->first(
            static fn($m) => is_object($m) && isset($m->media_type) && (string) $m->media_type === 'PDF'
        );
    }
}
