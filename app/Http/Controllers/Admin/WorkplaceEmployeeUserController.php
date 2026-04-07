<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\DataTables\WorkplaceEmployeeUsersDataTable;
use App\Http\Requests\WorkplaceEmployeeUser\CreateWorkplaceEmployeeUserRequest;
use App\Http\Requests\WorkplaceEmployeeUser\IndexWorkplaceEmployeeUsersRequest;
use App\Http\Requests\WorkplaceEmployeeUser\UpdateWorkplaceEmployeeUserRequest;
use App\Services\Workplace\AdminWorkplaceEmployeeUserService;
use App\Services\Workplace\AdminWorkplaceService;
use App\Services\Workplace\WorkplaceService;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Throwable;

class WorkplaceEmployeeUserController extends AdminBaseController
{
    private const ROUTE_INDEX = 'admin.workplace-employee-users.index';
    private const MESSAGE_NOT_FOUND = 'Employee not found.';

    public function __construct(
        private readonly AdminWorkplaceEmployeeUserService $service,
        private readonly WorkplaceService $workplaceService,
        private readonly AdminWorkplaceService $adminWorkplaceService,
    ) {
        $this->moduleName = 'Workplace Employee Users';
    }

    public function index(
        IndexWorkplaceEmployeeUsersRequest $request,
        WorkplaceEmployeeUsersDataTable $dataTable,
    ): RedirectResponse|SymfonyResponse|ViewContract {
        $response = null;

        try {
            if (!$request->ajax() && !$request->wantsJson()) {
                $routeUuid = trim((string) $request->route('workplaceUuid', ''));
                $queryUuid = trim((string) $request->query('workplace', $request->query('workplaceUuid', '')));
                if ($routeUuid === '' && $queryUuid !== '') {
                    return redirect()->route('admin.workplaces.employees', ['workplaceUuid' => $queryUuid]);
                }
            }

            $routeWorkplaceId = $this->service->resolveRouteWorkplaceIdForListing(
                trim((string) $request->route('workplaceUuid', '')),
            );
            $filters = $request->toListFilterDto($routeWorkplaceId);
            $dataTable->with('filters', $filters);

            if ($request->wantsJson() || $request->ajax()) {
                $response = $dataTable->ajax();
            } else {
                $scoped = $this->resolveWorkplaceScopeForIndex($request);
                if ($scoped instanceof RedirectResponse) {
                    return $scoped;
                }

                $response = $dataTable->render(
                    'admin.workplace.employee-users.index',
                    array_merge(
                        [
                            'filterWorkplaces' => $this->workplaceService->getAllActiveWorkplaces(),
                        ],
                        $scoped,
                    ),
                );
            }
        } catch (Throwable $th) {
            $response = $this->handleControllerError($th, 'admin.dashboard');
        }

        /** @var SymfonyResponse $response */
        return $response;
    }

    /**
     * @return RedirectResponse|array{
     *     initialWorkplaceFilterId:int|null,
     *     contextWorkplace:array{id:int,uuid:string,name:string}|null,
     *     contextTotalEmployees:int|null
     * }
     */
    private function resolveWorkplaceScopeForIndex(Request $request): RedirectResponse|array
    {
        $uuid = trim((string) $request->route('workplaceUuid', ''));
        if ($uuid === '') {
            $uuid = trim((string) $request->query('workplace', $request->query('workplaceUuid', '')));
        }

        if ($uuid === '') {
            return [
                'initialWorkplaceFilterId' => null,
                'contextWorkplace' => null,
                'contextTotalEmployees' => null,
            ];
        }

        $context = $this->adminWorkplaceService->getWorkplaceEmployeesContext($uuid);
        if ($context['status'] !== 'active' || $context['workplace'] === null) {
            return redirect()
                ->route(self::ROUTE_INDEX)
                ->with('error', trans('workplace.messages.workplace_not_found'));
        }

        return [
            'initialWorkplaceFilterId' => (int) $context['workplace']['id'],
            'contextWorkplace' => $context['workplace'],
            'contextTotalEmployees' => (int) $context['totalEmployees'],
        ];
    }

    public function create(): ViewContract|RedirectResponse
    {
        try {
            $workplaces = $this->workplaceService->getAllActiveWorkplaces();

            return view('admin.workplace.employee-users.create', compact('workplaces'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, self::ROUTE_INDEX);
        }
    }

    public function store(CreateWorkplaceEmployeeUserRequest $request): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $this->service->create($request->validated());
            DB::commit();

            return redirect()
                ->route(self::ROUTE_INDEX)
                ->with('success', 'Employee created successfully.');
        } catch (Throwable $th) {
            DB::rollBack();
            return $this->handleControllerError($th, self::ROUTE_INDEX);
        }
    }

    public function edit(string $rosterUuid): ViewContract|RedirectResponse
    {
        try {
            $user = $this->service->findForEdit($rosterUuid);
            if ($user === null) {
                return redirect()->route(self::ROUTE_INDEX)->with('error', self::MESSAGE_NOT_FOUND);
            }

            $workplaces = $this->workplaceService->getAllActiveWorkplaces();

            return view('admin.workplace.employee-users.edit', compact('user', 'workplaces'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, self::ROUTE_INDEX);
        }
    }

    public function update(UpdateWorkplaceEmployeeUserRequest $request, string $rosterUuid): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $updated = $this->service->update($rosterUuid, $request->validated());
            DB::commit();

            return redirect()
                ->route(self::ROUTE_INDEX)
                ->with('success', $updated ? 'Employee updated successfully.' : 'No changes applied.');
        } catch (Throwable $th) {
            DB::rollBack();
            return $this->handleControllerError($th, self::ROUTE_INDEX);
        }
    }
}
