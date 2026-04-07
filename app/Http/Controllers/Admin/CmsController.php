<?php

namespace App\Http\Controllers\Admin;

use App\Services\CmsService;
use App\DataTables\CmsDataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\Cms\CmsCreateRequest;
use App\Http\Requests\Cms\CmsUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Common\ChangeStatus;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Http\Response;

class CmsController extends AdminBaseController
{
    /**
     * @var CmsService The service for handling cms operations.
     */
    protected $cmsService;

    /**
     * @var CmsDataTable The DataTable instance for rendering the cms table.
     */
    protected $cmsDataTable;

    /**
     * CmsController constructor
     *
     * @param CmsService   $cmsService   The service for handling CMS related operations.
     * @param CmsDataTable $cmsDataTable The DataTable instance for rendering the CMS table.
     */
    public function __construct(CmsService $cmsService, CmsDataTable $cmsDataTable)
    {
        $this->cmsService = $cmsService;
        $this->cmsDataTable = $cmsDataTable;
        $this->moduleName = trans("cms.module_name");
    }

    /**
     * Display a listing of the CMS.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return $this->cmsDataTable->render($this->adminViewPrefix . "cms.index");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new CMS.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            return view($this->adminViewPrefix . "cms.create");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "cms.index");
        }
    }

    /**
     * Store a newly created CMS in database.
     *
     * @param CmsCreateRequest $request. The request containing the validated data for creating a new admin user.
     * @return RedirectResponse
     */
    public function store(CmsCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->cmsService->createCms($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . "cms.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "cms.index");
        }
    }

    /**
     * Display the specified CMS.
     *
     * @param string $cmsUuid The UUID of the CMS to view.
     *
     * @return View|RedirectResponse
     */
    public function view(string $cmsUuid): View|RedirectResponse
    {
        try {
            $cms = $this->cmsService->findByCmsUuid($cmsUuid);
            return view($this->adminViewPrefix . "cms.view", compact("cms"));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "cms.index");
        }
    }

    /**
     * Show the form for editing the CMS.
     *
     * @param string $cmsUuid The UUID of the CMS to edit.
     *
     * @return View|RedirectResponse
     */
    public function edit(string $cmsUuid): View|RedirectResponse
    {
        try {
            $cms = $this->cmsService->findByCmsUuid($cmsUuid);
            return view($this->adminViewPrefix . "cms.edit", compact("cms"));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "cms.index");
        }
    }

    /**
     * Update the CMS in storage.
     *
     * @param string  $cmsUuid Uuid of the CMS.
     * @param CmsUpdateRequest $cmsRequest The request containing the validated data for updating CMS.
     *
     * @return RedirectResponse
     */
    public function update(string $cmsUuid, CmsUpdateRequest $cmsRequest): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $cmsRequest->validated();
            $this->cmsService->updateCms($cmsUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $cmsUuid, data: $data);

            return Redirect::route($this->adminRoutePrefix . "cms.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "cms.index");
        }
    }

    /**
     * Remove the specified CMS from storage.
     *
     * @param Request $request The request object.
     * @param string  $cmsUuid Uuid of the CMS.
     *
     * @return JsonResponse
     */
    public function delete(Request $request, string $cmsUuid): JsonResponse
    {
        $response = null;

        if ($request->ajax()) {
            FacadesDB::beginTransaction();
            try {
                $this->cmsService->deleteCmsByUuid($cmsUuid);

                FacadesDB::commit();

                $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

                app('logging')->logInfo(msg: $msg, uuid: $cmsUuid);

                $response = FacadesResponse::json(
                    $msg,
                    Response::HTTP_NO_CONTENT
                );
            } catch (\Throwable $th) {
                FacadesDB::rollBack();
                app('logging')->logErr($th);
                $response = FacadesResponse::json($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        }
        return $response;
    }

    /**
     * Change the status of the CMS
     *
     * @param string $cmsUuid The UUID of the CMS to view.
     * @return JsonResponse
     */
    public function changeStatus(ChangeStatus $request, string $cmsUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->cmsService->updateCms($cmsUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $cmsUuid, data: $data);

            return FacadesResponse::json(
                $msg,
                Response::HTTP_NO_CONTENT
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            app('logging')->logErr($th);
            return FacadesResponse::json($th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
