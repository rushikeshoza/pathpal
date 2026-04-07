<?php declare(strict_types=1);

// app/Http/Controllers/Admin/MoodHistoryController.php

namespace App\Http\Controllers\Admin;

use App\Contracts\IAdminCsvExportService;
use App\Contracts\IMoodHistoryService;
use App\DataTables\MoodHistoryDataTable;
use App\Enums\MoodEnum;
use App\Exports\MoodHistoryExport;
use App\Support\Admin\MoodHistoryListFilters;
use Illuminate\Http\Request;
use Throwable;

final class MoodHistoryController extends AdminBaseController
{
    public function __construct(
        private readonly IMoodHistoryService $service,
        private readonly IAdminCsvExportService $csvExportService,
    ) {
    }

    /**
     * @param MoodHistoryDataTable $dataTable
     * @return mixed
     */
    public function index(Request $request, MoodHistoryDataTable $dataTable): mixed
    {
        try {
            $filters = MoodHistoryListFilters::fromRequest($request);
            $workplaces = $this->service->workplaceOptionsForMoodHistory($filters);
            $moods = MoodEnum::cases();

            return $dataTable->render(
                $this->adminViewPrefix . 'mood-history.index',
                compact('workplaces', 'moods')
            );
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'dashboard');
        }
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function export(Request $request): mixed
    {
        $filters = MoodHistoryListFilters::fromRequest($request);

        return $this->csvExportService->downloadCsv(
            new MoodHistoryExport($filters, $this->service),
            'mood_history'
        );
    }
}

