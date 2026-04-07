<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Services\Workplace\AdminWorkplaceEmployeeUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Throwable;

class WorkplaceEmployeeUserDeleteController extends AdminBaseController
{
    private const ROUTE_INDEX = 'admin.workplace-employee-users.index';
    private const MESSAGE_NOT_FOUND = 'Employee not found.';

    public function __construct(private readonly AdminWorkplaceEmployeeUserService $service)
    {
        $this->moduleName = 'Workplace Employee Users';
    }

    public function destroy(Request $request, string $rosterUuid): RedirectResponse|JsonResponse
    {
        DB::beginTransaction();
        try {
            $deleted = $this->service->delete($rosterUuid);
            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(
                    ['deleted' => $deleted],
                    $deleted ? SymfonyResponse::HTTP_OK : SymfonyResponse::HTTP_NOT_FOUND,
                );
            }

            return redirect()
                ->route(self::ROUTE_INDEX)
                ->with('success', $deleted ? 'Employee deleted successfully.' : self::MESSAGE_NOT_FOUND);
        } catch (Throwable $th) {
            DB::rollBack();
            return $this->handleControllerError($th, self::ROUTE_INDEX);
        }
    }
}

