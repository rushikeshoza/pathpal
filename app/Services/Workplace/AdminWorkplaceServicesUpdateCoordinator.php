<?php declare(strict_types=1);

// app/Services/Workplace/AdminWorkplaceServicesUpdateCoordinator.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceServicesRepositoryInterface;
use App\DTO\Workplace\WorkplaceServicePayloadDTO;
use App\Models\WorkplaceService;
use Illuminate\Http\UploadedFile;

/**
 * Orchestrates CSV resolution and persistence for workplace service updates.
 */
class AdminWorkplaceServicesUpdateCoordinator
{
    /**
     * @param WorkplaceServicesRepositoryInterface $workplaceServicesRepository
     * @param WorkplaceServicesUuidSupport $workplaceServicesUuidSupport
     * @param AdminWorkplaceServicesCsvSupport $csvSupport
     * @param AdminWorkplaceServicesPersistence $updatePersistence
     */
    public function __construct(
        private readonly WorkplaceServicesRepositoryInterface $workplaceServicesRepository,
        private readonly WorkplaceServicesUuidSupport $workplaceServicesUuidSupport,
        private readonly AdminWorkplaceServicesCsvSupport $csvSupport,
        private readonly AdminWorkplaceServicesPersistence $updatePersistence,
    ) {
    }

    /**
     * @param array{id:int,name:string,uuid:string}|null $workplace
     * @param array<string, mixed> $data
     * @return array{status:string}
     */
    public function run(
        ?array $workplace,
        string $serviceUuid,
        array $data,
        ?UploadedFile $csvFile,
        int $adminId
    ): array {
        if ($workplace === null) {
            return ['status' => 'not_found'];
        }

        $service = $this->workplaceServicesRepository->findActiveByUuidForWorkplace(
            (int) $workplace['id'],
            $serviceUuid
        );
        if ($service === null) {
            return ['status' => 'service_not_found'];
        }

        return $this->runUpdateForExistingService($workplace, $service, $data, $csvFile, $adminId);
    }

    /**
     * @param array{id:int,name:string,uuid:string} $workplace
     * @param array<string, mixed> $data
     * @return array{status:string}
     */
    private function runUpdateForExistingService(
        array $workplace,
        WorkplaceService $service,
        array $data,
        ?UploadedFile $csvFile,
        int $adminId
    ): array {
        $payload = WorkplaceServicePayloadDTO::fromArray($data);
        $type = $payload->serviceType;
        $existingCsvPath = $service->csv_path ? (string) $service->csv_path : null;
        $uuidMeta = $this->workplaceServicesUuidSupport->resolve($service);
        $resolvedServiceUuid = (string) $uuidMeta['uuid'];
        $shouldPersistServiceUuid = isset($uuidMeta['shouldPersist'])
            && (bool) $uuidMeta['shouldPersist'];

        $csv = $this->csvSupport->determineCsvPathForUpdate(
            $workplace,
            $resolvedServiceUuid,
            $csvFile,
            $type,
            $existingCsvPath
        );
        $status = $csv['status'] === 'updated' ? 'updated' : $csv['status'];
        $newCsvPath = $csv['path'];

        if ($status !== 'updated') {
            $this->deleteOrphanUpload($newCsvPath, $existingCsvPath);

            return ['status' => $status];
        }

        $status = $this->updatePersistence->persistServiceUpdate(
            (int) $workplace['id'],
            (int) $service->id,
            $payload,
            $newCsvPath,
            $adminId,
            [
                'existingCsvPath' => $existingCsvPath,
                'serviceUuid' => $resolvedServiceUuid,
                'shouldPersistServiceUuid' => $shouldPersistServiceUuid,
                'currentRowUuid' => (string) ($service->uuid ?? ''),
            ]
        );

        $this->deleteReplacedCsvIfNeeded($status, $existingCsvPath, $newCsvPath);

        return ['status' => $status];
    }

    /**
     * @param string|null $newCsvPath
     * @param string|null $existingCsvPath
     * @return void
     */
    private function deleteOrphanUpload(?string $newCsvPath, ?string $existingCsvPath): void
    {
        if ($newCsvPath === null || $newCsvPath === $existingCsvPath) {
            return;
        }

        $this->csvSupport->deleteCsvQuietly($newCsvPath);
    }

    /**
     * @param string|null $existingCsvPath
     * @param string|null $newCsvPath
     * @return void
     */
    private function deleteReplacedCsvIfNeeded(string $status, ?string $existingCsvPath, ?string $newCsvPath): void
    {
        if ($status !== 'updated' || $existingCsvPath === null || $existingCsvPath === $newCsvPath) {
            return;
        }

        $this->csvSupport->deleteCsvQuietly($existingCsvPath);
    }
}
