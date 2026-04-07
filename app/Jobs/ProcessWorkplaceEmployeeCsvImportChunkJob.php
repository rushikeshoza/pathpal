<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Contracts\WorkplaceEmployeeCsvImportService;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Imports one prepared CSV chunk for a workplace employee bulk upload (batched workers).
 */
class ProcessWorkplaceEmployeeCsvImportChunkJob implements ShouldQueue
{
    use Batchable;
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [30, 120, 300];

    public int $timeout = 240;

    /**
     * @param string $reportUuid
     * @param string $chunkRelativePath Path relative to the local disk (prepared chunk under sessions/{reportUuid}/).
     * @param int    $workplaceId
     * @param int    $adminUserId
     * @param string $workplaceName
     */
    public function __construct(
        public readonly string $reportUuid,
        public readonly string $chunkRelativePath,
        public readonly int $workplaceId,
        public readonly int $adminUserId,
        public readonly string $workplaceName,
    ) {
    }

    /**
     * @param WorkplaceEmployeeCsvImportService $importService
     * @return void
     */
    public function handle(WorkplaceEmployeeCsvImportService $importService): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $importService->applyImportChunkFile(
            $this->chunkRelativePath,
            $this->workplaceId,
            $this->adminUserId,
            $this->workplaceName,
            $this->reportUuid,
        );
    }
}
