<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\Workplace\WorkplaceEmployeeCsvImportResultDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Admin bulk import of workplace roster rows from CSV (queued job + reporting).
 */
interface WorkplaceEmployeeCsvImportService
{
    /**
     * @param string $workplaceUuid Active workplace UUID from route.
     * @return array{workplace: array{id:int, uuid:string, name:string}}|null
     */
    public function resolveImportPageContext(string $workplaceUuid): ?array;

    /**
     * Store upload, seed cache report, dispatch queue job.
     *
     * @param UploadedFile $file          Validated CSV upload.
     * @param string       $workplaceUuid Route workplace UUID.
     * @param int          $adminUserId   Authenticated admin id.
     * @return array{
     *     success: true,
     *     report_uuid: string
     * }|array{
     *     success: false,
     *     error: 'workplace_not_found'|'upload_failed'
     * }
     */
    public function startQueuedImportFromUpload(UploadedFile $file, string $workplaceUuid, int $adminUserId): array;

    /**
     * Split the stored upload into chunk files and dispatch a Laravel job batch of chunk workers.
     *
     * @param string $sourceRelativePath Path relative to the local disk (uploaded CSV).
     * @param int    $workplaceId
     * @param int    $adminUserId
     * @param string $workplaceName
     * @param string $reportUuid
     * @return void
     */
    public function prepareStoredCsvAndDispatchChunkBatch(
        string $sourceRelativePath,
        int $workplaceId,
        int $adminUserId,
        string $workplaceName,
        string $reportUuid,
    ): void;

    /**
     * Import rows from one prepared chunk file and merge counters into the shared report (queue worker).
     *
     * @param string $chunkRelativePath
     * @param int    $workplaceId
     * @param int    $adminUserId
     * @param string $workplaceName
     * @param string $reportUuid
     * @return void
     */
    public function applyImportChunkFile(
        string $chunkRelativePath,
        int $workplaceId,
        int $adminUserId,
        string $workplaceName,
        string $reportUuid,
    ): void;

    /**
     * Mark the import completed and remove chunk files (batch `then` callback).
     *
     * @param string $reportUuid
     * @param int    $adminUserId
     * @param int    $workplaceId
     * @param string $workplaceName
     * @param string $sessionRelativeDir Relative path of the session directory on the local disk.
     * @return void
     */
    public function finalizeBatchedCsvImport(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        string $sessionRelativeDir,
    ): void;

    /**
     * Mark the import failed and remove chunk files (batch `catch` callback).
     *
     * @param string    $reportUuid
     * @param int       $adminUserId
     * @param int       $workplaceId
     * @param string    $workplaceName
     * @param Throwable $e
     * @param string    $sessionRelativeDir
     * @return void
     */
    public function failBatchedCsvImport(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        Throwable $e,
        string $sessionRelativeDir,
    ): void;

    /**
     * Persist a failed report after all queue retries are exhausted.
     *
     * @param string    $reportUuid
     * @param int       $adminUserId
     * @param int       $workplaceId
     * @param string    $workplaceName
     * @param Throwable $throwable
     * @return void
     */
    public function recordImportJobPermanentFailure(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        Throwable $throwable,
    ): void;

    /**
     * @param string $reportUuid
     * @return WorkplaceEmployeeCsvImportResultDTO|null
     */
    public function getReport(string $reportUuid): ?WorkplaceEmployeeCsvImportResultDTO;

    /**
     * @param string $workplaceUuid
     * @return StreamedResponse|RedirectResponse
     */
    public function sampleCsvResponse(string $workplaceUuid): StreamedResponse|RedirectResponse;

    /**
     * Whether the CSV header row defines required columns (email).
     *
     * @param string $absolutePath
     * @return bool
     */
    public function csvFileHasValidImportStructure(string $absolutePath): bool;
}
