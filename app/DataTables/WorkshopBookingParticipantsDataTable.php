<?php declare(strict_types=1);

namespace App\DataTables;

use App\Services\AdminWorkshopService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class WorkshopBookingParticipantsDataTable extends DataTable
{
    /**
     * @param AdminWorkshopService $adminWorkshopService Admin workshop service dependency.
     */
    public function __construct(private readonly AdminWorkshopService $adminWorkshopService)
    {
    }

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<object> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->editColumn('user_name', function (object $row): string {
                $name = trim((string) ($row->user_name ?? ''));

                $value = $name !== '' ? $name : (string) trans('workshop.labels.user_deleted');
                $safeValue = e($value);

                return '<span class="datatable-ellipsis" title="' . $safeValue . '">' . $safeValue . '</span>';
            })
            ->editColumn('user_email', function (object $row): string {
                $value = (string) ($row->user_email ?? '-');
                $safeValue = e($value);

                return '<span class="datatable-ellipsis" title="' . $safeValue . '">' . $safeValue . '</span>';
            })
            ->editColumn('booking_type', function (object $row): string {
                return strtoupper((string) ($row->booking_type ?? '')) === 'FREE' ? 'Free' : 'Paid';
            })
            ->editColumn('booked_at', function (object $row): string {
                return $row->booked_at !== null
                    ? (string) date('Y-m-d H:i', strtotime((string) $row->booked_at))
                    : '-';
            })
            ->addColumn('payment_status', function (object $row): string {
                return strtoupper((string) ($row->booking_type ?? '')) === 'FREE'
                    ? (string) trans('workshop.labels.not_required')
                    : (string) trans('workshop.labels.paid');
            })
            ->filterColumn('user_name', function (QueryBuilder $query, string $keyword): void {
                $query->whereRaw(
                    "LOWER(TRIM(COALESCE(users.first_name, '') || ' ' || COALESCE(users.last_name, '')))
                    LIKE ?",
                    ['%' . strtolower($keyword) . '%']
                );
            })
            ->filterColumn('user_email', function (QueryBuilder $query, string $keyword): void {
                $query->whereRaw('LOWER(COALESCE(users.email, \'\')) LIKE ?', ['%' . strtolower($keyword) . '%']);
            })
            ->orderColumn('user_name', 'users.first_name $1, users.last_name $1')
            ->orderColumn('user_email', 'users.email $1')
            ->rawColumns(['user_name', 'user_email']);
    }

    /**
     * Get query source for participants datatable.
     */
    public function query(): QueryBuilder
    {
        $workshopId = (int) request()->route('workshopId');

        return $this->adminWorkshopService->getWorkshopBookedUsersQuery($workshopId);
    }

    /**
     * Build html output.
     */
    public function html(): HtmlBuilder
    {
        $workshopId = (int) request()->route('workshopId');

        return $this->builder()
            ->setTableId('workshop-booking-participants-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->minifiedAjax(route('admin.workshops.bookings', ['workshopId' => $workshopId]))
            ->orderBy(3, 'desc');
    }

    /**
     * Get columns definition.
     *
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('user_name')
                ->title(trans('workshop.labels.user_name'))
                ->searchable(true)
                ->addClass('datatable-ellipsis-cell'),
            Column::make('user_email')
                ->title(trans('workshop.labels.user_email'))
                ->searchable(true)
                ->addClass('datatable-ellipsis-cell'),
            Column::make('booking_type')->title(trans('workshop.labels.booking_type'))->searchable(true),
            Column::make('booked_at')->title(trans('workshop.labels.booking_date'))->searchable(false),
            Column::computed('payment_status')
                ->title(trans('workshop.labels.payment_status'))
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
