<?php declare(strict_types=1);

// app/Contracts/IReportUserService.php

namespace App\Contracts;

use App\DTO\Community\ReportUserDTO;

/**
 * Contract for storing a user report and notifying support.
 */
interface IReportUserService
{
    /**
     * Persist the report and queue a support notification email.
     *
     * @param  ReportUserDTO  $dto
     * @return void
     */
    public function report(ReportUserDTO $dto): void;
}
