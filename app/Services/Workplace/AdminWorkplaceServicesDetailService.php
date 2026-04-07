<?php declare(strict_types=1);

// app/Services/Workplace/AdminWorkplaceServicesDetailService.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceServicesRepositoryInterface;
use App\Enums\WorkplaceServiceTypeEnum;
use App\Repositories\WorkplaceRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Edit context, CSV download, and soft-delete for workplace services.
 */
class AdminWorkplaceServicesDetailService
{
    private const S3_DISK = 's3';

    /**
     * @param WorkplaceRepository $workplaceRepository
     * @param WorkplaceServicesRepositoryInterface $workplaceServicesRepository
     * @param WorkplaceServicesCsvLinkSupport $workplaceServicesCsvLinkSupport
     * @param AdminWorkplaceServicesCsvSupport $csvSupport
     * @param WorkplaceServicesCacheInvalidator $cacheInvalidator
     */
    public function __construct(
        private readonly WorkplaceRepository $workplaceRepository,
        private readonly WorkplaceServicesRepositoryInterface $workplaceServicesRepository,
        private readonly WorkplaceServicesCsvLinkSupport $workplaceServicesCsvLinkSupport,
        private readonly AdminWorkplaceServicesCsvSupport $csvSupport,
        private readonly WorkplaceServicesCacheInvalidator $cacheInvalidator,
    ) {
    }

    /**
     * @return array{
     *   status:string,
     *   workplace:array{id:int,name:string,uuid:string}|null,
     *   service:array<string,mixed>|null
     * }
     */
    public function getAdminEditContext(string $workplaceUuid, string $serviceUuid): array
    {
        $workplace = $this->getActiveWorkplaceMetaByUuid($workplaceUuid);
        if ($workplace === null) {
            return ['status' => 'not_found', 'workplace' => null, 'service' => null];
        }

        $service = $this->workplaceServicesRepository
            ->findActiveByUuidForWorkplace((int) $workplace['id'], $serviceUuid);
        if ($service === null) {
            return ['status' => 'service_not_found', 'workplace' => $workplace, 'service' => null];
        }

        $serviceArray = $service->toArray();
        $type = isset($serviceArray['service_type']) ? (string) $serviceArray['service_type'] : '';
        $path = isset($serviceArray['csv_path']) ? (string) $serviceArray['csv_path'] : '';

        if ($type === WorkplaceServiceTypeEnum::CSV->value && trim($path) !== '') {
            $serviceArray['csv_file_name'] = basename($path);
            $downloadName = $this->csvSupport->safeCsvDownloadName((string) ($serviceArray['title'] ?? 'services'));
            $serviceArray['csv_signed_url'] = $this->workplaceServicesCsvLinkSupport->buildPresignedUrl(
                $path,
                $downloadName
            );
        }

        return ['status' => 'active', 'workplace' => $workplace, 'service' => $serviceArray];
    }

    /**
     * @return StreamedResponse|null
     */
    public function downloadCsv(string $workplaceUuid, string $serviceUuid): ?StreamedResponse
    {
        $workplace = $this->getActiveWorkplaceMetaByUuid($workplaceUuid);
        if ($workplace === null) {
            return null;
        }

        $service = $this->workplaceServicesRepository
            ->findActiveByUuidForWorkplace((int) $workplace['id'], $serviceUuid);
        $response = null;

        $isCsv = $service !== null && (string) $service->service_type === WorkplaceServiceTypeEnum::CSV->value;
        $path = $isCsv && $service?->csv_path ? (string) $service->csv_path : '';

        if ($isCsv && trim($path) !== '' && Storage::disk(self::S3_DISK)->exists($path)) {
            $safeName = $this->csvSupport->safeCsvDownloadName((string) $service->title);
            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk(self::S3_DISK);
            $response = $disk->response($path, $safeName);
        }

        return $response;
    }

    /**
     * @return array{status:string}
     */
    public function deleteService(string $workplaceUuid, string $serviceUuid, int $adminId): array
    {
        $workplace = $this->getActiveWorkplaceMetaByUuid($workplaceUuid);
        if ($workplace === null) {
            return ['status' => 'not_found'];
        }

        $service = $this->workplaceServicesRepository
            ->findActiveByUuidForWorkplace((int) $workplace['id'], $serviceUuid);
        if ($service === null) {
            return ['status' => 'service_not_found'];
        }

        $csvPath = $service->csv_path ? (string) $service->csv_path : null;

        DB::transaction(function () use ($service, $adminId): void {
            $this->workplaceServicesRepository->softDelete($service, $adminId);
        });

        if ($csvPath !== null) {
            $this->csvSupport->deleteCsvQuietly($csvPath);
        }

        $this->cacheInvalidator->forget((int) $workplace['id']);

        return ['status' => 'deleted'];
    }

    /**
     * @param string $workplaceUuid
     * @return array{id:int,name:string,uuid:string}|null
     */
    private function getActiveWorkplaceMetaByUuid(string $workplaceUuid): ?array
    {
        $workplace = $this->workplaceRepository->getActiveWorkplaceMetaByUuid($workplaceUuid);

        return $workplace ?: null;
    }
}
