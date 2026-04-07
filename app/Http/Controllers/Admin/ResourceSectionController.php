<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use DomainException;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\DataTables\ResourceSectionDataTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\ResourceSection\ResourceSectionCreateRequest;
use App\Http\Requests\ResourceSection\ResourceSectionUpdateRequest;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;
use App\Http\Controllers\Admin\AdminBaseController;
use App\Services\ResourceSectionService;
use App\Services\ResourceCategoryService;

class ResourceSectionController extends AdminBaseController
{
    protected ResourceSectionDataTable $resourceSectionDataTable;
    protected ResourceSectionService $resourceSectionService;
    protected ResourceCategoryService $resourceCategoryService;

    public function __construct(
        ResourceSectionDataTable $resourceSectionDataTable,
        ResourceSectionService $resourceSectionService,
        ResourceCategoryService $resourceCategoryService,
    ) {
        $this->resourceSectionService = $resourceSectionService;
        $this->resourceSectionDataTable = $resourceSectionDataTable;
        $this->resourceCategoryService = $resourceCategoryService;
        $this->moduleName = trans('resourceSection.module_name');
    }

    /**
     * Display a listing of resource sections.
     */
    public function index(): View|RedirectResponse|JsonResponse
    {
        try {
            return $this->resourceSectionDataTable->render($this->adminViewPrefix . "resource-section.index");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new resource section.
     */
    public function create(): View|RedirectResponse
    {
        try {
            $categories = $this->resourceCategoryService->getCategoryOptions();
            $resourceTypes = $this->resourceSectionService->getResourceTypeOptions();

            return view($this->adminViewPrefix . "resource-section.create", compact('categories', 'resourceTypes'));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "resource-sections.index");
        }
    }

    /**
     * Store a newly created resource section in database.
     *
     * @param ResourceSectionCreateRequest $request
     * The request containing the validated data for creating a new resource section.
     *
     * @return RedirectResponse
     */
    public function store(ResourceSectionCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->resourceSectionService->createResourceSection($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . "resource-sections.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "resource-sections.index");
        }
    }

    /**
     * Show the form for editing the resource section.
     *
     * @param string $resourceSectionUuid The UUID of the resource section to edit.
     * @return View|RedirectResponse
     */
    public function edit(string $resourceSectionUuid): View|RedirectResponse
    {
        try {
            $resourceSection = $this->resourceSectionService->findByResourceSectionUuid($resourceSectionUuid);
            $categories = $this->resourceCategoryService->getCategoryOptions();
            $resourceTypes = $this->resourceSectionService->getResourceTypeOptions();

            return view($this->adminViewPrefix . "resource-section.edit", compact("resourceSection",
            'categories', 'resourceTypes'));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "resource-sections.index");
        }
    }

    /**
     * Update the resource section in storage.
     *
     * @param string $resourceSectionUuid Uuid of the resource section.
     * @param ResourceSectionUpdateRequest $resourceSectionRequest
     * The request containing the validated data for updating resource section.
     */
    public function update(
        string $resourceSectionUuid,
        ResourceSectionUpdateRequest $resourceSectionRequest
    ): RedirectResponse {
        FacadesDB::beginTransaction();
        try {
            $data = $resourceSectionRequest->validated();
            $this->resourceSectionService->updateResourceSection($resourceSectionUuid, [
                'name' => $data['name'],
            ]);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $resourceSectionUuid, data: $data);

            return Redirect::route($this->adminRoutePrefix . "resource-sections.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "resource-sections.index");
        }
    }

    /**
     * Remove the specified resource section from storage.
     *
     * @param string $resourceSectionUuid Uuid of the resource section.
     * @return JsonResponse
     */
    public function delete(string $resourceSectionUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $this->resourceSectionService->deleteResourceSectionByUuid($resourceSectionUuid);

            FacadesDB::commit();

            $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $resourceSectionUuid);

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
