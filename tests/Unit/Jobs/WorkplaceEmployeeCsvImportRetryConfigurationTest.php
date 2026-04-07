<?php

declare(strict_types=1);

namespace Tests\Unit\Jobs;

use App\Jobs\PrepareWorkplaceEmployeeCsvImportJob;
use App\Jobs\ProcessWorkplaceEmployeeCsvImportChunkJob;
use PHPUnit\Framework\TestCase;

/**
 * Ensures CSV import queue jobs declare retry / backoff where required for resilience.
 */
class WorkplaceEmployeeCsvImportRetryConfigurationTest extends TestCase
{
    /**
     * @return void
     */
    public function test_chunk_job_declares_multiple_attempts_and_backoff(): void
    {
        $job = new ProcessWorkplaceEmployeeCsvImportChunkJob(
            'report-uuid',
            'workplace-employee-csv-imports/sessions/report-uuid/part_000.csv',
            1,
            1,
            'Workplace',
        );

        $this->assertGreaterThanOrEqual(2, $job->tries, 'Chunk jobs must retry on transient failures.');
        $this->assertNotSame([], $job->backoff, 'Chunk jobs must define backoff between retries.');
        $this->assertGreaterThan(0, $job->timeout);
    }

    /**
     * @return void
     */
    public function test_prepare_job_is_single_attempt_to_avoid_deleting_chunks_while_batch_workers_run(): void
    {
        $job = new PrepareWorkplaceEmployeeCsvImportJob(
            'workplace-employee-csv-imports/upload.csv',
            1,
            1,
            'Workplace',
            'report-uuid',
        );

        $this->assertSame(1, $job->tries);
        $this->assertGreaterThan(0, $job->timeout);
    }
}
