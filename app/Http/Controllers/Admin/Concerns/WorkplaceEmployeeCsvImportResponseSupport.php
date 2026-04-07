<?php declare(strict_types=1);

// app/Http/Controllers/Admin/Concerns/WorkplaceEmployeeCsvImportResponseSupport.php

namespace App\Http\Controllers\Admin\Concerns;

use App\Http\Requests\Workplace\ImportWorkplaceEmployeesCsvRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

/**
 * HTTP responses for admin workplace roster CSV import (form + AJAX).
 */
trait WorkplaceEmployeeCsvImportResponseSupport
{
    /**
     * @param ImportWorkplaceEmployeesCsvRequest $request
     * @param string                             $workplaceUuid
     * @param array<string, mixed>               $result
     * @return RedirectResponse|JsonResponse
     */
    private function respondImportEmployeesStore(
        ImportWorkplaceEmployeesCsvRequest $request,
        string $workplaceUuid,
        array $result,
    ): RedirectResponse|JsonResponse {
        if (($result['success'] ?? false) !== true) {
            return $this->respondImportStartFailure($request, (string) ($result['error'] ?? 'unknown'));
        }

        $reportUuid = (string) $result['report_uuid'];
        if ($request->ajax() || $request->wantsJson()) {
            return $this->jsonImportQueued($workplaceUuid, $reportUuid);
        }

        return redirect()
            ->route('admin.workplaces.employees.import.result', [
                'workplaceUuid' => $workplaceUuid,
                'reportUuid' => $reportUuid,
            ])
            ->with('success', trans('workplace.csv_import.messages.import_progress_email_notice'));
    }

    /**
     * @param ImportWorkplaceEmployeesCsvRequest $request
     * @param string                             $errorKey
     * @return RedirectResponse|JsonResponse
     */
    private function respondImportStartFailure(
        ImportWorkplaceEmployeesCsvRequest $request,
        string $errorKey,
    ): RedirectResponse|JsonResponse {
        if ($request->ajax() || $request->wantsJson()) {
            return match ($errorKey) {
                'workplace_not_found' => response()->json(
                    ['message' => trans('workplace.messages.workplace_not_found')],
                    Response::HTTP_NOT_FOUND,
                ),
                'upload_failed' => response()->json(
                    ['message' => trans('workplace.csv_import.messages.store_failed')],
                    Response::HTTP_UNPROCESSABLE_ENTITY,
                ),
                default => response()->json(
                    ['message' => trans('common.something_wrong')],
                    Response::HTTP_INTERNAL_SERVER_ERROR,
                ),
            };
        }

        return match ($errorKey) {
            'workplace_not_found' => redirect()
                ->route('admin.workplaces.index')
                ->with('error', trans('workplace.messages.workplace_not_found')),
            'upload_failed' => redirect()
                ->back()
                ->with('error', trans('workplace.csv_import.messages.store_failed'))
                ->withInput(),
            default => redirect()
                ->back()
                ->with('error', trans('common.something_wrong'))
                ->withInput(),
        };
    }

    /**
     * @param ImportWorkplaceEmployeesCsvRequest $request
     * @return RedirectResponse|JsonResponse
     */
    private function unauthenticatedAdminImportResponse(
        ImportWorkplaceEmployeesCsvRequest $request,
    ): RedirectResponse|JsonResponse {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED);
        }

        return redirect()->route('admin.loginView');
    }

    /**
     * @param string $workplaceUuid
     * @param string $reportUuid
     * @return JsonResponse
     */
    private function jsonImportQueued(string $workplaceUuid, string $reportUuid): JsonResponse
    {
        return response()->json([
            'report_uuid' => $reportUuid,
            'progress_notice' => trans('workplace.csv_import.messages.import_progress_email_notice'),
            'status_url' => route('admin.workplaces.employees.import.status', [
                'workplaceUuid' => $workplaceUuid,
                'reportUuid' => $reportUuid,
            ]),
        ], Response::HTTP_CREATED);
    }
}
