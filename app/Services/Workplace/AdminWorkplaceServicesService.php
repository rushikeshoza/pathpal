<?php declare(strict_types=1);

// app/Services/Workplace/AdminWorkplaceServicesService.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceServicesRepositoryInterface;
use App\Contracts\WorkplaceServicesServiceInterface;
use App\DTO\Workplace\WorkplaceServicePayloadDTO;
use App\Enums\WorkplaceServiceTypeEnum;
use App\Repositories\WorkplaceRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminWorkplaceServicesService implements WorkplaceServicesServiceInterface
{
    private const PAGINATION_DEFAULT = 10;

    /**
     * @param WorkplaceRepository $workplaceRepository
     * @param WorkplaceServicesRepositoryInterface $workplaceServicesRepository
     */
    public function __construct(
        private readonly WorkplaceRepository $workplaceRepository,
        private readonly WorkplaceServicesRepositoryInterface $workplaceServicesRepository,
        private readonly AdminWorkplaceServicesCsvSupport $csvSupport,
        private readonly AdminWorkplaceServicesCreateSupport $createSupport,
        private readonly AdminWorkplaceServicesUpdateCoordinator $updateCoordinator,
        private readonly AdminWorkplaceServicesDetailService $detailService,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getAdminListing(string $workplaceUuid, int $perPage = self::PAGINATION_DEFAULT): array
    {
        $workplace = $this->getActiveWorkplaceMetaByUuid($workplaceUuid);
        if ($workplace === null) {
            return ['status' => 'not_found', 'workplace' => null, 'services' => null];
        }

        return [
            'status' => 'active',
            'workplace' => $workplace,
            'services' => $this->workplaceServicesRepository
                ->paginateByWorkplaceId((int) $workplace['id'], $perPage),
        ];
    }

    /**
     * @inheritDoc
     */
    public function getWorkplaceServicesListingQuery(string $workplaceUuid): Builder
    {
        $workplace = $this->getActiveWorkplaceMetaByUuid($workplaceUuid);
        if ($workplace === null) {
            return $this->workplaceServicesRepository->getListingQuery(0);
        }

        return $this->workplaceServicesRepository->getListingQuery((int) $workplace['id']);
    }

    /**
     * @inheritDoc
     */
    public function getAdminCreateContext(string $workplaceUuid): array
    {
        $workplace = $this->getActiveWorkplaceMetaByUuid($workplaceUuid);
        if ($workplace === null) {
            return ['status' => 'not_found', 'workplace' => null];
        }

        return ['status' => 'active', 'workplace' => $workplace];
    }

    /**
     * @inheritDoc
     */
    public function createService(string $workplaceUuid, array $data, ?UploadedFile $csvFile, int $adminId): array
    {
        $workplace = $this->getActiveWorkplaceMetaByUuid($workplaceUuid);
        $status = $workplace === null ? 'not_found' : 'created';
        $serviceId = null;
        $newServiceUuid = (string) Str::uuid();

        $payload = WorkplaceServicePayloadDTO::fromArray($data);
        $type = $payload->serviceType;
        $csvPath = null;

        if ($workplace !== null && $type === WorkplaceServiceTypeEnum::CSV->value) {
            $upload = $this->csvSupport->uploadCsvOrFail($workplace, $newServiceUuid, $csvFile);
            $status = $upload['status'] === 'uploaded' ? $status : $upload['status'];
            $csvPath = $upload['path'];
        }

        if ($workplace !== null && $status === 'created') {
            $result = $this->createSupport->persistNewService(
                $workplace,
                $payload,
                $csvPath,
                $adminId,
                $newServiceUuid
            );
            $status = $result['status'];
            $serviceId = $result['serviceId'];
            if ($status === 'duplicate_title' && $csvPath !== null) {
                $this->csvSupport->deleteCsvQuietly($csvPath);
            }
        } else {
            if ($status !== 'created' && $csvPath !== null) {
                $this->csvSupport->deleteCsvQuietly($csvPath);
            }
        }

        return ['status' => $status, 'serviceId' => $serviceId];
    }

    /**
     * @inheritDoc
     */
    public function getAdminEditContext(string $workplaceUuid, string $serviceUuid): array
    {
        return $this->detailService->getAdminEditContext($workplaceUuid, $serviceUuid);
    }

    /**
     * @inheritDoc
     */
    public function updateService(
        string $workplaceUuid,
        string $serviceUuid,
        array $data,
        ?UploadedFile $csvFile,
        int $adminId
    ): array {
        $workplace = $this->getActiveWorkplaceMetaByUuid($workplaceUuid);

        return $this->updateCoordinator->run($workplace, $serviceUuid, $data, $csvFile, $adminId);
    }

    /**
     * @inheritDoc
     */
    public function deleteService(string $workplaceUuid, string $serviceUuid, int $adminId): array
    {
        return $this->detailService->deleteService($workplaceUuid, $serviceUuid, $adminId);
    }

    /**
     * @inheritDoc
     */
    public function downloadCsv(string $workplaceUuid, string $serviceUuid): ?StreamedResponse
    {
        return $this->detailService->downloadCsv($workplaceUuid, $serviceUuid);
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
