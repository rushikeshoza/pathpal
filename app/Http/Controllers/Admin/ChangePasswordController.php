<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Services\AdminChangePasswordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB as FacadesDB;
use Throwable;
use Illuminate\View\View;

/**
 * Class ChangePasswordController
 *
 * Controller for managing admin change password functionality.
 */
class ChangePasswordController extends AdminBaseController
{
    /**
     * @var AdminChangePasswordService $adminChangePasswordService
     *                          The service for handling admin change password operations.
     */
    protected $adminChangePasswordService;

    /**
     * ChangePasswordController constructor.
     *
     * @param AdminChangePasswordService $adminChangePasswordService
     *                          The service for handling admin change password operations.
     */
    public function __construct(AdminChangePasswordService $adminChangePasswordService)
    {
        $this->adminChangePasswordService = $adminChangePasswordService;
    }

    /**
     * Display the change password form.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return view($this->adminViewPrefix . 'auth.change-password');
        } catch (Throwable $th) {
            app('logging')->logErr($th);
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Change the admin password.
     *
     * @param ChangePasswordRequest $changePasswordRequest
     *                             The request containing the validated data for changing the password.
     *
     * @return View|RedirectResponse
     */
    public function changePassword(ChangePasswordRequest $changePasswordRequest): View|RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $this->adminChangePasswordService->changePassword($changePasswordRequest);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $changePasswordRequest);

            Session::flash('success', $msg);

            return view($this->adminViewPrefix . 'auth.change-password');
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "admin-users.index");
        }
    }
}
