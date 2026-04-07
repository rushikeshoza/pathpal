<?php declare(strict_types=1);

namespace App\DataTables;

use App\DTO\Workplace\WorkplaceEmployeeUsersListFilterDTO;
use App\Models\Workplace;
use App\Models\WorkplaceEmployee;
use App\Services\Workplace\AdminWorkplaceEmployeeService;
use App\Services\Workplace\AdminWorkplaceEmployeeUserService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

/**
 * @property-read WorkplaceEmployeeUsersListFilterDTO|null $filters
 *     Set via {@see DataTable::with()} from the controller.
 */
class WorkplaceEmployeeUsersDataTable extends DataTable
{
    private const DEFAULT_PAGE_LENGTH = 10;

    private const ORDER_COLUMN_CREATED_AT_INDEX = 6;

    public function __construct(
        private readonly AdminWorkplaceEmployeeUserService $service,
        private readonly AdminWorkplaceEmployeeService $adminWorkplaceEmployeeService,
    ) {
    }

    /**
     * @param QueryBuilder<WorkplaceEmployee> $query
     * @return EloquentDataTable
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $dataTable = DataTables::eloquent($query);
        $this->applyFilters($dataTable);
        $this->applyOrderColumns($dataTable);
        $this->applyColumns($dataTable);

        return $dataTable->rawColumns(['employee_name', 'workplace_name', 'signup_indicator', 'actions']);
    }

    /**
     * @param EloquentDataTable $dataTable
     * @return void
     */
    private function applyFilters(EloquentDataTable $dataTable): void
    {
        $dataTable->filterColumn('email', function (QueryBuilder $builder, string $keyword): void {
            $builder->whereRaw(
                'LOWER(COALESCE(users.email, workplace_employees.email, \'\')) LIKE ?',
                ['%' . mb_strtolower($keyword, 'UTF-8') . '%'],
            );
        })
        ->filterColumn('workplace_name', function (QueryBuilder $builder, string $keyword): void {
            $builder->whereRaw(
                'LOWER(COALESCE(workplaces.name, \'\')) LIKE ?',
                ['%' . mb_strtolower($keyword, 'UTF-8') . '%'],
            );
        })
        ->filterColumn('status', function (QueryBuilder $builder, string $keyword): void {
            $builder->whereRaw(
                'LOWER(COALESCE(CAST(users.status AS TEXT), \'\')) LIKE ?',
                ['%' . mb_strtolower($keyword, 'UTF-8') . '%'],
            );
        })
        ->filterColumn('employee_name', function (QueryBuilder $builder, string $keyword): void {
            $builder->whereRaw(
                'LOWER(CONCAT(users.first_name, \' \', users.last_name)) LIKE ?',
                ['%' . mb_strtolower($keyword, 'UTF-8') . '%'],
            );
        });
    }

    /**
     * @param EloquentDataTable $dataTable
     * @return void
     */
    private function applyOrderColumns(EloquentDataTable $dataTable): void
    {
        $dataTable->orderColumn('workplace_name', 'workplaces.name $1')
            ->orderColumn('created_at', 'workplace_employees.created_at $1');
    }

    /**
     * @param EloquentDataTable $dataTable
     * @return void
     */
    private function applyColumns(EloquentDataTable $dataTable): void
    {
        $dataTable->addColumn('employee_name', function (WorkplaceEmployee $row): string {
            return $this->formatEmployeeNameColumn($row);
        })
        ->addColumn('subscription_details', function (WorkplaceEmployee $row): string {
            return $this->adminWorkplaceEmployeeService->formatWorkplaceSubscriptionSummary(
                $this->workplaceStubFromRow($row),
            );
        })
        ->addColumn('signup_indicator', function (WorkplaceEmployee $row): string {
            $uuid = trim((string) ($row->getAttribute('uuid') ?? ''));

            return $uuid !== '' ? $this->signupIndicatorCell() : '';
        })
        ->editColumn('workplace_name', function (WorkplaceEmployee $row): string {
            return $this->formatWorkplaceNameColumn($row);
        })
        ->editColumn('status', function (WorkplaceEmployee $row): string {
            return $this->formatStatusColumn($row);
        })
        ->addColumn('actions', function (WorkplaceEmployee $row): string {
            return $this->renderActionsColumn($row);
        });
    }

    /**
     * @param WorkplaceEmployee $row
     * @return string
     */
    private function formatEmployeeNameColumn(WorkplaceEmployee $row): string
    {
        $first = trim((string) ($row->getAttribute('first_name') ?? ''));
        $last = trim((string) ($row->getAttribute('last_name') ?? ''));
        $full = trim($first . ' ' . $last);
        if ($full === '') {
            return '-';
        }

        $safe = e($full);

        return '<span class="datatable-ellipsis" title="' . $safe . '">' . $safe . '</span>';
    }

    /**
     * @param WorkplaceEmployee $row
     * @return string
     */
    private function formatWorkplaceNameColumn(WorkplaceEmployee $row): string
    {
        $name = trim((string) ($row->getAttribute('workplace_name') ?? ''));
        if ($name === '') {
            return '-';
        }

        $safe = e($name);

        return '<span class="datatable-ellipsis" title="' . $safe . '">' . $safe . '</span>';
    }

    /**
     * @param WorkplaceEmployee $row
     * @return string
     */
    private function formatStatusColumn(WorkplaceEmployee $row): string
    {
        $status = strtoupper(trim((string) ($row->getAttribute('status') ?? '')));
        $label = $status;

        if ($status === 'SUSPENDED') {
            $label = 'BLOCKED';
        }

        return $label !== '' ? ucfirst(strtolower($label)) : '-';
    }

    /**
     * @param WorkplaceEmployee $row
     * @return string
     */
    private function renderActionsColumn(WorkplaceEmployee $row): string
    {
        return view('admin.workplace.employee-users.actions')
            ->with('userUuid', (string) ($row->getAttribute('uuid') ?? ''))
            ->with('rosterUuid', (string) ($row->getAttribute('roster_uuid') ?? ''))
            ->with('currentWorkplaceId', (int) ($row->getAttribute('workplace_id') ?? 0))
            ->with('status', (string) ($row->getAttribute('status') ?? ''))
            ->render();
    }

    /**
     * @return QueryBuilder<WorkplaceEmployee>
     */
    public function query(): QueryBuilder
    {
        $filters = $this->filters;
        if (! $filters instanceof WorkplaceEmployeeUsersListFilterDTO) {
            $filters = new WorkplaceEmployeeUsersListFilterDTO(null, null);
        }

        return $this->service->listingQuery($filters);
    }

    /**
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        $builder = $this->builder()
            ->setTableId('workplace-employee-users-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->orderBy(self::ORDER_COLUMN_CREATED_AT_INDEX, 'desc')
            ->parameters(['pageLength' => self::DEFAULT_PAGE_LENGTH]);

        $scopedAjaxUrl = $this->scopedEmployeeUsersIndexAjaxUrl();
        if ($scopedAjaxUrl === null) {
            return $builder->minifiedAjax();
        }

        return $builder->minifiedAjax($scopedAjaxUrl);
    }

    /**
     * @return string|null Full URL for DataTables AJAX when the list is scoped to a workplace.
     */
    private function scopedEmployeeUsersIndexAjaxUrl(): ?string
    {
        $fromRoute = trim((string) request()->route('workplaceUuid', ''));
        if ($fromRoute !== '') {
            return route('admin.workplaces.employees', ['workplaceUuid' => $fromRoute]);
        }

        $fromQuery = trim((string) request()->query(
            'workplace',
            request()->query('workplaceUuid', ''),
        ));

        return $fromQuery !== ''
            ? route('admin.workplaces.employees', ['workplaceUuid' => $fromQuery])
            : null;
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::computed('employee_name')
                ->title(trans('workplace.employee_fields.name'))
                ->searchable(true)
                ->addClass('datatable-ellipsis-cell'),
            Column::make('email')
                ->title(trans('workplace.employee_fields.email'))
                ->searchable(true),
            Column::make('workplace_name')
                ->title(trans('workplace.fields.name'))
                ->searchable(true)
                ->addClass('datatable-ellipsis-cell'),
            Column::computed('subscription_details')
                ->title(trans('workplace.employee_fields.subscription_details'))
                ->searchable(false)
                ->orderable(false),
            Column::computed('signup_indicator')
                ->title(trans('workplace.employee_fields.signup_status'))
                ->searchable(false)
                ->orderable(false),
            Column::make('status')
                ->title(trans('workplace.employee_fields.status'))
                ->searchable(true),
            Column::make('created_at')
                ->title(trans('workplace.employee_fields.added_at'))
                ->searchable(false),
            Column::computed('actions')
                ->title(trans('common.actions'))
                ->orderable(false)
                ->searchable(false),
        ];
    }

    /**
     * @param WorkplaceEmployee $row Roster row with joined workplace subscription attributes.
     * @return Workplace
     */
    private function workplaceStubFromRow(WorkplaceEmployee $row): Workplace
    {
        return new Workplace([
            'subscription_plan' => $row->getAttribute('workplace_subscription_plan'),
            'subscription_start' => $row->getAttribute('workplace_subscription_start'),
            'subscription_end' => $row->getAttribute('workplace_subscription_end'),
        ]);
    }

    /**
     * @return string
     */
    private function signupIndicatorCell(): string
    {
        $title = e(trans('workplace.employee_fields.signed_up_title'));

        return '<span class="badge bg-success ms-1" title="' . $title . '">✓</span>';
    }
}
