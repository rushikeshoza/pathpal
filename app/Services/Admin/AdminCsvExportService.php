<?php declare(strict_types=1);

// app/Services/Admin/AdminCsvExportService.php

namespace App\Services\Admin;

use App\Contracts\IAdminCsvExportService;
use Illuminate\Http\RedirectResponse;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

final class AdminCsvExportService implements IAdminCsvExportService
{
    /**
     * @inheritDoc
     */
    public function downloadCsv(FromQuery $export, string $filenamePrefix): BinaryFileResponse|RedirectResponse
    {
        try {
            $filename = $filenamePrefix . '_' . now()->format('Y-m-d_H-i-s') . '.csv';

            return Excel::download($export, $filename, ExcelFormat::CSV);
        } catch (Throwable $th) {
            app('logging')->logErr($th);

            return redirect()->back()->withErrors(['errors' => trans('common.export_failed')]);
        }
    }
}
