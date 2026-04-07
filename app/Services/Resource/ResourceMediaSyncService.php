<?php declare(strict_types=1);

// app/Services/Resource/ResourceMediaSyncService.php

namespace App\Services\Resource;

use App\Enums\ResourceTypeEnum;
use App\Models\Resource;
use App\Repositories\ResourceMediaRepository;
use App\Repositories\ResourceRepository;
use App\Support\Resource\ResourceUploadPathConstants;

class ResourceMediaSyncService
{
    /**
     * @param ResourceRepository $resourceRepository
     * @param ResourceMediaRepository $resourceMediaRepository
     * @param ResourceMediaUpsertService $resourceMediaUpsertService
     */
    public function __construct(
        private readonly ResourceRepository $resourceRepository,
        private readonly ResourceMediaRepository $resourceMediaRepository,
        private readonly ResourceMediaUpsertService $resourceMediaUpsertService,
    ) {
    }

    /**
     * @param Resource $resource
     * @param array<string, mixed> $resourceData
     * @param string $sectionType
     * @return void
     */
    public function syncMedia(Resource $resource, array $resourceData, string $sectionType): void
    {
        $this->clearIrrelevantMedia($resource, $sectionType);

        if ($sectionType === ResourceTypeEnum::AUDIO_VIDEO->value) {
            $this->syncAudioMedia($resource, $resourceData);
        }

        if ($sectionType === ResourceTypeEnum::PDF->value) {
            $this->syncPdfMedia($resource, $resourceData);
        }

        if ($sectionType === ResourceTypeEnum::WORKSHOP->value && ! empty($resourceData['workshop_id'])) {
            $this->syncWorkshopMedia($resource, (int) $resourceData['workshop_id']);
        }
    }

    /**
     * @param Resource $resource
     * @param string $sectionType
     * @return void
     */
    private function clearIrrelevantMedia(Resource $resource, string $sectionType): void
    {
        if ($sectionType !== ResourceTypeEnum::AUDIO_VIDEO->value) {
            $resource->media()->where('media_type', 'AUDIO')->delete();
        }

        if ($sectionType !== ResourceTypeEnum::PDF->value) {
            $resource->media()->where('media_type', 'PDF')->delete();
        }

        if ($sectionType !== ResourceTypeEnum::WORKSHOP->value) {
            $resource->media()->where('media_type', 'VIDEO')->whereNull('duration_minutes')->delete();
        }
    }

    /**
     * @param Resource $resource
     * @param array<string, mixed> $resourceData
     * @return void
     */
    private function syncAudioMedia(Resource $resource, array $resourceData): void
    {
        $this->resourceMediaUpsertService->upsertFromUpload(
            $resource,
            $resourceData['audio_2_min'] ?? null,
            'AUDIO',
            2,
            ResourceUploadPathConstants::AUDIO
        );
        $this->resourceMediaUpsertService->upsertFromUpload(
            $resource,
            $resourceData['audio_5_min'] ?? null,
            'AUDIO',
            5,
            ResourceUploadPathConstants::AUDIO
        );
        $this->resourceMediaUpsertService->upsertFromUpload(
            $resource,
            $resourceData['audio_10_min'] ?? null,
            'AUDIO',
            10,
            ResourceUploadPathConstants::AUDIO
        );

        $this->resourceMediaUpsertService->upsertFromPath(
            $resource,
            $resourceData['audio_2_min_uploaded_path'] ?? null,
            'AUDIO',
            2
        );
        $this->resourceMediaUpsertService->upsertFromPath(
            $resource,
            $resourceData['audio_5_min_uploaded_path'] ?? null,
            'AUDIO',
            5
        );
        $this->resourceMediaUpsertService->upsertFromPath(
            $resource,
            $resourceData['audio_10_min_uploaded_path'] ?? null,
            'AUDIO',
            10
        );
    }

    /**
     * @param Resource $resource
     * @param array<string, mixed> $resourceData
     * @return void
     */
    private function syncPdfMedia(Resource $resource, array $resourceData): void
    {
        $this->resourceMediaUpsertService->upsertFromUpload(
            $resource,
            $resourceData['pdf_file'] ?? null,
            'PDF',
            null,
            ResourceUploadPathConstants::PDF
        );
        $this->resourceMediaUpsertService->upsertFromPath(
            $resource,
            $resourceData['pdf_file_uploaded_path'] ?? null,
            'PDF',
            null
        );
    }

    /**
     * @param Resource $resource
     * @param int $workshopId
     * @return void
     */
    private function syncWorkshopMedia(Resource $resource, int $workshopId): void
    {
        $workshop = $this->resourceRepository->getPastWorkshopById($workshopId);

        if (! $workshop || ! $workshop->pre_recorded_video_path) {
            return;
        }

        $resource->media()
            ->where('media_type', 'VIDEO')
            ->whereNull('duration_minutes')
            ->delete();

        $this->resourceMediaRepository->create([
            'resource_id' => $resource->id,
            'media_type' => 'VIDEO',
            'duration_minutes' => null,
            'file_url' => $workshop->pre_recorded_video_path,
            'file_size' => null,
            'mime_type' => null,
        ]);
    }
}
