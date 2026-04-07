<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Services\CountryService;
use Illuminate\Http\JsonResponse;
use App\DataTables\CountryDataTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\Common\ChangeStatus;
use App\Http\Requests\Country\CountryCreateRequest;
use App\Http\Requests\Country\CountryUpdateRequest;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;

class CountryController extends AdminBaseController
{
    /**
     * @var CountryService The service for handling country operations.
     */
    protected $countryService;

    /**
     * @var CountryDataTable The DataTable instance for rendering the country table.
     */
    protected $countryDataTable;

    /**
     * CountryController constructor
     *
     * @param CountryService   $countryService   The service for handling country related operations.
     * @param CountryDataTable $countryDataTable The DataTable instance for rendering the country table.
     */
    public function __construct(CountryService $countryService, CountryDataTable $countryDataTable)
    {
        $this->countryService = $countryService;
        $this->countryDataTable = $countryDataTable;
        $this->moduleName = trans("country.module_name");
    }

    /**
     * Display a listing of the countries.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return $this->countryDataTable->render($this->adminViewPrefix . "country.index");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new country.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            return view($this->adminViewPrefix . "country.create");
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "countries.index");
        }
    }

    /**
     * Store a newly created country in database.
     *
     * @param CountryCreateRequest $request. The request containing the validated data for creating a new country.
     *
     * @return RedirectResponse
     */
    public function store(CountryCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->countryService->createCountry($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . "countries.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "countries.index");
        }
    }

    /**
     * Change the status of the country
     *
     * @param string $countryUuid The UUID of the country to view.
     *
     * @return JsonResponse
     */
    public function changeStatus(ChangeStatus $request, string $countryUuid): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->countryService->updateCountry($countryUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $countryUuid, data: $data);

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
     * Show the form for editing the country.
     *
     * @param string $countryUuid The UUID of the country to edit.
     *
     * @return View|RedirectResponse
     */
    public function edit(string $countryUuid): View|RedirectResponse
    {
        try {
            $country = $this->countryService->findByCountryUuid($countryUuid);
            return view($this->adminViewPrefix . "country.edit", compact("country"));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "countries.index");
        }
    }

    /**
     * Remove the specified country from storage.
     *
     * @param Request $request The request object.
     * @param string  $uuid Uuid of the country.
     * @return JsonResponse
     */
    public function delete(Request $request, string $uuid): JsonResponse
    {
        $response = null;

        if ($request->ajax()) {
            FacadesDB::beginTransaction();
            try {
                $this->countryService->deleteCountryByUuid($uuid);

                FacadesDB::commit();

                $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

                app('logging')->logInfo(msg: $msg, uuid: $uuid);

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
     * Update the country in storage.
     *
     * @param string  $countryUuid Uuid of the country.
     * @param CountryUpdateRequest $countryRequest The request containing the validated data for updating country.
     * @return RedirectResponse
     */
    public function update(string $countryUuid, CountryUpdateRequest $countryRequest): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $countryRequest->validated();
            $this->countryService->updateCountry($countryUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $countryUuid, data: $data);

            return Redirect::route($this->adminRoutePrefix . "countries.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "countries.index");
        }
    }
}
