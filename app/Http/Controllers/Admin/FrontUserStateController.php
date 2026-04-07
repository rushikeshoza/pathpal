<?php declare(strict_types=1);

// app/Http/Controllers/Admin/FrontUserStateController.php

namespace App\Http\Controllers\Admin;

use App\Enums\UserStatusEnum;
use App\Http\Requests\Common\ChangeStatus;
use App\Services\FrontUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Throwable;

/**
 * AJAX endpoints for front-user suspension and status changes.
 */
class FrontUserStateController extends AdminBaseController
{
    /**
     * @param FrontUserService $frontUserService Front-user domain service (toggle / status).
     */
    public function __construct(
        protected FrontUserService $frontUserService,
    ) {
    }

    /**
     * @return JsonResponse
     */
    public function block(Request $request, string $userUuid): JsonResponse
    {
        try {
            $payload = $this->composeBlockJsonResponse($request, $userUuid);
        } catch (Throwable $th) {
            app('logging')->logErr($th);
            $payload = FacadesResponse::json(trans('common.something_wrong'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return $payload;
    }

    /**
     * @return JsonResponse
     */
    public function changeStatus(ChangeStatus $request, string $userUuid): JsonResponse
    {
        try {
            $payload = $this->composeChangeStatusJson($request, $userUuid);
        } catch (Throwable $th) {
            app('logging')->logErr($th);
            $payload = FacadesResponse::json(trans('common.something_wrong'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return $payload;
    }

    /**
     * @return JsonResponse
     */
    private function composeBlockJsonResponse(Request $request, string $userUuid): JsonResponse
    {
        $payload = null;
        if (! $request->ajax()) {
            $payload = FacadesResponse::json(trans('common.something_wrong'), Response::HTTP_BAD_REQUEST);
        } else {
            $newStatus = $this->frontUserService->toggleUserSuspension($userUuid);
            if ($newStatus === null) {
                $payload = FacadesResponse::json(trans('common.record_not_found'), Response::HTTP_NOT_FOUND);
            } else {
                $msg = trans('common.update_successfully', ['module' => trans('user.module_name')]);
                app('logging')->logInfo(msg: $msg, uuid: $userUuid, data: ['status' => $newStatus->value]);
                $payload = FacadesResponse::json($msg, Response::HTTP_OK);
            }
        }

        return $payload;
    }

    /**
     * @return JsonResponse
     */
    private function composeChangeStatusJson(ChangeStatus $request, string $userUuid): JsonResponse
    {
        $data = $request->validated();
        $status = ($data['status'] === '1') ? UserStatusEnum::ACTIVE : UserStatusEnum::INACTIVE;
        $payload = null;
        if (! $this->frontUserService->updateUserStatus($userUuid, $status)) {
            $payload = FacadesResponse::json(trans('common.record_not_found'), Response::HTTP_NOT_FOUND);
        } else {
            $msg = trans('common.update_successfully', ['module' => trans('user.module_name')]);
            app('logging')->logInfo(msg: $msg, uuid: $userUuid, data: $data);
            $payload = FacadesResponse::json($msg, Response::HTTP_NO_CONTENT);
        }

        return $payload;
    }
}
