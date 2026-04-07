<?php declare(strict_types=1);

// app/Services/Workplace/AdminWorkplaceServicesCreateSupport.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceServicesRepositoryInterface;
use App\DTO\Workplace\WorkplaceServicePayloadDTO;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Persists a new workplace service inside a DB transaction.
 */
class AdminWorkplaceServicesCreateSupport
{
    /**
     * @param WorkplaceServicesRepositoryInterface $workplaceServicesRepository
     * @param WorkplaceServicesCacheInvalidator $cacheInvalidator
     */
    public function __construct(
        private readonly WorkplaceServicesRepositoryInterface $workplaceServicesRepository,
        private readonly WorkplaceServicesCacheInvalidator $cacheInvalidator,
    ) {
    }

    /**
     * @param array{id:int,name:string,uuid:string} $workplace
     * @return array{status:string,serviceId:int|null}
     */
    public function persistNewService(
        array $workplace,
        WorkplaceServicePayloadDTO $payload,
        ?string $csvPath,
        int $adminId,
        string $serviceUuid
    ): array {
        try {
            $serviceId = (int) DB::transaction(
                function () use ($workplace, $payload, $csvPath, $adminId, $serviceUuid): int {
                    $service = $this->workplaceServicesRepository->create([
                        'uuid' => (string) $serviceUuid,
                        'workplace_id' => (int) $workplace['id'],
                        'title' => $payload->title,
                        'service_type' => $payload->serviceType,
                        'service_url' => $payload->serviceUrl,
                        'content_body' => $payload->contentBody,
                        'csv_path' => $csvPath,
                        'created_by' => $adminId,
                        'updated_by' => $adminId,
                    ]);

                    return (int) $service->id;
                }
            );
            $this->cacheInvalidator->forget((int) $workplace['id']);

            return ['status' => 'created', 'serviceId' => $serviceId];
        } catch (QueryException $e) {
            return ['status' => 'duplicate_title', 'serviceId' => null];
        }
    }
}
