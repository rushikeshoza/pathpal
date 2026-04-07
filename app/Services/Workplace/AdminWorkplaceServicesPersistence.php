<?php declare(strict_types=1);

// app/Services/Workplace/AdminWorkplaceServicesPersistence.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceServicesRepositoryInterface;
use App\DTO\Workplace\WorkplaceServicePayloadDTO;
use App\Exceptions\WorkplaceServiceUpdateFailedException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Transactional update persistence for workplace services.
 */
class AdminWorkplaceServicesPersistence
{
    /**
     * @param WorkplaceServicesRepositoryInterface $workplaceServicesRepository
     * @param AdminWorkplaceServicesCsvSupport $csvSupport
     * @param WorkplaceServicesCacheInvalidator $cacheInvalidator
     */
    public function __construct(
        private readonly WorkplaceServicesRepositoryInterface $workplaceServicesRepository,
        private readonly AdminWorkplaceServicesCsvSupport $csvSupport,
        private readonly WorkplaceServicesCacheInvalidator $cacheInvalidator,
    ) {
    }

    /**
     * @param array<string, mixed> $meta
     * @return string
     */
    public function persistServiceUpdate(
        int $workplaceId,
        int $serviceId,
        WorkplaceServicePayloadDTO $payload,
        ?string $csvPath,
        int $adminId,
        array $meta
    ): string {
        $existingCsvPath = isset($meta['existingCsvPath']) ? (string) $meta['existingCsvPath'] : null;
        $resolvedServiceUuid = isset($meta['serviceUuid']) ? (string) $meta['serviceUuid'] : '';
        $currentRowUuid = isset($meta['currentRowUuid']) ? (string) $meta['currentRowUuid'] : '';
        $shouldPersistServiceUuid = isset($meta['shouldPersistServiceUuid'])
            && (bool) $meta['shouldPersistServiceUuid'];

        $uuidContext = [
            'resolvedServiceUuid' => $resolvedServiceUuid,
            'currentRowUuid' => $currentRowUuid,
            'shouldPersistServiceUuid' => $shouldPersistServiceUuid,
        ];

        try {
            DB::transaction(function () use (
                $workplaceId,
                $serviceId,
                $payload,
                $csvPath,
                $adminId,
                $uuidContext,
            ): void {
                $this->applyWorkplaceServiceUpdate(
                    $workplaceId,
                    $serviceId,
                    $payload,
                    $csvPath,
                    $adminId,
                    $uuidContext
                );
            });
            $this->cacheInvalidator->forget($workplaceId);
        } catch (QueryException $e) {
            if ($csvPath !== null && $csvPath !== $existingCsvPath) {
                $this->csvSupport->deleteCsvQuietly($csvPath);
            }

            return 'duplicate_title';
        }

        return 'updated';
    }

    /**
     * @param array{
     *   resolvedServiceUuid:string,
     *   currentRowUuid:string,
     *   shouldPersistServiceUuid:bool
     * } $uuidContext
     * @return void
     */
    private function applyWorkplaceServiceUpdate(
        int $workplaceId,
        int $serviceId,
        WorkplaceServicePayloadDTO $payload,
        ?string $csvPath,
        int $adminId,
        array $uuidContext
    ): void {
        $resolved = (string) ($uuidContext['resolvedServiceUuid'] ?? '');
        $current = (string) ($uuidContext['currentRowUuid'] ?? '');
        $shouldPersist = isset($uuidContext['shouldPersistServiceUuid'])
            && (bool) $uuidContext['shouldPersistServiceUuid'];
        $uuidForRow = $shouldPersist ? $resolved : $current;

        $saved = $this->workplaceServicesRepository->updateByIdForWorkplace($workplaceId, $serviceId, [
            'uuid' => $uuidForRow,
            'title' => $payload->title,
            'service_type' => $payload->serviceType,
            'service_url' => $payload->serviceUrl,
            'content_body' => $payload->contentBody,
            'csv_path' => $csvPath,
            'updated_by' => $adminId,
        ]);

        if (! $saved) {
            throw new WorkplaceServiceUpdateFailedException('Workplace service could not be updated.');
        }
    }
}
