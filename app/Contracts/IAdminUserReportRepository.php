<?php declare(strict_types=1);

// app/Contracts/IAdminUserReportRepository.php

namespace App\Contracts;

use App\Models\UserReport;
use Illuminate\Database\Eloquent\Builder;

interface IAdminUserReportRepository
{
    /**
     * Base query for admin report listing.
     *
     * @return Builder<UserReport>
     */
    public function getReportsQuery(): Builder;

    /**
     * Find a report by UUID for admin view.
     *
     * @param string $uuid
     * @return UserReport|null
     */
    public function findReportByUuid(string $uuid): ?UserReport;
}

