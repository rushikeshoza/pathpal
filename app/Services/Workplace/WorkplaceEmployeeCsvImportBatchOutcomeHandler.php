<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceEmployeeCsvImportBatchOutcomeHandler.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceEmployeeCsvImportCompletionNotifier;
use App\DTO\Workplace\WorkplaceEmployeeCsvImportResultDTO;
use App\Exceptions\WorkplaceEmployeeCsvImportException;
use App\Support\Workplace\WorkplaceEmployeeCsvImportConfig;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Throwable;

/** Finalize, fail, or clean up a batched CSV import (cache + disk + notifier). */
final class WorkplaceEmployeeCsvImportBatchOutcomeHandler
{
    /**
     * @param WorkplaceEmployeeCsvImportReportCache $reportCache
     * @param WorkplaceEmployeeCsvImportCompletionNotifier $importCompletionNotifier
     */
    public function __construct(
        private readonly WorkplaceEmployeeCsvImportReportCache $reportCache,
        private readonly WorkplaceEmployeeCsvImportCompletionNotifier $importCompletionNotifier,
    ) {
    }

    /**
     * @param string $reportUuid
     * @param int    $adminUserId
     * @param int    $workplaceId
     * @param string $workplaceName
     * @param string $sessionRelativeDir
     * @return void
     */
    public function finalizeBatchedCsvImport(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        string $sessionRelativeDir,
    ): void {
        $lock = Cache::lock(WorkplaceEmployeeCsvImportConfig::mergeLockKey($reportUuid), 120);
        $lock->block(180, function () use ($reportUuid, $adminUserId, $workplaceId, $workplaceName): void {
            $this->reportCache->promoteProcessingToCompleted(
                $reportUuid,
                $adminUserId,
                $workplaceId,
                $workplaceName,
            );
        });

        $completed = $this->reportCache->getReport($reportUuid);
        if ($completed !== null) {
            $this->importCompletionNotifier->notifyImportCompleted($completed);
        }

        Storage::disk('local')->deleteDirectory($sessionRelativeDir);

        app('logging')->logInfo(
            msg: 'Workplace employee CSV batched import finalized',
            data: ['report_uuid' => $reportUuid, 'workplace_id' => $workplaceId],
        );
    }

    /**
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
    ): void {
        Storage::disk('local')->deleteDirectory($sessionRelativeDir);

        $lock = Cache::lock(WorkplaceEmployeeCsvImportConfig::mergeLockKey($reportUuid), 60);
        $lock->block(120, function () use ($reportUuid, $adminUserId, $workplaceId, $workplaceName, $e): void {
            $this->reportCache->markFailedPreservingProgress(
                $reportUuid,
                $adminUserId,
                $workplaceId,
                $workplaceName,
                $e,
            );
        });

        app('logging')->logErr($e);
    }

    /**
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
    ): void {
        app('logging')->logErr($throwable);
        app('logging')->logInfo(
            msg: 'Workplace employee CSV import job permanently failed',
            data: [
                'report_uuid' => $reportUuid,
                'workplace_id' => $workplaceId,
                'exception_class' => $throwable::class,
                'exception_message' => $throwable->getMessage(),
            ],
        );
        $this->reportCache->writeFailedReport(
            $reportUuid,
            $adminUserId,
            $workplaceId,
            $workplaceName,
            $throwable,
        );
    }

    /**
     * @param Filesystem $disk
     * @param string     $sourceRelativePath
     * @param string     $sessionRel
     * @param string     $reportUuid
     * @param int        $adminUserId
     * @param int        $workplaceId
     * @param string     $workplaceName
     * @return void
     */
    public function abortPrepareAfterSplitFailure(
        Filesystem $disk,
        string $sourceRelativePath,
        string $sessionRel,
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
    ): void {
        $disk->deleteDirectory($sessionRel);
        $disk->delete($sourceRelativePath);
        $this->reportCache->writeFailedReport(
            $reportUuid,
            $adminUserId,
            $workplaceId,
            $workplaceName,
            new WorkplaceEmployeeCsvImportException(trans('workplace.csv_import.messages.split_failed')),
        );
    }

    /**
     * @param Filesystem $disk
     * @param string     $sessionRel
     * @param string     $reportUuid
     * @param int        $adminUserId
     * @param int        $workplaceId
     * @param string     $workplaceName
     * @param int        $sourceDataRowCount
     * @return void
     */
    public function completeEmptyDataImport(
        Filesystem $disk,
        string $sessionRel,
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        int $sourceDataRowCount = 0,
    ): void {
        $emptyResult = new WorkplaceEmployeeCsvImportResultDTO(
            'completed',
            $adminUserId,
            $workplaceId,
            $workplaceName,
            0,
            [],
            [],
            null,
            0,
            0,
            $sourceDataRowCount,
        );
        $this->reportCache->writeCompletedReport($reportUuid, $emptyResult);
        $disk->deleteDirectory($sessionRel);
        $this->importCompletionNotifier->notifyImportCompleted($emptyResult);
    }
}
