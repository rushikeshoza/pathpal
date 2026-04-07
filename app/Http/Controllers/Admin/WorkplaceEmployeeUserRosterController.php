<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\WorkplaceEmployeeRosterReassignOutcome;
use App\Http\Requests\WorkplaceEmployeeUser\ReassignWorkplaceEmployeeRosterRequest;
use App\Services\Workplace\AdminWorkplaceEmployeeUserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class WorkplaceEmployeeUserRosterController extends AdminBaseController
{
    private const ROUTE_INDEX = 'admin.workplace-employee-users.index';

    public function __construct(private readonly AdminWorkplaceEmployeeUserService $service)
    {
        $this->moduleName = 'Workplace Employee Users';
    }

    public function reassignRoster(ReassignWorkplaceEmployeeRosterRequest $request): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $outcome = $this->service->reassignRosterToWorkplace(
                (string) $data['roster_uuid'],
                (int) $data['workplace_id'],
            );
            DB::commit();

            return $this->responseForRosterReassignOutcome($outcome);
        } catch (Throwable $th) {
            DB::rollBack();

            return $this->handleControllerError($th, self::ROUTE_INDEX);
        }
    }

    private function responseForRosterReassignOutcome(WorkplaceEmployeeRosterReassignOutcome $outcome): RedirectResponse
    {
        $redirect = redirect()->back();

        return match ($outcome) {
            WorkplaceEmployeeRosterReassignOutcome::Success => $redirect->with(
                'success',
                trans('workplace.employee_reassign.success'),
            ),
            WorkplaceEmployeeRosterReassignOutcome::NoChange => $redirect->with(
                'info',
                trans('workplace.employee_reassign.no_change'),
            ),
            default => $redirect->with(
                'error',
                trans('workplace.employee_reassign.' . $outcome->value),
            ),
        };
    }
}

