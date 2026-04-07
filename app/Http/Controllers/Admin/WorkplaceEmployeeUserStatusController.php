<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Services\Workplace\AdminWorkplaceEmployeeUserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class WorkplaceEmployeeUserStatusController extends AdminBaseController
{
    private const ROUTE_INDEX = 'admin.workplace-employee-users.index';
    private const MESSAGE_NOT_FOUND = 'Employee not found.';

    public function __construct(private readonly AdminWorkplaceEmployeeUserService $service)
    {
        $this->moduleName = 'Workplace Employee Users';
    }

    public function block(string $rosterUuid): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $blocked = $this->service->block($rosterUuid);
            DB::commit();

            return redirect()
                ->route(self::ROUTE_INDEX)
                ->with('success', $blocked ? 'Employee blocked successfully.' : self::MESSAGE_NOT_FOUND);
        } catch (Throwable $th) {
            DB::rollBack();
            return $this->handleControllerError($th, self::ROUTE_INDEX);
        }
    }

    public function unblock(string $rosterUuid): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $unblocked = $this->service->unblock($rosterUuid);
            DB::commit();

            return redirect()
                ->route(self::ROUTE_INDEX)
                ->with('success', $unblocked ? 'Employee unblocked successfully.' : self::MESSAGE_NOT_FOUND);
        } catch (Throwable $th) {
            DB::rollBack();
            return $this->handleControllerError($th, self::ROUTE_INDEX);
        }
    }
}

