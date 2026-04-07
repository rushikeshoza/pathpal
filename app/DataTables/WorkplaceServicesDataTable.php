<?php declare(strict_types=1);

namespace App\DataTables;

use App\Models\WorkplaceService;
use App\Services\Workplace\AdminWorkplaceServicesService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Carbon;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class WorkplaceServicesDataTable extends DataTable
{
    /**
     * @param AdminWorkplaceServicesService $adminWorkplaceServicesService
     */
    public function __construct(private readonly AdminWorkplaceServicesService $adminWorkplaceServicesService)
    {
    }

    /**
     * @param QueryBuilder $query
     * @return DataTableAbstract
     */
    public function dataTable(QueryBuilder $query): DataTableAbstract
    {
        return DataTables::eloquent($query)
            ->editColumn('title', function (WorkplaceService $service): string {
                $title = (string) ($service->title ?? '');
                $safeTitle = e($title);

                return '<span class="datatable-ellipsis" title="' . $safeTitle . '">' . $safeTitle . '</span>';
            })
            ->editColumn('service_type', function (WorkplaceService $service): string {
                $type = strtoupper((string) $service->service_type);

                return trim($type) !== '' ? $type : '-';
            })
            ->editColumn('created_at', function (WorkplaceService $service): string {
                if ($service->created_at === null) {
                    return '-';
                }

                $value = $service->created_at instanceof Carbon
                    ? $service->created_at->format('Y-m-d H:i')
                    : (string) $service->created_at;

                return trim($value) !== '' ? $value : '-';
            })
            ->addColumn('actions', function (WorkplaceService $service): string {
                return view('admin.workplace.services.actions')
                    ->with('workplaceUuid', (string) request()->route('workplaceUuid', ''))
                    ->with('serviceUuid', (string) $service->uuid)
                    ->with('serviceType', (string) $service->service_type)
                    ->render();
            })
            ->rawColumns(['title', 'actions']);
    }

    /**
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        $workplaceUuid = (string) request()->route('workplaceUuid', '');
        if (trim($workplaceUuid) === '') {
            return WorkplaceService::query()->whereKey(0);
        }

        return $this->adminWorkplaceServicesService->getWorkplaceServicesListingQuery($workplaceUuid);
    }

    /**
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        $workplaceUuid = (string) request()->route('workplaceUuid', '');

        return $this->builder()
            ->setTableId('workplace-services-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->minifiedAjax(route('admin.workplaces.my-services.index', ['workplaceUuid' => $workplaceUuid]))
            ->orderBy(2, 'desc')
            ->parameters([
                'pageLength' => 10,
            ]);
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('title')->title('Title')->searchable(true)->addClass('datatable-ellipsis-cell'),
            Column::make('service_type')->title('Type')->searchable(true),
            Column::make('created_at')->title('Created')->searchable(false),
            Column::computed('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}

