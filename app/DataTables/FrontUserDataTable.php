<?php

declare(strict_types=1);

// app/DataTables/FrontUserDataTable.php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Services\FrontUserService;
use Yajra\DataTables\DataTableAbstract;

/**
 * Class FrontUserDataTable
 *
 * DataTable class for rendering users data.
 *
 * @package App\DataTables
 */
class FrontUserDataTable extends DataTable
{
    /**
     * @var FrontUserService The service for handling user-related operations.
     */
    protected $frontUserService;

    /**
     * FrontUserDataTable constructor.
     *
     * @param FrontUserService $frontUserService The service for handlinguser-related operations.
     */
    public function __construct(FrontUserService $frontUserService)
    {
        $this->frontUserService = $frontUserService;
    }

    /**
     * Build the DataTable class.
     *
     * @param  QueryBuilder $query Results from query() method.
     * @return DataTableAbstract
     */
    public function dataTable(QueryBuilder $query): DataTableAbstract
    {
        return DataTables::eloquent($query)
            ->addColumn('uuid', fn (User $user): string => $this->columnUuid($user))
            ->addColumn('name', fn (User $user): string => $this->columnDisplayName($user))
            ->addColumn('location', fn (User $user): string => $this->columnLocation($user))
            ->addColumn('date_of_birth', fn (User $user): string => $this->columnDateOfBirth($user))
            ->addColumn(
                'subscription_status',
                fn (User $user): string => $this->columnSubscriptionStatus($user)
            )
            ->editColumn('created_at', fn (User $user): string => $this->columnCreatedAt($user))
            ->addColumn('status', fn (User $user): string => $this->columnStatusBadge($user))
            ->addColumn('actions', fn (User $user) => $this->columnActions($user))
            ->filterColumn('name', function ($query, $keyword): void {
                $this->applyNameFilter($query, $keyword);
            })
            ->orderColumn('name', function ($query, $order): void {
                $this->applyNameOrder($query, $order);
            })
            ->rawColumns(['status', 'actions']);
    }

    private function columnUuid(User $user): string
    {
        return (string) $user->uuid;
    }

    private function columnDisplayName(User $user): string
    {
        return trim((string) $user->first_name . ' ' . (string) $user->last_name);
    }

    private function columnLocation(User $user): string
    {
        $cityName = $user->profile?->city?->name;

        return is_string($cityName) && trim($cityName) !== '' ? $cityName : '-';
    }

    private function columnDateOfBirth(User $user): string
    {
        $dob = $user->profile?->date_of_birth;
        if ($dob instanceof \DateTimeInterface) {
            return $dob->format('Y-m-d');
        }
        if (is_string($dob) && trim($dob) !== '') {
            return $dob;
        }

        return '-';
    }

    private function columnSubscriptionStatus(User $user): string
    {
        $status = $user->subscription?->status;

        return $status !== null && (string) $status !== '' ? (string) $status : '-';
    }

    private function columnCreatedAt(User $user): string
    {
        return $user->created_at !== null ? $user->created_at->format('Y-m-d H:i:s') : '-';
    }

    private function columnStatusBadge(User $user): string
    {
        $status = (string) $user->status;
        $class = $status === 'SUSPENDED' ? 'bg-danger' : 'bg-secondary';
        $label = $status === 'SUSPENDED' ? trans('user.status_blocked') : $status;

        return '<span class="badge ' . $class . '">' . e($label) . '</span>';
    }

    /**
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    private function columnActions(User $user)
    {
        return view('admin.front-user.actions')->with([
            'userUuid' => $user->uuid,
            'userStatus' => (string) $user->status,
        ]);
    }

    /**
     * @param mixed $query
     * @param mixed $keyword
     */
    private function applyNameFilter($query, $keyword): void
    {
        $kw = is_string($keyword) ? $keyword : '';
        $escaped = str_replace(['%', '_'], ['\\%', '\\_'], $kw);
        $like = '%' . $escaped . '%';
        $query->where(function ($q) use ($like): void {
            $q->where('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", [$like]);
        });
    }

    /**
     * @param mixed $query
     * @param mixed $order
     */
    private function applyNameOrder($query, $order): void
    {
        $dir = is_string($order) ? $order : 'asc';
        $query->orderBy('first_name', $dir)->orderBy('last_name', $dir);
    }

    /**
     * Build the query source of dataTable.
     *
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->frontUserService
            ->getFilteredFrontUsersQuery(request()->all())
            ->select('users.*');
    }

    /**
     * Optional method if you want to use the html builder for user listing.
     *
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('front-user-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->minifiedAjax()
            ->orderBy(6, 'desc');
    }

    /**
     * Get the dataTable columns definition for users.
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make('uuid')->title(trans('common.uuid'))->searchable(true),
            Column::make('name')->title(trans('user.name'))->searchable(true),
            Column::make('email')->title(trans('user.email'))->searchable(true),
            Column::make('location')->title(trans('user.location'))->searchable(false)->orderable(false),
            Column::make('date_of_birth')->title(trans('user.date_of_birth'))->searchable(false)->orderable(false),
            Column::make('subscription_status')
                ->title(trans('user.subscription_status'))
                ->searchable(false)->orderable(false),
            Column::make('created_at')->title(trans('user.registered_at'))->searchable(false),
            Column::make('status')->title(trans('common.status'))->searchable(false)->orderable(false),
            Column::make('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}
