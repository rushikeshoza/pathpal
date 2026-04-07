<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\DataTables\WorkshopDataTable;
use App\Enums\WorkshopBookingStatusEnum;
use App\Http\Requests\Workshop\WorkshopCreateRequest;
use App\Http\Requests\Workshop\WorkshopUpdateRequest;
use App\Services\AdminWorkshopService;
use App\Services\WorkshopAdminSupport;
use App\Repositories\TimezoneRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;

class WorkshopController extends AdminBaseController
{
    /**
     * WorkshopController constructor.
     *
     * @param AdminWorkshopService $adminWorkshopService The workshop service instance.
     * @param WorkshopDataTable $workshopDataTable The workshops datatable instance.
     * @param WorkshopAdminSupport $workshopAdminSupport Shared disk/path helpers for admin flows.
     */
    public function __construct(
        private readonly AdminWorkshopService $adminWorkshopService,
        private readonly WorkshopDataTable $workshopDataTable,
        private readonly WorkshopAdminSupport $workshopAdminSupport,
        private readonly TimezoneRepository $timezoneRepository
    ) {
        $this->moduleName = 'workshop';
    }

    /**
     * Display workshop listing by status with filters.
     *
     * @param Request $request The incoming request.
     * @return mixed
     */
    public function index(Request $request): mixed
    {
        try {
            $statusInput = (string) $request->get('status', 'upcoming');
            $coachId = $request->filled('coach_id') ? (int) $request->get('coach_id') : null;
            $coachUuid = $request->filled('coachUuid') ? (string) $request->get('coachUuid') : null;

            $indexData = $this->adminWorkshopService->getWorkshopIndexData(
                $statusInput,
                $coachId,
                $coachUuid
            );

            $status = $indexData['status'];
            $selectedCoachId = $indexData['selectedCoachId'];
            $categories = $indexData['categories'];
            $coaches = $indexData['coaches'];

            if ($indexData['coach_id'] !== null) {
                $request->merge(['coach_id' => $indexData['coach_id']]);
            }

            return $this->workshopDataTable->render(
                'admin.workshop.index',
                compact('status', 'categories', 'coaches', 'selectedCoachId')
            );
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, 'admin.dashboard');
        }
    }

    /**
     * Show workshop create form.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            $filters    = $this->adminWorkshopService->getFilterOptions();
            $categories = $filters['categories'];
            $coaches    = $filters['coaches'];
            $timezones = $this->timezoneRepository->getDropdownList();

            return view('admin.workshop.create', compact('categories', 'coaches', 'timezones'));
        } catch (\Throwable $th) {
            return $this->handleControllerError($th, 'admin.workshops.index');
        }
    }

    /**
     * Persist a new workshop.
     *
     * @param WorkshopCreateRequest $request The create request.
     * @return RedirectResponse
     */
    public function store(WorkshopCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $this->adminWorkshopService->createWorkshop(
                $data,
                $request->file('workshop_image'),
                $request->file('pre_recorded_video')
            );

            FacadesDB::commit();

            $msg = trans('common.create_successfully', ["module" => trans('workshop.module_name')]);
            app('logging')->logInfo(msg: $msg, data: $data);

            return redirect()->route('admin.workshops.index')->with('success', $msg);
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, 'admin.workshops.create');
        }
    }

    /**
     * Show workshop edit form.
     *
     * @param int $workshopId The workshop ID.
     * @return View|RedirectResponse
     */
    public function edit(int $workshopId): View|RedirectResponse
    {
        $workshop = $this->adminWorkshopService->findWorkshop($workshopId);

        if ($workshop === null) {
            return $this->redirectToRouteWithError('admin.workshops.index', trans('workshop.messages.not_found'));
        }

        $bookingStatus = $this->adminWorkshopService->getBookingStatus($workshop);
        $canShowRating = $bookingStatus === WorkshopBookingStatusEnum::Completed->value
            || $bookingStatus === WorkshopBookingStatusEnum::Archived->value;

        $filters = $this->adminWorkshopService->getFilterOptions();
        $categories = $filters['categories'];
        $coaches = $filters['coaches'];
        $timezones = $this->timezoneRepository->getDropdownList();

        $imageUrl = $this->workshopAdminSupport->getStoredFileUrl($workshop->workshop_image_path);
        $videoUrl = $this->workshopAdminSupport->getStoredFileUrl($workshop->pre_recorded_video_path);
        $recordingUrl = $this->workshopAdminSupport->getStoredFileUrl($workshop->recording_video_path);

        return view('admin.workshop.edit', compact(
            'workshop',
            'categories',
            'coaches',
            'timezones',
            'canShowRating',
            'imageUrl',
            'videoUrl',
            'recordingUrl'
        ));
    }

    /**
     * Update workshop details.
     *
     * @param WorkshopUpdateRequest $request The update request.
     * @param int $workshopId The workshop ID.
     * @return RedirectResponse
     */
    public function update(WorkshopUpdateRequest $request, int $workshopId): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $data = $request->validated();
            $updated = $this->adminWorkshopService->updateWorkshop(
                $workshopId,
                $data,
                $request->file('workshop_image'),
                $request->file('pre_recorded_video')
            );

            if (! $updated) {
                FacadesDB::rollBack();
                return $this->redirectToRouteWithError('admin.workshops.index', trans('workshop.messages.not_found'));
            }

            FacadesDB::commit();

            $msg = trans('common.update_successfully', ["module" => trans('workshop.module_name')]);
            app('logging')->logInfo(msg: $msg, data: ['workshop_id' => $workshopId] + $data);

            return redirect()->route('admin.workshops.index')->with('success', $msg);
        } catch (\Throwable $th) {
            FacadesDB::rollBack();
            app('logging')->logErr($th);
            return redirect()
                ->route('admin.workshops.edit', $workshopId)
                ->withErrors(['errors' => $th->getMessage()])
                ->withInput();
        }
    }
}
