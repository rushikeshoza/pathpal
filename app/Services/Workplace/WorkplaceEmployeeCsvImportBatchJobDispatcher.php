<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceEmployeeCsvImportBatchJobDispatcher.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceEmployeeCsvImportService as WorkplaceEmployeeCsvImportServiceContract;
use App\Exceptions\WorkplaceEmployeeCsvImportException;
use App\Jobs\ProcessWorkplaceEmployeeCsvImportChunkJob;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Throwable;

/**
 * Builds and dispatches the Laravel job batch for CSV chunk workers.
 */
final class WorkplaceEmployeeCsvImportBatchJobDispatcher
{
    /**
     * @param list<string> $chunkRels
     * @param string       $reportUuid
     * @param int          $workplaceId
     * @param int          $adminUserId
     * @param string       $workplaceName
     * @param string       $sessionRel
     * @return void
     */
    public function dispatchChunkJobBatch(
        array $chunkRels,
        string $reportUuid,
        int $workplaceId,
        int $adminUserId,
        string $workplaceName,
        string $sessionRel,
    ): void {
        $jobs = [];
        foreach ($chunkRels as $rel) {
            $jobs[] = new ProcessWorkplaceEmployeeCsvImportChunkJob(
                $reportUuid,
                $rel,
                $workplaceId,
                $adminUserId,
                $workplaceName,
            );
        }

        Bus::batch($jobs)
            ->name('workplace_employee_csv_import:' . $reportUuid)
            ->then(function () use (
                $reportUuid,
                $adminUserId,
                $workplaceId,
                $workplaceName,
                $sessionRel,
            ): void {
                app(WorkplaceEmployeeCsvImportServiceContract::class)->finalizeBatchedCsvImport(
                    $reportUuid,
                    $adminUserId,
                    $workplaceId,
                    $workplaceName,
                    $sessionRel,
                );
            })
            ->catch(function (mixed $batch, ?Throwable $failure = null) use (
                $reportUuid,
                $adminUserId,
                $workplaceId,
                $workplaceName,
                $sessionRel,
            ): void {
                if (! $batch instanceof Batch) {
                    return;
                }

                $e = $failure instanceof Throwable
                    ? $failure
                    : new WorkplaceEmployeeCsvImportException('Batch failure without exception instance.');

                app(WorkplaceEmployeeCsvImportServiceContract::class)->failBatchedCsvImport(
                    $reportUuid,
                    $adminUserId,
                    $workplaceId,
                    $workplaceName,
                    $e,
                    $sessionRel,
                );
            })
            ->dispatch();
    }
}
