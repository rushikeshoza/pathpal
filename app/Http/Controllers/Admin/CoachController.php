<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Services\CoachService;
use Illuminate\Http\JsonResponse;
use App\DataTables\CoachDataTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\Coach\CoachCreateRequest;
use App\Http\Requests\Coach\CoachUpdateRequest;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;
use App\Http\Controllers\Admin\AdminBaseController;
use App\Services\SpecialityService;

class CoachController extends AdminBaseController
{
    /**
     * @var CoachService The service for handling coach operations.
     */
    protected $coachService;

    /**
     * @var CoachDataTable The DataTable instance for rendering the coach table.
     */
    protected $coachDataTable;

    /**
     * @var SpecialityService The service for handling speciality operations.
     */
    protected $specialityService;

    /**
     * CoachController constructor
     *
     * @param CoachService $coachService The service for handling coach related operations.
     * @param CoachDataTable $coachDataTable The DataTable instance for rendering the coach table.
     */
    public function __construct(
        CoachService $coachService,
        CoachDataTable $coachDataTable,
        SpecialityService $specialityService,
    ) {
        $this->coachService = $coachService;
        $this->coachDataTable = $coachDataTable;
        $this->specialityService = $specialityService;
        $this->moduleName = trans("coach.module_name");
    }

    /**
     * Display a listing of coaches.
     */
    public function index(): View|RedirectResponse|JsonResponse
    {
        try {
            $specialities = $this->specialityService->getAllSpecialities();
            return $this->coachDataTable->render($this->adminViewPrefix . "coach.index", compact('specialities'));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Show the form for creating a new coach.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            $specialities = $this->specialityService->getAllSpecialities();
            return view($this->adminViewPrefix . "coach.create", compact('specialities'));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "coaches.index");
        }
    }

    /**
     * Store a newly created coach in database.
     *
     * @param CoachCreateRequest $request. The request containing the validated data for creating a new coach.
     *
     * @return RedirectResponse
     */
    public function store(CoachCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->coachService->createCoach($data);

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, data: $data);

            return Redirect::route($this->adminRoutePrefix . "coaches.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "coaches.index");
        }
    }

    /**
     * Show the form for editing the coach.
     *
     * @param string $coachUuid The UUID of the coach to edit.
     * @return View|RedirectResponse
     */
    public function edit(string $coachUuid): View|RedirectResponse
    {
        try {
            $coach = $this->coachService->findByCoachUuid($coachUuid);
            $specialities = $this->specialityService->getAllSpecialities();
            $profileImageUrl = $this->coachService->getProfileImageUrl(
                $coach->profile_image !== null && $coach->profile_image !== ''
                    ? (string) $coach->profile_image
                    : null
            );

            return view($this->adminViewPrefix . "coach.edit", compact("coach", "specialities", "profileImageUrl"));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "coaches.index");
        }
    }

    /**
     * Update the coach in storage.
     *
     * @param string $coachUuid Uuid of the coach.
     * @param CoachUpdateRequest $coachRequest The request containing the validated data for updating coach.
     * @return RedirectResponse
     */
    public function update(string $coachUuid, CoachUpdateRequest $coachRequest): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $coachRequest->validated();
            $this->coachService->updateCoach($coachUuid, $data);

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $coachUuid, data: $data);

            return Redirect::route($this->adminRoutePrefix . "coaches.index")->with(
                "success",
                $msg
            );
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "coaches.index");
        }
    }

    /**
     * Display coach details.
     *
     * @param string $coachUuid The UUID of the coach to view.
     *
     * @return View|RedirectResponse
     */
    public function view(string $coachUuid): View|RedirectResponse
    {
        try {
            $coach = $this->coachService->findByCoachUuid($coachUuid);
            $profileImageUrl = $this->coachService->getProfileImageUrl(
                $coach->profile_image !== null && $coach->profile_image !== ''
                    ? (string) $coach->profile_image
                    : null
            );

            return view($this->adminViewPrefix . "coach.view", compact("coach", "profileImageUrl"));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "coaches.index");
        }
    }

    /**
     * Remove the specified coach from storage.
     *
     * @param Request $request The request object.
     * @param string $coachUuid Uuid of the coach.
     * @return JsonResponse
     */
    public function delete(Request $request, string $coachUuid): JsonResponse
    {
        if (! $request->ajax()) {
            return FacadesResponse::json(
                'Invalid request.',
                Response::HTTP_BAD_REQUEST
            );
        }

        FacadesDB::beginTransaction();
        try {
            $this->coachService->deleteCoachByUuid($coachUuid);

            FacadesDB::commit();

            $msg = trans('common.delete_successfully', ["module" => $this->moduleName]);

            app('logging')->logInfo(msg: $msg, uuid: $coachUuid);

            return FacadesResponse::json($msg, Response::HTTP_OK);
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            app('logging')->logErr($th);

            return FacadesResponse::json(trans('common.something_wrong'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
