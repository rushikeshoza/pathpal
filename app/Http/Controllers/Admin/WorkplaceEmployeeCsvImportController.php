<?php declare(strict_types=1);

// app/Http/Controllers/Admin/WorkplaceEmployeeCsvImportController.php

namespace App\Http\Controllers\Admin;

use App\Contracts\WorkplaceEmployeeCsvImportService;
use App\Http\Controllers\Admin\Concerns\WorkplaceEmployeeCsvImportResponseSupport;
use App\Http\Requests\Workplace\ImportWorkplaceEmployeesCsvRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Admin HTTP actions for bulk CSV import of workplace roster employees.
 */
class WorkplaceEmployeeCsvImportController extends AdminBaseController
{
    use WorkplaceEmployeeCsvImportResponseSupport;

    /**
     * @param WorkplaceEmployeeCsvImportService $workplaceEmployeeCsvImportService Import orchestration.
     */
    public function __construct(
        private readonly WorkplaceEmployeeCsvImportService $workplaceEmployeeCsvImportService,
    ) {
        $this->moduleName = trans('workplace.module_name');
    }

    /**
     * CSV import form for a workplace roster.
     *
     * @param string $workplaceUuid
     * @return View|RedirectResponse
     */
    public function importEmployeesForm(string $workplaceUuid): View|RedirectResponse
    {
        $ctx = $this->workplaceEmployeeCsvImportService->resolveImportPageContext($workplaceUuid);
        if ($ctx === null) {
            return redirect()
                ->route('admin.workplaces.index')
                ->with('error', trans('workplace.messages.workplace_not_found'));
        }

        return view('admin.workplace.employees-import', $ctx);
    }

    /**
     * Accept CSV upload and queue import job.
     *
     * @param ImportWorkplaceEmployeesCsvRequest $request
     * @param string                             $workplaceUuid
     * @return RedirectResponse|JsonResponse
     */
    public function importEmployeesStore(
        ImportWorkplaceEmployeesCsvRequest $request,
        string $workplaceUuid,
    ): RedirectResponse|JsonResponse {
        $adminId = (int) (auth('admin')->id() ?? 0);
        if ($adminId === 0) {
            return $this->unauthenticatedAdminImportResponse($request);
        }

        /** @var UploadedFile $csvFile */
        $csvFile = $request->validated('csv_file');
        $result = $this->workplaceEmployeeCsvImportService->startQueuedImportFromUpload(
            $csvFile,
            $workplaceUuid,
            $adminId,
        );

        return $this->respondImportEmployeesStore($request, $workplaceUuid, $result);
    }

    /**
     * JSON status for a CSV import report (polling).
     *
     * @param string $workplaceUuid
     * @param string $reportUuid
     * @return JsonResponse
     */
    public function importEmployeesImportStatus(string $workplaceUuid, string $reportUuid): JsonResponse
    {
        [$httpStatus, $payload] = $this->resolveImportStatusHttpPayload($workplaceUuid, $reportUuid);

        return response()->json($payload, $httpStatus);
    }

    /**
     * Show import result (polls while pending).
     *
     * @param string $workplaceUuid
     * @param string $reportUuid
     * @return View|RedirectResponse
     */
    public function importEmployeesResult(string $workplaceUuid, string $reportUuid): View|RedirectResponse
    {
        return $this->buildImportEmployeesResultResponse($workplaceUuid, $reportUuid);
    }

    /**
     * Download sample CSV template for employee import.
     *
     * @param string $workplaceUuid
     * @return StreamedResponse|RedirectResponse
     */
    public function downloadEmployeesImportSample(string $workplaceUuid): StreamedResponse|RedirectResponse
    {
        $adminId = (int) (auth('admin')->id() ?? 0);
        if ($adminId === 0) {
            return redirect()->route('admin.loginView');
        }

        return $this->workplaceEmployeeCsvImportService->sampleCsvResponse($workplaceUuid);
    }

    /**
     * @param string $workplaceUuid
     * @param string $reportUuid
     * @return array{0:int,1:array<string, mixed>}
     */
    private function resolveImportStatusHttpPayload(string $workplaceUuid, string $reportUuid): array
    {
        unset($workplaceUuid);

        $adminId = (int) (auth('admin')->id() ?? 0);
        $httpStatus = Response::HTTP_UNAUTHORIZED;
        $payload = ['message' => 'Unauthorized'];

        if ($adminId !== 0) {
            $report = $this->workplaceEmployeeCsvImportService->getReport($reportUuid);
            if ($report === null) {
                $httpStatus = Response::HTTP_NOT_FOUND;
                $payload = ['message' => trans('workplace.csv_import.messages.report_expired')];
            } elseif ($report->adminUserId !== $adminId) {
                $httpStatus = Response::HTTP_FORBIDDEN;
                $payload = ['message' => 'Forbidden'];
            } else {
                $httpStatus = Response::HTTP_OK;
                $payload = $report->toApiArray();
            }
        }

        return [$httpStatus, $payload];
    }

    /**
     * @param string $workplaceUuid
     * @param string $reportUuid
     * @return View|RedirectResponse
     */
    private function buildImportEmployeesResultResponse(
        string $workplaceUuid,
        string $reportUuid,
    ): View|RedirectResponse {
        $adminId = (int) (auth('admin')->id() ?? 0);
        $response = null;

        if ($adminId === 0) {
            $response = redirect()->route('admin.loginView');
        } else {
            $report = $this->workplaceEmployeeCsvImportService->getReport($reportUuid);
            if ($report === null) {
                $response = redirect()
                    ->route('admin.workplaces.employees', ['workplaceUuid' => $workplaceUuid])
                    ->with('error', trans('workplace.csv_import.messages.report_expired'));
            } elseif ($report->adminUserId !== $adminId) {
                abort(Response::HTTP_FORBIDDEN);
            } else {
                $ctx = $this->workplaceEmployeeCsvImportService->resolveImportPageContext($workplaceUuid);
                if ($ctx === null) {
                    $response = redirect()
                        ->route('admin.workplaces.index')
                        ->with('error', trans('workplace.messages.workplace_not_found'));
                } else {
                    $response = view('admin.workplace.employees-import-result', [
                        'workplace' => $ctx['workplace'],
                        'report' => $report,
                    ]);
                }
            }
        }

        return $response;
    }
}
