<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceEmployeeCsvImportBatchOrchestrator.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceEmployeeCsvImportParser;
use App\Exceptions\WorkplaceEmployeeCsvImportException;
use App\Support\Workplace\WorkplaceEmployeeCsvImportConfig;
use Illuminate\Support\Facades\Storage;

/**
 * Splits stored CSV into chunks and dispatches the Laravel batch; delegates outcomes elsewhere.
 */
final class WorkplaceEmployeeCsvImportBatchOrchestrator
{
    /**
     * @param WorkplaceEmployeeCsvImportParser            $csvParser
     * @param WorkplaceEmployeeCsvImportReportCache       $reportCache
     * @param WorkplaceEmployeeCsvImportBatchJobDispatcher $jobDispatcher
     * @param WorkplaceEmployeeCsvImportBatchOutcomeHandler $outcomeHandler
     */
    public function __construct(
        private readonly WorkplaceEmployeeCsvImportParser $csvParser,
        private readonly WorkplaceEmployeeCsvImportReportCache $reportCache,
        private readonly WorkplaceEmployeeCsvImportBatchJobDispatcher $jobDispatcher,
        private readonly WorkplaceEmployeeCsvImportBatchOutcomeHandler $outcomeHandler,
    ) {
    }

    /**
     * @param string $sourceRelativePath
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
    ): void {
        $disk = Storage::disk('local');
        $this->logPrepareStarted($sourceRelativePath, $workplaceId, $reportUuid);

        if (! $disk->exists($sourceRelativePath)) {
            throw new WorkplaceEmployeeCsvImportException('CSV source missing for chunk preparation.');
        }

        $absoluteSource = $disk->path($sourceRelativePath);
        $storageRoot = $disk->path('');

        if (! $this->csvParser->hasRequiredColumnHeaders($absoluteSource)) {
            $this->reportCache->writeCompletedReport(
                $reportUuid,
                $this->reportCache->buildInvalidStructureResult($adminUserId, $workplaceId, $workplaceName),
            );
            $disk->delete($sourceRelativePath);

            return;
        }

        $sessionRel = WorkplaceEmployeeCsvImportConfig::importSessionRelativePath($reportUuid);
        $disk->deleteDirectory($sessionRel);
        $disk->makeDirectory($sessionRel);
        $sessionAbs = $disk->path($sessionRel);

        $split = $this->csvParser->splitSourceIntoChunkRelativePaths(
            $absoluteSource,
            $sessionAbs,
            $storageRoot,
            WorkplaceEmployeeCsvImportConfig::CHUNK_DATA_ROWS,
        );

        if ($split === false) {
            $this->outcomeHandler->abortPrepareAfterSplitFailure(
                $disk,
                $sourceRelativePath,
                $sessionRel,
                $reportUuid,
                $adminUserId,
                $workplaceId,
                $workplaceName,
            );

            return;
        }

        $chunkPaths = $split['paths'];
        $sourceDataRowCount = $split['data_row_count'];

        if ($chunkPaths === []) {
            $disk->delete($sourceRelativePath);
            $this->outcomeHandler->completeEmptyDataImport(
                $disk,
                $sessionRel,
                $reportUuid,
                $adminUserId,
                $workplaceId,
                $workplaceName,
                $sourceDataRowCount,
            );

            return;
        }

        $this->reportCache->putProcessingReport(
            $reportUuid,
            $adminUserId,
            $workplaceId,
            $workplaceName,
            count($chunkPaths),
            $sourceDataRowCount,
        );
        $this->jobDispatcher->dispatchChunkJobBatch(
            $chunkPaths,
            $reportUuid,
            $workplaceId,
            $adminUserId,
            $workplaceName,
            $sessionRel,
        );
        $disk->delete($sourceRelativePath);
    }

    /**
     * @param string $sourceRelativePath
     * @param int    $workplaceId
     * @param string $reportUuid
     * @return void
     */
    private function logPrepareStarted(string $sourceRelativePath, int $workplaceId, string $reportUuid): void
    {
        $fullPath = Storage::disk('local')->path($sourceRelativePath);
        $rawSize = is_file($fullPath) ? filesize($fullPath) : false;
        app('logging')->logInfo(
            msg: 'Workplace employee CSV chunk import prepare started',
            data: [
                'report_uuid' => $reportUuid,
                'workplace_id' => $workplaceId,
                'source_relative_path' => $sourceRelativePath,
                'file_bytes' => $rawSize !== false ? $rawSize : null,
            ],
        );
    }
}
