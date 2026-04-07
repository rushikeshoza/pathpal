<?php declare(strict_types=1);

// app/Contracts/IAdminCsvExportService.php

namespace App\Contracts;

use Illuminate\Http\RedirectResponse;
use Maatwebsite\Excel\Concerns\FromQuery;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

interface IAdminCsvExportService
{
    /**
     * @param FromQuery $export
     * @param string    $filenamePrefix
     * @return BinaryFileResponse|RedirectResponse
     */
    public function downloadCsv(FromQuery $export, string $filenamePrefix): BinaryFileResponse|RedirectResponse;
}
