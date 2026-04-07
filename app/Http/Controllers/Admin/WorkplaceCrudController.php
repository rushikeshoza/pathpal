<?php declare(strict_types=1);

// app/Http/Controllers/Admin/WorkplaceCrudController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\WorkplaceControllerResponseSupport;
use App\Http\Requests\Workplace\WorkplaceRequest;
use App\Services\Workplace\AdminWorkplaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

/**
 * Create, read (form), and update flows for admin workplaces.
 */
class WorkplaceCrudController extends AdminBaseController
{
    use WorkplaceControllerResponseSupport;

    /**
     * @param AdminWorkplaceService $adminWorkplaceService Workplace persistence.
     */
    public function __construct(
        private readonly AdminWorkplaceService $adminWorkplaceService,
    ) {
        $this->moduleName = trans('workplace.module_name');
    }

    /**
     * Display workplace creation form.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            return view('admin.workplace.create');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, 'admin.workplaces.index');
        }
    }

    /**
     * Store newly created workplace.
     *
     * @param WorkplaceRequest $request
     * @return RedirectResponse
     */
    public function store(WorkplaceRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $createdBy = (int) (auth('admin')->id() ?? 0);
            $address = $validated['address'] ?? null;

            $this->adminWorkplaceService->createWorkplace(
                $validated['name'],
                $address,
                $createdBy,
            );

            return redirect()
                ->route('admin.workplaces.index')
                ->with(
                    'success',
                    trans('common.create_successfully', ['module' => $this->moduleName]),
                );
        } catch (Throwable $th) {
            app('logging')->logErr($th);

            return $this->handleControllerError($th, 'admin.workplaces.index');
        }
    }

    /**
     * Show edit form for an active workplace.
     *
     * @param string $workplaceUuid
     * @return View|RedirectResponse
     */
    public function edit(string $workplaceUuid): View|RedirectResponse
    {
        $workplaceId = $this->adminWorkplaceService->getWorkplaceIdByUuidIncludingTrashed($workplaceUuid);
        if ($workplaceId === null) {
            return $this->redirectBackWithError($this->workplaceEditErrorMessage('not_found'));
        }

        $result = $this->adminWorkplaceService->getWorkplaceForEdit($workplaceId);

        if ($result['status'] !== 'active') {
            return $this->redirectBackWithError(
                $this->workplaceEditErrorMessage((string) $result['status']),
            );
        }

        return view('admin.workplace.edit', [
            'workplace' => $result['workplace'],
        ]);
    }

    /**
     * Update workplace details.
     *
     * @param WorkplaceRequest $request
     * @param string           $workplaceUuid
     * @return RedirectResponse
     */
    public function update(WorkplaceRequest $request, string $workplaceUuid): RedirectResponse
    {
        $response = null;

        try {
            $validated = $request->validated();

            $workplaceId = $this->adminWorkplaceService->getWorkplaceIdByUuidIncludingTrashed($workplaceUuid);
            if ($workplaceId === null) {
                $response = $this->redirectBackWithError($this->workplaceEditErrorMessage('not_found'));
            } else {
                $result = $this->adminWorkplaceService->updateWorkplaceDetails(
                    $workplaceId,
                    $validated['name'],
                    $validated['address'] ?? null,
                );

                if ($result['status'] !== 'updated') {
                    $response = $this->redirectBackWithError(
                        $this->workplaceEditErrorMessage((string) $result['status']),
                    );
                } else {
                    $response = redirect()
                        ->route('admin.workplaces.index')
                        ->with(
                            'success',
                            trans('common.update_successfully', ['module' => $this->moduleName]),
                        );
                }
            }
        } catch (Throwable $th) {
            app('logging')->logErr($th);

            $response = $this->redirectBackWithError(trans('workplace.messages.workplace_update_failed'));
        }

        /** @var RedirectResponse $response */
        return $response;
    }
}
