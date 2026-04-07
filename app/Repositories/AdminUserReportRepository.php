<?php declare(strict_types=1);

// app/Repositories/AdminUserReportRepository.php

namespace App\Repositories;

use App\Contracts\IAdminUserReportRepository;
use App\Models\UserReport;
use Illuminate\Database\Eloquent\Builder;

final class AdminUserReportRepository extends BaseRepository implements IAdminUserReportRepository
{
    public function __construct(UserReport $model)
    {
        parent::__construct($model);
    }

    /**
     * @return Builder<UserReport>
     */
    public function getReportsQuery(): Builder
    {
        /** @var Builder<UserReport> $query */
        return $this->query(['user_reports.*'], ['reporter', 'reportedUser']);
    }

    public function findReportByUuid(string $uuid): ?UserReport
    {
        /** @var UserReport|null $report */
        return $this->query(['user_reports.*'], ['reporter', 'reportedUser'])
            ->where('uuid', $uuid)
            ->first();
    }
}

