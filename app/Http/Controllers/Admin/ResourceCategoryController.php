<?php

namespace App\Http\Controllers\Admin;

use DomainException;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\DataTables\ResourceCategoryDataTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\ResourceCategory\ResourceCategoryCreateRequest;
use App\Http\Requests\ResourceCategory\ResourceCategoryUpdateRequest;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;
use App\Http\Controllers\Admin\AdminBaseController;
use App\Services\ResourceCategoryService;

class ResourceCategoryController extends AdminBaseController
{
    protected ResourceCategoryDataTable $resourceCategoryDataTable;

    /**
     * @var ResourceCategoryService The service for handling resource category operations.
     */
    protected ResourceCategoryService $resourceCategoryService;

    /**
     * ResourceCategoryController constructor.
     *
     * @param ResourceCategoryDataTable $resourceCategoryDataTable
     * The DataTable instance for rendering the resource category table.
     * @param ResourceCategoryService $resourceCategoryService The service for handling resource category operations.
     */
    public function __construct(
        ResourceCategoryDataTable $resourceCategoryDataTable,
        ResourceCategoryService $resourceCategoryService,
    ) {
        $this->resourceCategoryService = $resourceCategoryService;
        $this->resourceCategoryDataTable = $resourceCategoryDataTable;
        $this->moduleName = trans('resourceCategory.module_name');
    }

    /**
     * Display a listing of resource categories.
     */
    public function index(): View|RedirectResponse|JsonResponse
    {
        try {
            return $this->resourceCategoryDataTable->render($this->adminViewPrefix . "resource-category.index");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new resource category.
     */
    public function create(): View|RedirectResponse
    {
        try {
            return view($this->adminViewPrefix . "resource-category.create");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "resource-categories.index");
        }
    }

    /**
     * Store a newly created resource category in database.
     *
     * @param ResourceCategoryCreateRequest $request.
     * The request containing the validated data for creating a new resource category.
     *
     * @return RedirectResponse
     */
    public function store(ResourceCategoryCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->resourceCategoryService->createResourceCategory($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . "resource-categories.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "resource-categories.index");
        }
    }

    /**
     * Show the form for editing the resource category.
     *
     * @param string $resourceCategoryUuid The UUID of the resource category to edit.
     * @return View|RedirectResponse
     */
    public function edit(string $resourceCategoryUuid): View|RedirectResponse
    {
        try {
            $resourceCategory = $this->resourceCategoryService->findByResourceCategoryUuid($resourceCategoryUuid);

            return view($this->adminViewPrefix . "resource-category.edit", compact("resourceCategory"));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "resource-categories.index");
        }
    }

    /**
     * Update the resource category in storage.
     *
     * @param string $resourceCategoryUuid Uuid of the resource category.
     * @param ResourceCategoryUpdateRequest $resourceCategoryRequest
     * The request containing the validated data for updating resource category.
     */
    public function update(
        string $resourceCategoryUuid,
        ResourceCategoryUpdateRequest $resourceCategoryRequest
    ): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $resourceCategoryRequest->validated();
            $this->resourceCategoryService->updateResourceCategory($resourceCategoryUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $resourceCategoryUuid, data: $data);

            return Redirect::route($this->adminRoutePrefix . "resource-categories.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "resource-categories.index");
        }
    }

    /**
     * Remove the specified resource category from storage.
     *
     * @param string $resourceCategoryUuid Uuid of the resource category.
     * @return JsonResponse
     */
    public function delete(string $resourceCategoryUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $this->resourceCategoryService->deleteResourceCategoryByUuid($resourceCategoryUuid);

            FacadesDB::commit();

            $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $resourceCategoryUuid);

            return FacadesResponse::json($msg, Response::HTTP_OK);
        } catch (DomainException $ex) {
            FacadesDB::rollBack();

            return FacadesResponse::json($ex->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleJsonError($th);
        }
    }
}
