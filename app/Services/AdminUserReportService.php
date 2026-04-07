<?php declare(strict_types=1);

// app/Services/AdminUserReportService.php

namespace App\Services;

use App\Contracts\IAdminUserReportRepository;
use App\Contracts\IAdminUserReportService;
use App\Models\UserReport;
use Illuminate\Database\Eloquent\Builder;

final class AdminUserReportService implements IAdminUserReportService
{
    public function __construct(private readonly IAdminUserReportRepository $repository)
    {
    }

    /**
     * @return Builder<UserReport>
     */
    public function getReportsQuery(): Builder
    {
        return $this->repository->getReportsQuery();
    }

    public function findReportByUuid(string $uuid): ?UserReport
    {
        return $this->repository->findReportByUuid($uuid);
    }
}

