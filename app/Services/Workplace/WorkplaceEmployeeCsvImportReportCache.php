<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceEmployeeCsvImportReportCache.php

namespace App\Services\Workplace;

use App\DTO\Workplace\WorkplaceEmployeeCsvImportResultDTO;
use App\Support\Workplace\WorkplaceEmployeeCsvImportConfig;
use Illuminate\Support\Facades\Cache;

/**
 * Cache read/write for CSV import progress and final reports.
 */
final class WorkplaceEmployeeCsvImportReportCache
{
    /**
     * @param string $reportUuid
     * @return WorkplaceEmployeeCsvImportResultDTO|null
     */
    public function getReport(string $reportUuid): ?WorkplaceEmployeeCsvImportResultDTO
    {
        $raw = Cache::get($this->cacheKey($reportUuid));

        return is_array($raw) ? WorkplaceEmployeeCsvImportResultDTO::fromCacheArray($raw) : null;
    }

    /**
     * @param string               $reportUuid
     * @param int                  $adminUserId
     * @param array<string, mixed> $meta
     * @return void
     */
    public function putPendingReport(string $reportUuid, int $adminUserId, array $meta): void
    {
        $pending = new WorkplaceEmployeeCsvImportResultDTO(
            'pending',
            $adminUserId,
            (int) $meta['id'],
            (string) $meta['name'],
            0,
            [],
            [],
            null,
        );

        $this->putArray($reportUuid, $pending->toCacheArray());
    }

    /**
     * @param string $reportUuid
     * @param int    $adminUserId
     * @param int    $workplaceId
     * @param string $workplaceName
     * @param int    $chunksTotal
     * @param int    $sourceDataRowCount
     * @return void
     */
    public function putProcessingReport(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        int $chunksTotal,
        int $sourceDataRowCount,
    ): void {
        $dto = new WorkplaceEmployeeCsvImportResultDTO(
            'processing',
            $adminUserId,
            $workplaceId,
            $workplaceName,
            0,
            [],
            [],
            null,
            $chunksTotal,
            0,
            $sourceDataRowCount,
        );

        $this->putArray($reportUuid, $dto->toCacheArray());
    }

    /**
     * @param string                              $reportUuid
     * @param WorkplaceEmployeeCsvImportResultDTO $result
     * @return void
     */
    public function writeCompletedReport(string $reportUuid, WorkplaceEmployeeCsvImportResultDTO $result): void
    {
        $this->putArray($reportUuid, $result->toCacheArray());
    }

    /**
     * @param string    $reportUuid
     * @param int       $adminUserId
     * @param int       $workplaceId
     * @param string    $workplaceName
     * @param \Throwable $th
     * @return void
     */
    public function writeFailedReport(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        \Throwable $th,
    ): void {
        $failed = new WorkplaceEmployeeCsvImportResultDTO(
            'failed',
            $adminUserId,
            $workplaceId,
            $workplaceName,
            0,
            [],
            [],
            $th->getMessage(),
        );

        $this->putArray($reportUuid, $failed->toCacheArray());
    }

    /**
     * @param string    $reportUuid
     * @param int       $adminUserId
     * @param int       $workplaceId
     * @param string    $workplaceName
     * @param \Throwable $e
     * @return void
     */
    public function markFailedPreservingProgress(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        \Throwable $e,
    ): void {
        $raw = Cache::get($this->cacheKey($reportUuid));
        if (is_array($raw) && ($raw['status'] ?? '') === 'failed') {
            return;
        }

        if (! is_array($raw)) {
            $this->writeFailedReport($reportUuid, $adminUserId, $workplaceId, $workplaceName, $e);

            return;
        }

        $raw['status'] = 'failed';
        $raw['failure_message'] = $e->getMessage();
        $raw['admin_user_id'] = $adminUserId;
        $raw['workplace_id'] = $workplaceId;
        $raw['workplace_name'] = $workplaceName;

        $this->putArray($reportUuid, $raw);
    }

    /**
     * @param string $reportUuid
     * @param int    $adminUserId
     * @param int    $workplaceId
     * @param string $workplaceName
     * @return void
     */
    public function promoteProcessingToCompleted(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
    ): void {
        $dto = $this->getReport($reportUuid);
        if ($dto === null || $dto->status === 'failed' || $dto->status === 'completed') {
            return;
        }

        $final = new WorkplaceEmployeeCsvImportResultDTO(
            'completed',
            $adminUserId,
            $workplaceId,
            $workplaceName,
            $dto->importedCount,
            $dto->skippedDuplicateEmails,
            $dto->invalidRows,
            null,
            $dto->chunksTotal,
            $dto->chunksTotal,
            $dto->sourceDataRowCount,
        );
        $this->writeCompletedReport($reportUuid, $final);
    }

    /**
     * @param string $reportUuid
     * @param array{imported:int, skipped:list<string>, invalid:list<array<string, mixed>>} $partial
     * @return void
     */
    public function mergeChunkOutcomeUnderLock(string $reportUuid, array $partial): void
    {
        $lock = Cache::lock(WorkplaceEmployeeCsvImportConfig::mergeLockKey($reportUuid), 120);
        $lock->block(180, function () use ($reportUuid, $partial): void {
            $raw = Cache::get($this->cacheKey($reportUuid));
            if (! is_array($raw)) {
                return;
            }

            $status = (string) ($raw['status'] ?? '');
            if (in_array($status, ['failed', 'completed'], true)) {
                return;
            }

            $raw['imported_count'] = (int) ($raw['imported_count'] ?? 0) + $partial['imported'];
            $mergedSkipped = array_merge($raw['skipped_duplicate_emails'] ?? [], $partial['skipped']);
            $raw['skipped_duplicate_emails'] = array_values(array_unique(array_map('strval', $mergedSkipped)));
            $raw['invalid_rows'] = array_merge($raw['invalid_rows'] ?? [], $partial['invalid']);
            $raw['chunks_done'] = (int) ($raw['chunks_done'] ?? 0) + 1;

            $this->putArray($reportUuid, $raw);
        });
    }

    /**
     * @param int    $adminUserId
     * @param int    $workplaceId
     * @param string $workplaceName
     * @return WorkplaceEmployeeCsvImportResultDTO
     */
    public function buildInvalidStructureResult(
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
    ): WorkplaceEmployeeCsvImportResultDTO {
        return new WorkplaceEmployeeCsvImportResultDTO(
            'failed',
            $adminUserId,
            $workplaceId,
            $workplaceName,
            0,
            [],
            [],
            trans('workplace.csv_import.messages.invalid_structure'),
        );
    }

    /**
     * @param string               $reportUuid
     * @param array<string, mixed> $payload
     * @return void
     */
    private function putArray(string $reportUuid, array $payload): void
    {
        Cache::put(
            $this->cacheKey($reportUuid),
            $payload,
            WorkplaceEmployeeCsvImportConfig::CACHE_TTL_SECONDS,
        );
    }

    /**
     * @param string $reportUuid
     * @return string
     */
    private function cacheKey(string $reportUuid): string
    {
        return WorkplaceEmployeeCsvImportConfig::CACHE_KEY_PREFIX . $reportUuid;
    }
}
