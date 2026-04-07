<?php declare(strict_types=1);

// app/Contracts/WorkplaceEmployeeCsvImportCompletionNotifier.php

namespace App\Contracts;

use App\DTO\Workplace\WorkplaceEmployeeCsvImportResultDTO;

/**
 * Queues the admin completion email after a successful workplace employee CSV import batch.
 */
interface WorkplaceEmployeeCsvImportCompletionNotifier
{
    /**
     * @param WorkplaceEmployeeCsvImportResultDTO $report Final completed import report (status completed).
     * @return void
     */
    public function notifyImportCompleted(WorkplaceEmployeeCsvImportResultDTO $report): void;
}
