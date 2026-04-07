<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Contracts\WorkplaceEmployeeCsvImportService;
use App\Support\Workplace\WorkplaceEmployeeCsvImportConfig;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\Job as QueueJobContract;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * Splits a stored workplace employee CSV into chunk files and dispatches a batch of import workers.
 */
class PrepareWorkplaceEmployeeCsvImportJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Single attempt: after chunk files exist and a batch is dispatched, a retry could delete chunks while workers run.
     */
    public int $tries = 1;

    public int $timeout = 600;

    /**
     * @param string $storedRelativePath Path relative to the local disk (e.g. workplace-employee-csv-imports/uuid.csv).
     * @param int    $workplaceId
     * @param int    $adminUserId
     * @param string $workplaceName
     * @param string $reportUuid
     */
    public function __construct(
        public readonly string $storedRelativePath,
        public readonly int $workplaceId,
        public readonly int $adminUserId,
        public readonly string $workplaceName,
        public readonly string $reportUuid,
    ) {
    }

    /**
     * @param WorkplaceEmployeeCsvImportService $importService
     * @return void
     */
    public function handle(WorkplaceEmployeeCsvImportService $importService): void
    {
        if (! Storage::disk('local')->exists($this->storedRelativePath)) {
            app('logging')->logInfo(
                msg: 'Workplace employee CSV prepare skipped: stored file missing',
                data: [
                    'report_uuid' => $this->reportUuid,
                    'stored_relative_path' => $this->storedRelativePath,
                    'attempt' => $this->attempts(),
                ],
            );
            $this->fail(new RuntimeException(
                'CSV import file missing (may have been cleaned up); cannot process or retry.',
            ));

            return;
        }

        try {
            app('logging')->logInfo(
                msg: 'Workplace employee CSV prepare job attempt',
                data: [
                    'report_uuid' => $this->reportUuid,
                    'workplace_id' => $this->workplaceId,
                    'attempt' => $this->attempts(),
                ],
            );
            $importService->prepareStoredCsvAndDispatchChunkBatch(
                $this->storedRelativePath,
                $this->workplaceId,
                $this->adminUserId,
                $this->workplaceName,
                $this->reportUuid,
            );
        } catch (Throwable $th) {
            app('logging')->logErr($th);
            throw $th;
        }
    }

    /**
     * @param mixed                 $data
     * @param mixed                 $exception
     * @param string                $uuid
     * @param QueueJobContract|null $job
     * @return void
     */
    public function failed(
        mixed $data = null,
        mixed $exception = null,
        string $uuid = '',
        ?QueueJobContract $job = null,
    ): void {
        $importService = app(WorkplaceEmployeeCsvImportService::class);
        $throwable = $this->resolveFailureThrowable($data, $exception);
        $importService->recordImportJobPermanentFailure(
            $this->reportUuid,
            $this->adminUserId,
            $this->workplaceId,
            $this->workplaceName,
            $throwable,
        );

        $disk = Storage::disk('local');
        $disk->delete($this->storedRelativePath);
        $disk->deleteDirectory(WorkplaceEmployeeCsvImportConfig::importSessionRelativePath($this->reportUuid));
    }

    /**
     * @param mixed $first
     * @param mixed $second
     * @return Throwable
     */
    private function resolveFailureThrowable(mixed $first, mixed $second): Throwable
    {
        if ($second instanceof Throwable) {
            return $second;
        }

        if ($first instanceof Throwable) {
            return $first;
        }

        return new RuntimeException('Workplace employee CSV prepare job failed.');
    }
}
