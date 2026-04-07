<?php declare(strict_types=1);

// app/Repositories/UserReportRepository.php

namespace App\Repositories;

use App\DTO\Community\ReportUserDTO;
use App\Models\UserReport;
use Illuminate\Support\Str;

/**
 * Handles all database operations for the user_reports table.
 */
class UserReportRepository
{
    /**
     * Persist a new user report.
     *
     * @param  ReportUserDTO  $dto
     * @return void
     */
    public function create(ReportUserDTO $dto): void
    {
        UserReport::create([
            'uuid'             => (string) Str::uuid(),
            'reporter_user_id' => $dto->reporterUserId,
            'reported_user_id' => $dto->reportedUserId,
            'comments'         => $dto->message,
            'status'           => '0',
        ]);
    }
}
