<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\SpecialityDataTable;
use App\Http\Controllers\Admin\AdminBaseController;
use App\Http\Requests\Speciality\SpecialityCreateRequest;
use App\Http\Requests\Speciality\SpecialityUpdateRequest;
use App\Services\SpecialityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\View\View;

class SpecialityController extends AdminBaseController
{
    /**
     * @var SpecialityService The service for handling speciality operations.
     */
    protected $specialityService;

    /**
     * @var SpecialityDataTable The DataTable instance for rendering the speciality table.
     */
    protected $specialityDataTable;

    /**
     * SpecialityController constructor
     *
     * @param SpecialityService $specialityService The service for handling speciality related operations.
     * @param SpecialityDataTable $specialityDataTable The DataTable instance for rendering the speciality table.
     */
    public function __construct(
        SpecialityService $specialityService,
        SpecialityDataTable $specialityDataTable,
    ) {
        $this->specialityService   = $specialityService;
        $this->specialityDataTable = $specialityDataTable;
        $this->moduleName          = trans("speciality.module_name");
    }

    /**
     * Display a listing of the specialities.
     *
     * @return mixed json, view or redirection
     */
    public function index(): JsonResponse | View | RedirectResponse
    {
        try {
            return $this->specialityDataTable->render($this->adminViewPrefix . "speciality.index");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new speciality.
     *
     * @return View|RedirectResponse
     */
    public function create(): View | RedirectResponse
    {
        try {
            return view($this->adminViewPrefix . "speciality.create");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "specialities.index");
        }
    }

    /**
     * Store a newly created speciality in database.
     *
     * @param SpecialityCreateRequest $request. The request containing the validated data for creating a new speciality.
     *
     * @return RedirectResponse
     */
    public function store(SpecialityCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->specialityService->createSpeciality($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . "specialities.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "specialities.index");
        }
    }

    /**
     * Show the form for editing the speciality.
     *
     * @param string $specialityUuid The UUID of the speciality to edit.
     *
     * @return View|RedirectResponse
     */
    public function edit(string $specialityUuid): View | RedirectResponse
    {
        try {
            $speciality = $this->specialityService->findBySpecialityUuid($specialityUuid);

            return view($this->adminViewPrefix . "speciality.edit", compact("speciality"));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "specialities.index");
        }
    }

    /**
     * Update the speciality in storage.
     *
     * @param string  $specialityUuid Uuid of the speciality.
     *
     * @param SpecialityUpdateRequest $specialityRequest The request containing the
     *                                                   validated data for updating speciality.
     *
     * @return RedirectResponse
     */
    public function update(string $specialityUuid, SpecialityUpdateRequest $specialityRequest): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $specialityRequest->validated();
            $this->specialityService->updateSpeciality($specialityUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $specialityUuid, data: $data);

            return Redirect::route($this->adminRoutePrefix . "specialities.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "specialities.index");
        }
    }

    /**
     * Remove the specified city from storage.
     *
     * @param Request $request The request object.
     *
     * @param string  $specialityUuid Uuid of the speciality.
     *
     * @return JsonResponse
     */
    public function delete(Request $request, string $specialityUuid): JsonResponse
    {
        $response = null;
        if ($request->ajax()) {
            FacadesDB::beginTransaction();
            try {
                $this->specialityService->deleteSpecialityByUuid($specialityUuid);

                FacadesDB::commit();

                $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

                app('logging')->logInfo(msg: $msg, uuid: $specialityUuid);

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
}
