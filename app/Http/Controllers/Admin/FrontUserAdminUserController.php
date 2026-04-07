<?php declare(strict_types=1);

// app/Http/Controllers/Admin/FrontUserAdminUserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\AdminUser\AdminUserChangePasswordRequest;
use App\Services\AdminUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\View\View;
use Throwable;

/**
 * Password and delete actions for routes registered under the front-users prefix.
 */
class FrontUserAdminUserController extends AdminBaseController
{
    /**
     * @param AdminUserService $adminUserService
     */
    public function __construct(protected AdminUserService $adminUserService)
    {
        $this->moduleName = trans('admin-user.module_name');
    }

    /**
     * @return JsonResponse|null
     */
    public function delete(Request $request, string $adminUserUuid): ?JsonResponse
    {
        FacadesDB::beginTransaction();
        $response = null;
        if ($request->ajax()) {
            try {
                $this->adminUserService->deleteAdminUser($adminUserUuid);
                FacadesDB::commit();
                $msg = trans('common.delete_successfully', ['module' => $this->moduleName]);
                app('logging')->logInfo(msg: $msg, uuid: $adminUserUuid);
                $response = FacadesResponse::json($msg, Response::HTTP_NO_CONTENT);
            } catch (Throwable $th) {
                FacadesDB::rollBack();
                app('logging')->logErr($th);
                $response = FacadesResponse::json(
                    trans('common.something_wrong'),
                    Response::HTTP_INTERNAL_SERVER_ERROR,
                );
            }
        }

        return $response;
    }

    /**
     * @return View|RedirectResponse
     */
    public function showChangePassword(string $adminUserUuid): mixed
    {
        try {
            return view($this->adminViewPrefix . 'admin-user.change-password', compact('adminUserUuid'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'admin-users.index');
        }
    }

    /**
     * @return RedirectResponse
     */
    public function changePassword(string $adminUserUuid, AdminUserChangePasswordRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data['password'] = $request->new_password;
            $this->adminUserService->updateAdminUser($adminUserUuid, $data);
            FacadesDB::commit();
            $msg = trans('common.update_successfully', ['module' => $this->moduleName]);
            app('logging')->logInfo(msg: $msg, uuid: $adminUserUuid);

            return Redirect::route($this->adminRoutePrefix . 'admin-users.index')->with('success', $msg);
        } catch (Throwable $th) {
            FacadesDB::rollBack();

            return $this->handleControllerError($th, $this->adminRoutePrefix . 'admin-users.index');
        }
    }
}
