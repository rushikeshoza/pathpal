<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Services\CityService;
use App\Services\StateService;
use App\Services\CountryService;
use Illuminate\Http\JsonResponse;
use App\DataTables\CityDataTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\Common\ChangeStatus;
use App\Http\Requests\City\CityCreateRequest;
use App\Http\Requests\City\CityUpdateRequest;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;

class CityController extends AdminBaseController
{
    /**
     * @var CityService The service for handling city operations.
     */
    protected $cityService;

    /**
     * @var StateService The service for handling state operations.
     */
    protected $stateService;

    /**
     * @var CountryService The service for handling country operations.
     */
    protected $countryService;

    /**
     * @var CityDataTable The DataTable instance for rendering the city table.
     */
    protected $cityDataTable;

    /**
     * StateController constructor
     *
     * @param CityService    $cityService    The service for handling city related operations.
     * @param StateService   $stateService   The service for handling state related operations.
     * @param CountryService $countryService The service for handling country related operations.
     * @param CityDataTable  $cityDataTable  The DataTable instance for rendering the city table.
     */
    public function __construct(
        CityService $cityService,
        StateService $stateService,
        CityDataTable $cityDataTable,
        CountryService $countryService,
    ) {
        $this->cityService = $cityService;
        $this->stateService = $stateService;
        $this->cityDataTable = $cityDataTable;
        $this->countryService = $countryService;
        $this->moduleName = trans("city.module_name");
    }

    /**
     * Display a listing of the cities.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return $this->cityDataTable->render($this->adminViewPrefix . "city.index");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new city.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            $countries = $this->countryService->getAll();
            $firstCountry = $countries[0];
            $states = $firstCountry->states ?? [];

            return view($this->adminViewPrefix . "city.create", ["countries" => $countries, "states" => $states]);
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "cities.index");
        }
    }

    /**
     * Store a newly created city in database.
     *
     * @param CityCreateRequest $request. The request containing the validated data for creating a new city.
     *
     * @return RedirectResponse
     */
    public function store(CityCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->cityService->createCity($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . "cities.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "cities.index");
        }
    }

    /**
     * Show the form for editing the city.
     *
     * @param string $cityUuid The UUID of the city to edit.
     *
     * @return View|RedirectResponse
     */
    public function edit(string $cityUuid): View|RedirectResponse
    {
        try {
            $city = $this->cityService->findByCityUuid($cityUuid);

            $countries = $this->countryService->getAll();
            $states = $this->stateService->getAllStates($city->country_id ?? null);

            return view($this->adminViewPrefix . "city.edit", compact("city", "countries", "states"));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "cities.index");
        }
    }

    /**
     * Update the city in storage.
     *
     * @param string  $cityUuid Uuid of the city.
     *
     * @param CityUpdateRequest $cityRequest The request containing the validated data for updating city.
     *
     * @return RedirectResponse
     */
    public function update(string $cityUuid, CityUpdateRequest $cityRequest): RedirectResponse
    {
        FacadesDB::beginTransaction();
        $response = null;
        try {
            $data = $cityRequest->validated();
            $this->cityService->updateCity($cityUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $cityUuid, data: $data);

            $response = Redirect::route($this->adminRoutePrefix . "cities.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "cities.index");
        }

        return $response;
    }

    /**
     * Remove the specified city from storage.
     *
     * @param Request $request The request object.
     *
     * @param string  $cityUuid Uuid of the state.
     *
     * @return JsonResponse
     */
    public function delete(Request $request, string $cityUuid): JsonResponse
    {
        $response = null;
        if ($request->ajax()) {
            FacadesDB::beginTransaction();
            try {
                $this->cityService->deleteCityByUuid($cityUuid);

                FacadesDB::commit();

                $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

                app('logging')->logInfo(msg: $msg, uuid: $cityUuid);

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
     * Change the status of the city
     *
     * @param string $cityUuid The UUID of the city to view.
     *
     * @return JsonResponse
     */
    public function changeStatus(ChangeStatus $request, string $cityUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->cityService->updateCity($cityUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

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
     * Get cities from state UUID
     *
     * @param string $stateUuid The UUID of the state.
     * @return JsonResponse
     */
    public function getCitiesFromState(string $stateUuid): JsonResponse
    {
        return response()->json($this->cityService->findCitiesFromStateUuid($stateUuid));
    }
}

