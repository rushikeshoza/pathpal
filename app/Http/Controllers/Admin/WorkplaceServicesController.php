<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Contracts\WorkplaceServicesServiceInterface;
use App\DataTables\WorkplaceServicesDataTable;
use App\Enums\WorkplaceServiceTypeEnum;
use App\Http\Requests\Workplace\WorkplaceServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class WorkplaceServicesController extends AdminBaseController
{
    private const ROUTE_WORKPLACES_INDEX = 'admin.workplaces.index';

    /**
     * @param WorkplaceServicesServiceInterface $workplaceServicesService
     */
    public function __construct(private readonly WorkplaceServicesServiceInterface $workplaceServicesService)
    {
        $this->moduleName = trans('workplace.module_name');
    }

    /**
     * List services for a workplace.
     *
     * @param WorkplaceServicesDataTable $dataTable
     * @param string $workplaceUuid
     * @return SymfonyResponse|ViewContract
     */
    public function index(WorkplaceServicesDataTable $dataTable, string $workplaceUuid): SymfonyResponse|ViewContract
    {
        $response = null;

        try {
            if (request()->wantsJson() || request()->ajax()) {
                $response = $dataTable->ajax();
            } else {
                $context = $this->workplaceServicesService->getAdminListing($workplaceUuid);
                if ($context['status'] !== 'active' || $context['workplace'] === null) {
                    $response = redirect()
                        ->route(self::ROUTE_WORKPLACES_INDEX)
                        ->with('error', trans('workplace.messages.workplace_not_found'));
                } else {
                    $response = $dataTable->render('admin.workplace.services.index', [
                        'workplace' => $context['workplace'],
                    ]);
                }
            }
        } catch (Throwable $th) {
            $response = $this->handleControllerError($th, self::ROUTE_WORKPLACES_INDEX);
        }

        /** @var SymfonyResponse $response */
        return $response;
    }

    /**
     * Create form.
     *
     * @param string $workplaceUuid
     * @return View|RedirectResponse
     */
    public function create(string $workplaceUuid): View|RedirectResponse
    {
        $context = $this->workplaceServicesService->getAdminCreateContext($workplaceUuid);
        if ($context['status'] !== 'active' || $context['workplace'] === null) {
            return redirect()
                ->route(self::ROUTE_WORKPLACES_INDEX)
                ->with('error', trans('workplace.messages.workplace_not_found'));
        }

        return view('admin.workplace.services.create', [
            'workplace' => $context['workplace'],
            'types' => WorkplaceServiceTypeEnum::values(),
        ]);
    }

    /**
     * Store service.
     *
     * @param WorkplaceServiceRequest $request
     * @param string $workplaceUuid
     * @return RedirectResponse
     */
    public function store(WorkplaceServiceRequest $request, string $workplaceUuid): RedirectResponse
    {
        try {
            $adminId = (int) (auth('admin')->id() ?? 0);
            $validated = $request->validated();
            $csv = $request->file('csv_file');

            $result = $this->workplaceServicesService->createService($workplaceUuid, $validated, $csv, $adminId);
            if ($result['status'] !== 'created') {
                return $this->redirectBackWithError($this->serviceErrorMessage($result['status']));
            }

            return redirect()
                ->route('admin.workplaces.my-services.index', ['workplaceUuid' => $workplaceUuid])
                ->with('success', trans('workplace.services.messages.created'));
        } catch (Throwable $th) {
            app('logging')->logErr($th);

            return $this->redirectBackWithError(trans('workplace.services.messages.create_failed'));
        }
    }

    /**
     * Edit form.
     *
     * @param string $workplaceUuid
     * @param string $serviceUuid
     * @return View|RedirectResponse
     */
    public function edit(string $workplaceUuid, string $serviceUuid): View|RedirectResponse
    {
        $context = $this->workplaceServicesService->getAdminEditContext($workplaceUuid, $serviceUuid);
        if ($context['status'] !== 'active' || $context['workplace'] === null || $context['service'] === null) {
            return redirect()
                ->route('admin.workplaces.my-services.index', ['workplaceUuid' => $workplaceUuid])
                ->with('error', trans('workplace.services.messages.not_found'));
        }

        return view('admin.workplace.services.edit', [
            'workplace' => $context['workplace'],
            'service' => $context['service'],
            'types' => WorkplaceServiceTypeEnum::values(),
        ]);
    }

    /**
     * Update service.
     *
     * @param WorkplaceServiceRequest $request
     * @param string $workplaceUuid
     * @param string $serviceUuid
     * @return RedirectResponse
     */
    public function update(
        WorkplaceServiceRequest $request,
        string $workplaceUuid,
        string $serviceUuid
    ): RedirectResponse
    {
        try {
            $adminId = (int) (auth('admin')->id() ?? 0);
            $validated = $request->validated();
            $csv = $request->file('csv_file');

            $result = $this->workplaceServicesService
                ->updateService($workplaceUuid, $serviceUuid, $validated, $csv, $adminId);
            if ($result['status'] !== 'updated') {
                return $this->redirectBackWithError($this->serviceErrorMessage($result['status']));
            }

            return redirect()
                ->route('admin.workplaces.my-services.index', ['workplaceUuid' => $workplaceUuid])
                ->with('success', trans('workplace.services.messages.updated'));
        } catch (Throwable $th) {
            app('logging')->logErr($th);

            return $this->redirectBackWithError(trans('workplace.services.messages.update_failed'));
        }
    }

    /**
     * Delete service.
     *
     * @param string $workplaceUuid
     * @param string $serviceUuid
     * @return RedirectResponse
     */
    public function destroy(string $workplaceUuid, string $serviceUuid): RedirectResponse
    {
        try {
            $adminId = (int) (auth('admin')->id() ?? 0);
            $result = $this->workplaceServicesService->deleteService($workplaceUuid, $serviceUuid, $adminId);

            if ($result['status'] !== 'deleted') {
                return redirect()
                    ->route('admin.workplaces.my-services.index', ['workplaceUuid' => $workplaceUuid])
                    ->with('error', trans('workplace.services.messages.delete_failed'));
            }

            return redirect()
                ->route('admin.workplaces.my-services.index', ['workplaceUuid' => $workplaceUuid])
                ->with('success', trans('workplace.services.messages.deleted'));
        } catch (Throwable $th) {
            app('logging')->logErr($th);

            return redirect()
                ->route('admin.workplaces.my-services.index', ['workplaceUuid' => $workplaceUuid])
                ->with('error', trans('workplace.services.messages.delete_failed'));
        }
    }

    /**
     * Download CSV (streams via app; S3 object is private).
     *
     * @param string $workplaceUuid
     * @param string $serviceUuid
     * @return StreamedResponse|RedirectResponse
     */
    public function download(string $workplaceUuid, string $serviceUuid): StreamedResponse|RedirectResponse
    {
        $response = $this->workplaceServicesService->downloadCsv($workplaceUuid, $serviceUuid);
        if ($response === null) {
            return redirect()
                ->route('admin.workplaces.my-services.index', ['workplaceUuid' => $workplaceUuid])
                ->with('error', trans('workplace.services.messages.download_failed'));
        }

        return $response;
    }

    /**
     * @param string $status
     * @return string
     */
    private function serviceErrorMessage(string $status): string
    {
        return match ($status) {
            'duplicate_title' => (string) trans('workplace.services.messages.duplicate_title'),
            's3_not_configured' => (string) trans('workplace.services.messages.s3_not_configured'),
            'csv_required' => (string) trans('workplace.services.messages.csv_required'),
            'upload_failed' => (string) trans('workplace.services.messages.upload_failed'),
            default => (string) trans('workplace.services.messages.save_failed'),
        };
    }
}

