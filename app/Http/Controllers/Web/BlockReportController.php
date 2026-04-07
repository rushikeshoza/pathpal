<?php declare(strict_types=1);

// app/Http/Controllers/Web/BlockReportController.php

namespace App\Http\Controllers\Web;

use App\Contracts\IBlockUserService;
use App\Contracts\IReportUserService;
use App\DTO\Community\ReportUserDTO;
use App\Http\Requests\Community\BlockUserRequest;
use App\Http\Requests\Community\ReportUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

/**
 * Handles block and report actions from the chat detail view.
 */
class BlockReportController extends FrontendBaseController
{
    /**
     * @param  IBlockUserService   $blockUserService
     * @param  IReportUserService  $reportUserService
     */
    public function __construct(
        private readonly IBlockUserService $blockUserService,
        private readonly IReportUserService $reportUserService,
    ) {
    }

    /**
     * Block a user — prevents all further interactions.
     *
     * @param  BlockUserRequest  $request
     * @return JsonResponse
     */
    public function block(BlockUserRequest $request): JsonResponse
    {
        $this->blockUserService->block((int) auth()->id(), (int) $request->validated()['user_id']);

        return $this->sendResponse([
            'success' => true,
            'message' => __('community.user_blocked'),
        ]);

    }

    /**
     * Report a user and simultaneously block them.
     *
     * @param  ReportUserRequest  $request
     * @return JsonResponse
     */
    public function report(ReportUserRequest $request): JsonResponse
    {
        $validated    = $request->validated();
        $blockerId    = (int) auth()->id();
        $reportedId   = (int) $validated['user_id'];

        $this->reportUserService->report(new ReportUserDTO($blockerId, $reportedId, $validated['message']));
        $this->blockUserService->block($blockerId, $reportedId);

        return $this->sendResponse([
            'success' => true,
            'message' => __('community.user_reported'),
        ]);

    }

    /**
     * Remove a block — restores visibility and messaging for both users.
     *
     * @param  User  $user
     * @return JsonResponse
     */
    public function unblock(User $user): JsonResponse
    {
        $this->blockUserService->unblock((int) auth()->id(), $user->id);

        return $this->sendResponse([
            'success' => true,
            'message' => __('community.user_unblocked'),
        ]);

    }
}
