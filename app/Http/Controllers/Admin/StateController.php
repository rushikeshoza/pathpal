<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Services\StateService;
use App\Services\CountryService;
use Illuminate\Http\JsonResponse;
use App\DataTables\StateDataTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\Common\ChangeStatus;
use Illuminate\Database\Eloquent\Collection;
use App\Http\Requests\State\StateCreateRequest;
use App\Http\Requests\State\StateUpdateRequest;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;

class StateController extends AdminBaseController
{
    /**
     * @var StateService The service for handling state operations.
     */
    protected $stateService;

    /**
     * @var CountryService The service for handling state operations.
     */
    protected $countryService;

    /**
     * @var StateDataTable The DataTable instance for rendering the state table.
     */
    protected $stateDataTable;

    /**
     * StateController constructor
     *
     * @param StateService   $stateService   The service for handling state related operations.
     * @param CountryService $countryService The service for handling country related operations.
     * @param StateDataTable $stateDataTable The DataTable instance for rendering the state table.
     */
    public function __construct(
        StateService $stateService,
        StateDataTable $stateDataTable,
        CountryService $countryService,
    ) {
        $this->stateService = $stateService;
        $this->countryService = $countryService;
        $this->stateDataTable = $stateDataTable;
        $this->moduleName = trans("state.module_name");
    }

    /**
     * Display a listing of the states.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return $this->stateDataTable->render($this->adminViewPrefix . "state.index");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new state.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            $countries = $this->countryService->getAll();
            return view($this->adminViewPrefix . "state.create", ["countries" => $countries]);
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "states.index");
        }
    }

    /**
     * Store a newly created state in database.
     *
     * @param StateCreateRequest $request. The request containing the validated data for creating a new state.
     * @return RedirectResponse
     */
    public function store(StateCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->stateService->createState($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . "states.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "states.index");
        }
    }

    /**
     * Remove the specified state from storage.
     *
     * @param Request $request The request object.
     * @param string  $stateUuid Uuid of the state.
     *
     * @return JsonResponse
     */
    public function delete(Request $request, string $stateUuid): JsonResponse
    {
        $response = null;

        if ($request->ajax()) {
            FacadesDB::beginTransaction();
            try {
                $this->stateService->deleteStateByUuid($stateUuid);

                FacadesDB::commit();

                $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

                app('logging')->logInfo(msg: $msg, uuid: $stateUuid);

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
     * Change the status of the state
     *
     * @param string $stateUuid The UUID of the state to view.
     * @return JsonResponse
     */
    public function changeStatus(ChangeStatus $request, string $stateUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->stateService->updateState($stateUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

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

    /**
     * Show the form for editing the state.
     *
     * @param string $stateUuid The UUID of the state to edit.
     * @return View|RedirectResponse
     */
    public function edit(string $stateUuid): View|RedirectResponse
    {
        try {
            $countries = $this->countryService->getAll();
            $state = $this->stateService->findByStateUuid($stateUuid);

            return view($this->adminViewPrefix . "state.edit", compact("state", "countries"));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "states.index");
        }
    }

    /**
     * Update the state in storage.
     *
     * @param string  $stateUuid Uuid of the state.
     * @param StateUpdateRequest $stateRequest The request containing the validated data for updating state.
     * @return RedirectResponse
     */
    public function update(string $stateUuid, StateUpdateRequest $stateRequest): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $stateRequest->validated();
            $this->stateService->updateState($stateUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $stateUuid, data: $data);

            return Redirect::route($this->adminRoutePrefix . "states.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "states.index");
        }
    }

    /**
     * Show all the states from a particular country id.
     *
     * @param string $countryUuid Uuid of the country.
     * @return Collection|null List of states that belong to the country.
     */
    public function getStatesFromCountry(string $countryUuid): JsonResponse
    {
        return response()->json($this->countryService->findStatesFromCountryUuid($countryUuid));
    }
}
