<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\DataTables\WorkshopBookingManagementDataTable;
use App\DataTables\WorkshopBookingParticipantsDataTable;
use App\Http\Requests\Workshop\WorkshopBookingListRequest;
use App\Services\AdminWorkshopService;
use Illuminate\Http\RedirectResponse;

class WorkshopActionsController extends AdminBaseController
{
    /**
     * WorkshopActionsController constructor.
     *
     * @param AdminWorkshopService $adminWorkshopService The workshop service instance.
     */
    public function __construct(
        private readonly AdminWorkshopService $adminWorkshopService
    ) {
        $this->moduleName = 'workshop';
    }

    /**
     * Show booking management list of workshops.
     *
     * @return mixed
     */
    public function bookingManagement(WorkshopBookingManagementDataTable $dataTable): mixed
    {
        return $dataTable->render('admin.workshop.booking-management');
    }

    /**
     * Show workshop bookings.
     *
     * @param WorkshopBookingListRequest $request The incoming request.
     * @param int $workshopId The workshop ID.
     * @return mixed
     */
    public function bookings(
        WorkshopBookingListRequest $request,
        int $workshopId,
        WorkshopBookingParticipantsDataTable $dataTable
    ): mixed
    {
        unset($request);
        $workshop = $this->adminWorkshopService->findWorkshop($workshopId);

        if ($workshop === null) {
            return $this->redirectToRouteWithError('admin.workshops.index', trans('workshop.messages.not_found'));
        }

        $workshopState = $this->adminWorkshopService->getWorkshopState($workshop);

        return $dataTable->render('admin.workshop.bookings', compact('workshop', 'workshopState'));
    }

    /**
     * Cancel a workshop.
     *
     * @param int $workshopId The workshop ID.
     * @return RedirectResponse
     */
    public function cancel(int $workshopId): RedirectResponse
    {
        $updated = $this->adminWorkshopService->cancelWorkshop($workshopId);

        if (! $updated) {
            return $this->redirectBackWithError(trans('workshop.messages.not_found'));
        }

        return $this->redirectBackWithSuccess(trans('workshop.messages.cancelled'));
    }

    /**
     * Delete a workshop when no bookings exist.
     *
     * @param int $workshopId The workshop ID.
     * @return RedirectResponse
     */
    public function delete(int $workshopId): RedirectResponse
    {
        $result = $this->adminWorkshopService->deleteWorkshopAdmin($workshopId);

        return $result['ok']
            ? $this->redirectBackWithSuccess($result['message'])
            : $this->redirectBackWithError($result['message']);
    }

    /**
     * Toggle featured flag for an upcoming workshop.
     *
     * @param int $workshopId The workshop ID.
     * @return RedirectResponse
     */
    public function toggleFeatured(int $workshopId): RedirectResponse
    {
        $updated = $this->adminWorkshopService->toggleFeatured($workshopId);

        if (! $updated) {
            return $this->redirectBackWithError(trans('workshop.messages.feature_not_allowed'));
        }

        return $this->redirectBackWithSuccess(trans('workshop.messages.feature_toggled'));
    }
}

