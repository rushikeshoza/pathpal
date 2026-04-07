<?php declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;

interface WorkplaceServicesServiceInterface
{
    /**
     * @param string $workplaceUuid
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function getWorkplaceServicesListingQuery(string $workplaceUuid): \Illuminate\Database\Eloquent\Builder;

    /**
     * @param string $workplaceUuid
     * @param int $perPage
     * @return array{
     *   status:string,
     *   workplace:array{id:int,name:string,uuid:string}|null,
     *   services:LengthAwarePaginator|null
     * }
     */
    public function getAdminListing(string $workplaceUuid, int $perPage = 10): array;

    /**
     * @param string $workplaceUuid
     * @return array{status:string,workplace:array{id:int,name:string,uuid:string}|null}
     */
    public function getAdminCreateContext(string $workplaceUuid): array;

    /**
     * @param string $workplaceUuid
     * @param array<string, mixed> $data
     * @param UploadedFile|null $csvFile
     * @param int $adminId
     * @return array{status:string,serviceId:int|null}
     */
    public function createService(string $workplaceUuid, array $data, ?UploadedFile $csvFile, int $adminId): array;

    /**
     * @param string $workplaceUuid
     * @param string $serviceUuid
     * @return array{
     *   status:string,
     *   workplace:array{id:int,name:string,uuid:string}|null,
     *   service:array<string,mixed>|null
     * }
     */
    public function getAdminEditContext(string $workplaceUuid, string $serviceUuid): array;

    /**
     * @param string $workplaceUuid
     * @param string $serviceUuid
     * @param array<string, mixed> $data
     * @param UploadedFile|null $csvFile
     * @param int $adminId
     * @return array{status:string}
     */
    public function updateService(
        string $workplaceUuid,
        string $serviceUuid,
        array $data,
        ?UploadedFile $csvFile,
        int $adminId
    ): array;

    /**
     * @param string $workplaceUuid
     * @param string $serviceUuid
     * @param int $adminId
     * @return array{status:string}
     */
    public function deleteService(string $workplaceUuid, string $serviceUuid, int $adminId): array;

    /**
     * @param string $workplaceUuid
     * @param string $serviceUuid
     * @return StreamedResponse|null
     */
    public function downloadCsv(string $workplaceUuid, string $serviceUuid): ?StreamedResponse;
}

