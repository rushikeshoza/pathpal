<?php declare(strict_types=1);

// app/Http/Controllers/Admin/WorkplaceController.php

namespace App\Http\Controllers\Admin;

use App\DataTables\WorkplaceDataTable;
use App\Http\Controllers\Admin\Concerns\WorkplaceControllerResponseSupport;
use App\Services\Workplace\AdminWorkplaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Throwable;

/**
 * Admin workplace listing, deletion, and cross-links (employees, services, subscription placeholders).
 */
class WorkplaceController extends AdminBaseController
{
    use WorkplaceControllerResponseSupport;

    private const EMPLOYEES_QUERY_PARAM = 'workplaceUuid';

    /**
     * @param AdminWorkplaceService $adminWorkplaceService Workplace queries and lifecycle helpers.
     */
    public function __construct(
        private readonly AdminWorkplaceService $adminWorkplaceService,
    ) {
        $this->moduleName = trans('workplace.module_name');
    }

    /**
     * Display workplace listing.
     *
     * @param WorkplaceDataTable $dataTable
     * @return mixed
     */
    public function index(WorkplaceDataTable $dataTable): mixed
    {
        try {
            return $dataTable->render('admin.workplace.index');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, 'admin.dashboard');
        }
    }

    /**
     * Delete workplace by UUID.
     *
     * @param string $workplaceUuid
     * @return JsonResponse
     */
    public function delete(string $workplaceUuid): JsonResponse
    {
        $response = null;

        try {
            $adminId = auth('admin')->id();
            if ($adminId === null) {
                $response = ResponseFacade::json(trans('auth.unauthenticated'), Response::HTTP_UNAUTHORIZED);
            } else {
                $workplaceId = $this->adminWorkplaceService->getWorkplaceIdByUuidIncludingTrashed($workplaceUuid);

                if ($workplaceId === null) {
                    $response = ResponseFacade::json(
                        $this->workplaceDeleteErrorMessage('not_found'),
                        $this->workplaceDeleteErrorStatusCode('not_found'),
                    );
                } else {
                    $result = $this->adminWorkplaceService
                        ->deleteWorkplaceAndDeactivateEmployees($workplaceId, $adminId);

                    if ($result['status'] !== 'deleted') {
                        $response = ResponseFacade::json(
                            $this->workplaceDeleteErrorMessage((string) $result['status']),
                            $this->workplaceDeleteErrorStatusCode((string) $result['status']),
                        );
                    } else {
                        $response = ResponseFacade::json(
                            trans('common.delete_successfully', ['module' => $this->moduleName]),
                            Response::HTTP_OK,
                        );
                    }
                }
            }
        } catch (Throwable $th) {
            app('logging')->logErr($th);

            $response = ResponseFacade::json(
                trans('workplace.messages.deletion_failed'),
                Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return $response;
    }

    /**
     * Redirect placeholder for assign subscription action.
     *
     * @param string $workplaceUuid
     * @return RedirectResponse
     */
    public function assignSubscription(string $workplaceUuid): RedirectResponse
    {
        return $this->redirectActionPlaceholder('assign_subscription', $workplaceUuid);
    }

    /**
     * Redirect to workplace “my services” admin area.
     *
     * @param string $workplaceUuid
     * @return RedirectResponse
     */
    public function manageServices(string $workplaceUuid): RedirectResponse
    {
        return redirect()->route('admin.workplaces.my-services.index', ['workplaceUuid' => $workplaceUuid]);
    }

    /**
     * Redirect to unified employee list (optional workplace query).
     *
     * @return RedirectResponse
     */
    public function viewEmployeesByQuery(): RedirectResponse
    {
        $workplaceUuid = trim((string) request()->query(self::EMPLOYEES_QUERY_PARAM, ''));

        try {
            if ($workplaceUuid === '') {
                return redirect()->route('admin.workplace-employee-users.index');
            }

            return redirect()->route('admin.workplaces.employees', ['workplaceUuid' => $workplaceUuid]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, 'admin.workplaces.index');
        }
    }
}
