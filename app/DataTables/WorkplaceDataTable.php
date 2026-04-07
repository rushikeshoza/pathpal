<?php declare(strict_types=1);

namespace App\DataTables;

use App\Models\Workplace;
use App\Services\Workplace\AdminWorkplaceService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class WorkplaceDataTable extends DataTable
{

    private const DEFAULT_ORDER_COLUMN_INDEX = 6;

    /**
     * @param AdminWorkplaceService $adminWorkplaceService Workplace listing service.
     */
    public function __construct(private readonly AdminWorkplaceService $adminWorkplaceService)
    {
    }

    /**
     * Build datatable response.
     */
    public function dataTable(QueryBuilder $query): DataTableAbstract
    {
        return DataTables::eloquent($query)
            ->editColumn('name', function (Workplace $workplace): string {
                $name = (string) ($workplace->name ?? '');
                $safeName = e($name);

                return '<span class="datatable-ellipsis" title="' . $safeName . '">' . $safeName . '</span>';
            })
            ->editColumn('address', function (Workplace $workplace): string {
                $address = trim((string) $workplace->address);
                if ($address === '') {
                    return '-';
                }

                $safeAddress = e($address);

                return '<span class="datatable-ellipsis" title="' . $safeAddress . '">' . $safeAddress . '</span>';
            })
            ->editColumn('subscription_plan', function (Workplace $workplace): string {
                return trim((string) $workplace->subscription_plan) !== ''
                    ? (string) $workplace->subscription_plan
                    : '-';
            })
            ->editColumn('subscription_start', function (Workplace $workplace): string {
                return $workplace->subscription_start !== null
                    ? (string) $workplace->subscription_start
                    : '-';
            })
            ->editColumn('subscription_end', function (Workplace $workplace): string {
                return $workplace->subscription_end !== null
                    ? (string) $workplace->subscription_end
                    : '-';
            })
            ->editColumn('total_employees', function (Workplace $workplace): int {
                return (int) ($workplace->total_employees ?? 0);
            })
            ->addColumn('actions', function (Workplace $workplace): string {
                return view('admin.workplace.actions')
                    ->with('workplaceUuid', (string) $workplace->uuid)
                    ->with('workplaceId', (int) $workplace->id)
                    ->render();
            })
            ->rawColumns(['name', 'address', 'actions']);
    }

    /**
     * Build data source query.
     */
    public function query(): QueryBuilder
    {
        return $this->adminWorkplaceService->getWorkplacesListingQuery();
    }

    /**
     * Build HTML datatable definition.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('workplace-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->minifiedAjax()
            ->orderBy(self::DEFAULT_ORDER_COLUMN_INDEX, 'desc')
            ->parameters([
                'pageLength' => 10,
            ]);
    }

    /**
     * Get datatable column definitions.
     *
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('name')
                ->title(trans('workplace.fields.name'))
                ->searchable(true)
                ->addClass('datatable-ellipsis-cell'),
            Column::make('address')
                ->title(trans('workplace.fields.address'))
                ->searchable(true)
                ->addClass('datatable-ellipsis-cell'),
            Column::make('subscription_plan')->title(trans('workplace.fields.subscription_tier'))->searchable(true),
            Column::make('subscription_start')->title(trans('workplace.fields.subscription_start'))->searchable(false),
            Column::make('subscription_end')->title(trans('workplace.fields.subscription_end'))->searchable(false),
            Column::make('total_employees')->title(trans('workplace.fields.total_employees'))->searchable(false),
            Column::make('created_at')->title(trans('workplace.fields.created_at'))->searchable(false),
            Column::computed('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}
