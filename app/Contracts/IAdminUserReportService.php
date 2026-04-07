<?php declare(strict_types=1);

// app/Contracts/IAdminUserReportService.php

namespace App\Contracts;

use App\Models\UserReport;
use Illuminate\Database\Eloquent\Builder;

interface IAdminUserReportService
{
    /**
     * Query for report listing (admin).
     *
     * @return Builder<UserReport>
     */
    public function getReportsQuery(): Builder;

    /**
     * Get a single report by UUID (admin).
     *
     * @param string $uuid
     * @return UserReport|null
     */
    public function findReportByUuid(string $uuid): ?UserReport;
}

