<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Role\RoleCreateRequest;
use App\Http\Requests\Role\RoleUpdateRequest;
use App\DataTables\RoleDataTable;
use App\Services\PermissionService;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Throwable;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;

/**
 * Class RoleController
 *
 * Controller for managing admin roles.
 */
class RoleController extends AdminBaseController
{
    /**
     * @var RoleService The service for handling admin role operations.
     */
    protected $roleService;

    /**
     * @var PermissionService The service for handling permission operations.
     */
    protected $permissionService;

    /**
     * @var RoleDataTable The DataTable instance for rendering the role table.
     */
    protected $roleDataTable;

    /**
     * RoleController constructor.
     *
     * @param RoleService       $roleService       The service for handling admin role operations.
     * @param PermissionService $permissionService The service for handling permission operations.
     * @param RoleDataTable     $roleDataTable     The DataTable instance for rendering the role table.
     */
    public function __construct(
        RoleService $roleService,
        PermissionService $permissionService,
        RoleDataTable $roleDataTable
    ) {
        $this->roleService = $roleService;
        $this->permissionService = $permissionService;
        $this->roleDataTable = $roleDataTable;
        $this->moduleName = trans('role.module_name');
    }

    /**
     * Display a listing of admin roles.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return $this->roleDataTable->render($this->adminViewPrefix . 'role.index');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new admin role.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            $allPermissions = $this->permissionService->getAllPermissions()->toArray();
            $collection = collect($allPermissions);
            $permissions = $collection->groupBy('module_name')->all();
            return view($this->adminViewPrefix . 'role.create', compact('permissions'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "roles.index");
        }
    }

    /**
     * Store a newly created admin role in storage.
     *
     * @param RoleCreateRequest $request The request containing the validated data for creating a new admin role.
     *
     * @return RedirectResponse
     */
    public function store(RoleCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $permission = $request->only('permissions');
            $requestData = $request->only('name');
            $this->roleService->createRoleWithPermissions($requestData, $permission['permissions']);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: ['requestData' => $requestData, 'permission' => $permission]);

            return Redirect::route($this->adminViewPrefix . 'roles.index')->with(
                'success',
                $msg
            );
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "roles.index");
        }
    }

    /**
     * Show the form for editing the specified admin role.
     *
     * @param string $roleUuid The UUID of the admin role to edit.
     *
     * @return View|RedirectResponse
     */
    public function edit(string $roleUuid): View|RedirectResponse
    {
        try {
            $role = $this->roleService->findByRoleUuid($roleUuid)->toArray();
            $allPermissions = $this->permissionService->getAllPermissions()->toArray();
            $collection = collect($allPermissions);
            $permissions = $collection->groupBy('module_name')->all();
            return view($this->adminViewPrefix . 'role.edit', compact('role', 'permissions'));
        } catch (Throwable $th) {
            app('logging')->logErr($th);
            return $this->handleControllerError($th, $this->adminRoutePrefix . "roles.index");
        }
    }

    /**
     * Update the specified admin role in storage.
     *
     * @param string            $roleUuid The UUID of the admin role to update.
     * @param RoleUpdateRequest $request  The request containing the validated data for updating the admin role.
     *
     * @return RedirectResponse
     */
    public function update(string $roleUuid, RoleUpdateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $permission = $request->only('permissions');
            $requestData = $request->only('name');
            $this->roleService->updateRoleWithPermissions($roleUuid, $requestData, $permission['permissions']);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $roleUuid, data: [
                'requestData' => $requestData,
                'permission' => $permission
            ]);

            return Redirect::route($this->adminViewPrefix . 'roles.index')->with(
                'success',
                trans(
                    'common.update_successfully',
                    ["module" => $this->moduleName]
                )
            );
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "roles.index");
        }
    }

    /**
     * Remove the specified admin role from storage.
     *
     * @param Request $request
     * @param string  $roleUuid The UUID of the admin role to delete.
     *
     * @return JsonResponse
     */
    public function delete(Request $request, string $roleUuid): JsonResponse
    {
        $response = null;

        if ($request->ajax()) {
            FacadesDB::beginTransaction();
            try {
                $this->roleService->deleteRole($roleUuid);

                FacadesDB::commit();

                $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

                app('logging')->logInfo(msg: $msg, uuid: $roleUuid);

                $response = FacadesResponse::json(
                    $msg,
                    Response::HTTP_NO_CONTENT
                );
            } catch (Throwable $th) {
                FacadesDB::rollBack();
                app('logging')->logErr($th);
                $response =  FacadesResponse::json($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        }
        return $response;
    }

    /**
     * Display the specified admin user.
     *
     * @param string $roleUuid The UUID of the role to view.
     *
     * @return View|RedirectResponse
     */
    public function view(string $roleUuid): View|RedirectResponse
    {
        try {
            $role = $this->roleService->findByRoleUuid($roleUuid);
            return view($this->adminViewPrefix . 'role.view', compact('role'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "roles.index");
        }
    }
}
