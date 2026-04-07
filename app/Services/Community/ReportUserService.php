<?php declare(strict_types=1);

// app/Services/Community/ReportUserService.php

namespace App\Services\Community;

use App\Contracts\ICommunityService;
use App\Contracts\IReportUserService;
use App\DTO\Community\ReportUserDTO;
use App\Mail\UserReportMail;
use App\Repositories\UserReportRepository;
use Illuminate\Support\Facades\Mail;

/**
 * Stores a user report and queues a notification email to support.
 */
class ReportUserService implements IReportUserService
{
    /**
     * @param  UserReportRepository  $userReportRepository
     * @param  ICommunityService     $communityService
     */
    public function __construct(
        private readonly UserReportRepository $userReportRepository,
        private readonly ICommunityService $communityService,
    ) {
    }

    /**
     * Persist the report and dispatch the support notification.
     *
     * @param  ReportUserDTO  $dto
     * @return void
     */
    public function report(ReportUserDTO $dto): void
    {
        $this->userReportRepository->create($dto);

        // Remove any existing connections or likes between the reporter and the reported user
        $this->communityService->removeConnectionsAndLikes(
            $dto->reporterUserId,
            $dto->reportedUserId
        );

        Mail::to($this->resolveSupportEmail())->queue(new UserReportMail($dto));
    }

    private function resolveSupportEmail(): string
    {
        return (string) config('mail.support.address', 'support@mypathpal.com');
    }
}
