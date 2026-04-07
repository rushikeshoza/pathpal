<?php declare(strict_types=1);

// app/Http/Controllers/Admin/ReportedUserController.php

namespace App\Http\Controllers\Admin;

use App\Contracts\IAdminUserReportService;
use App\DataTables\UserReportDataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

final class ReportedUserController extends AdminBaseController
{
    public function __construct(
        private readonly UserReportDataTable $dataTable,
        private readonly IAdminUserReportService $service,
    ) {
    }

    public function index(): mixed
    {
        return $this->dataTable->render('admin.reported-user.index');
    }

    public function view(string $reportUuid): View|RedirectResponse
    {
        $report = $this->service->findReportByUuid($reportUuid);
        if (! $report) {
            return Redirect::route('admin.reported-users.index')
                ->with('error', trans('common.record_not_found'));
        }

        return view('admin.reported-user.view', compact('report'));
    }
}

