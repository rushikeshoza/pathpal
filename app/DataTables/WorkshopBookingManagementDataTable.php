<?php declare(strict_types=1);

namespace App\DataTables;

use App\Models\Workshop;
use App\Services\AdminWorkshopService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class WorkshopBookingManagementDataTable extends DataTable
{
    /**
     * @param AdminWorkshopService $adminWorkshopService Service dependency.
     */
    public function __construct(private readonly AdminWorkshopService $adminWorkshopService)
    {
    }

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Workshop> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->editColumn('title', function (Workshop $workshop): string {
                $title = (string) ($workshop->title ?? '');
                $safeTitle = e($title);

                return '<span class="datatable-ellipsis" title="' . $safeTitle . '">' . $safeTitle . '</span>';
            })
            ->addColumn('coach_name', function (Workshop $workshop): string {
                return (string) ($workshop->coach?->coach_name ?? '-');
            })
            ->addColumn('participants_summary', function (Workshop $workshop): string {
                $participants = (int) ($workshop->participant_count ?? 0);
                $capacity = (int) ($workshop->max_capacity ?? 0);

                return $participants . ' / ' . $capacity;
            })
            ->addColumn('actions', function (Workshop $workshop): string {
                return '<a href="'
                    . route('admin.workshops.bookings', ['workshopId' => $workshop->id])
                    . '" class="btn btn-sm btn-primary">'
                    . e((string) trans('workshop.labels.view_participants'))
                    . '</a>';
            })
            ->filterColumn('coach_name', function (QueryBuilder $query, string $keyword): void {
                $query->whereHas('coach', function (QueryBuilder $coachQuery) use ($keyword): void {
                    $coachQuery->where('coach_name', 'ILIKE', "%{$keyword}%");
                });
            })
            ->rawColumns(['title', 'actions']);
    }

    /**
     * Get the query source of the datatable.
     */
    public function query(): QueryBuilder
    {
        return $this->adminWorkshopService->getBookingManagementQuery();
    }

    /**
     * Build html output.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('workshop-bookings-management-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->minifiedAjax(route('admin.workshops.bookings.index'))
            ->orderBy(0, 'desc');
    }

    /**
     * Get columns definition.
     *
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('created_at')->visible(false)->searchable(false),
            Column::make('title')
                ->title(trans('workshop.labels.title'))
                ->searchable(true)
                ->addClass('datatable-ellipsis-cell'),
            Column::computed('coach_name')->title(trans('workshop.labels.coach'))->searchable(true),
            Column::computed('participants_summary')
                ->title(trans('workshop.labels.participants'))
                ->searchable(false)
                ->orderable(false),
            Column::computed('actions')
                ->title(trans('workshop.labels.actions'))
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
