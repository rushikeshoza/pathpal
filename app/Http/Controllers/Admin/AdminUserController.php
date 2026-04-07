<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\AdminUser\AdminUserCreateRequest;
use App\Http\Requests\AdminUser\AdminUserUpdateRequest;
use App\DataTables\AdminUsersDataTable;
use App\Services\AdminUserService;
use App\Services\RoleService;
use App\Http\Requests\AdminUser\AdminUserChangePasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;
use Throwable;

/**
 * Class AdminUserController
 *
 * Controller for managing admin user functionality.
 */
class AdminUserController extends AdminBaseController
{
    /**
     * @var AdminUserService The service for handling admin user-related operations.
     */
    protected $adminUserService;

    /**
     * @var RoleService The service for handling roles related operations.
     */
    protected $roleService;

    /**
     * @var AdminUsersDataTable The DataTable instance for rendering the admin user table.
     */
    protected $adminUsersDataTable;


    /**
     * AdminUserController constructor.
     *
     * @param AdminUserService    $adminUserService    The service for handling admin user-related operations.
     * @param RoleService         $roleService         The service for handling roles related operations.
     * @param AdminUsersDataTable $adminUsersDataTable The DataTable instance for rendering the admin user table.
     */
    public function __construct(
        AdminUserService $adminUserService,
        RoleService $roleService,
        AdminUsersDataTable $adminUsersDataTable
    ) {
        $this->adminUserService = $adminUserService;
        $this->roleService = $roleService;
        $this->adminUsersDataTable = $adminUsersDataTable;
        $this->moduleName = trans('admin-user.module_name');
    }

    /**
     * Display a listing of admin users.
     *
     * @return View|RedirectResponse
     */
    public function index(): mixed
    {
        try {
            return $this->adminUsersDataTable->render($this->adminViewPrefix . 'admin-user.index');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new admin user.
     *
     * @return View|RedirectResponse
     */
    public function create(): mixed
    {
        try {
            $roles = $this->roleService->getAllRoles();
            return view($this->adminViewPrefix . 'admin-user.create', compact('roles'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "admin-users.index");
        }
    }

    /**
     * Store a newly created admin user in storage.
     *
     * @param AdminUserCreateRequest $request The request containing the validated data for creating a new admin user.
     *
     * @return RedirectResponse
     */
    public function store(AdminUserCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->adminUserService->createAdminUser($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ['module' => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . 'admin-users.index')->with(
                'success',
                $msg
            );
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "admin-users.index");
        }
    }

    /**
     * Show the form for editing the specified admin user.
     *
     * @param string $adminUserUuid The uuid of the admin user to edit.
     *
     * @return View|RedirectResponse
     */
    public function edit(string $adminUserUuid): mixed
    {
        try {
            $adminUser = $this->adminUserService->findByAdminUserUuid($adminUserUuid);
            $roles = $this->roleService->getAllRoles();
            return view($this->adminViewPrefix . 'admin-user.edit', compact('adminUser', 'roles'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "admin-users.index");
        }
    }

    /**
     * Update the specified admin user in storage.
     *
     * @param string                 $adminUserUuid The UUID of the admin user to update.
     * @param AdminUserUpdateRequest $request       The request containing the validated data for
     *                                              updating the admin user.
     *
     * @return RedirectResponse
     */
    public function update(string $adminUserUuid, AdminUserUpdateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->adminUserService->updateAdminUser($adminUserUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ['module' => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $adminUserUuid, data: $data);

            return Redirect::route($this->adminRoutePrefix . 'admin-users.index')->with(
                'success',
                $msg
            );
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "admin-users.index");
        }
    }

    /**
     * Remove the specified admin user from storage.
     *
     * @param Request $request       The request object.
     * @param string  $adminUserUuid The UUID of the admin user to delete.
     *
     * @return JsonResponse
     */
    public function delete(Request $request, string $adminUserUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        $response = null;
        if ($request->ajax()) {
            try {
                $this->adminUserService->deleteAdminUser($adminUserUuid);

                FacadesDB::commit();

                $msg = trans('common.delete_successfully', ['module' => $this->moduleName]);

                app('logging')->logInfo(msg: $msg, uuid: $adminUserUuid);

                $response = FacadesResponse::json(
                    $msg,
                    Response::HTTP_NO_CONTENT
                );
            } catch (Throwable $th) {
                FacadesDB::rollBack();
                app('logging')->logErr($th);
                $response = FacadesResponse::json($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        }
        return $response;
    }

    /**
     * Display the specified admin user.
     *
     * @param string $adminUserUuid The UUID of the admin user to view.
     *
     * @return View|RedirectResponse
     */
    public function view(string $adminUserUuid): mixed
    {
        try {
            $adminUser = $this->adminUserService->findByAdminUserUuid($adminUserUuid);
            return view($this->adminViewPrefix . 'admin-user.view', compact('adminUser'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "admin-users.index");
        }
    }

    /**
     * Display the change password form.
     *
     * @param string $adminUserUuid The UUID of the admin user.
     *
     * @return View|RedirectResponse
     */
    public function showChangePassword(string $adminUserUuid): mixed
    {
        try {
            return view($this->adminViewPrefix . 'admin-user.change-password', compact('adminUserUuid'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "admin-users.index");
        }
    }

    /**
     * Update the admin user password.
     *
     * @param string                         $adminUserUuid The UUID of the admin user.
     * @param AdminUserChangePasswordRequest $request       The request containing the new password.
     *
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

            app('logging')->logInfo(
                msg: $msg,
                uuid: $adminUserUuid
            );

            return Redirect::route($this->adminRoutePrefix . 'admin-users.index')
                ->with('success', $msg);
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "admin-users.index");
        }
    }
}
