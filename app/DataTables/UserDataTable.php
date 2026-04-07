<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Services\UserService;
use Yajra\DataTables\DataTableAbstract;
use App\Enums\PermissionEnum;

/**
 * Class UserDataTable
 *
 * DataTable class for rendering users data.
 *
 * @package App\DataTables
 */
class UserDataTable extends DataTable
{
    /**
     * @var UserService The service for handling user-related operations.
     */
    protected $userService;

    /**
     * UserDataTable constructor.
     *
     * @param UserService $userService The service for handlinguser-related operations.
     */
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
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
            ->addColumn(
                'actions',
                function (User $user) {
                    return view('admin.user.actions')
                        ->with('userUuid', $user->uuid);
                }
            )
            ->editColumn(
                "status",
                function (User $user) {
                    $permissionSlugs = PermissionEnum::Slugs->getAll();
                    return view("admin.layouts.partials.status")->with([
                        "status" => $user->status,
                        "tableId" => "user-table",
                        "permissionName" => $permissionSlugs["users"]["change-status"],
                        "url" => route('admin.user.change-status', ['userUuid' => $user->uuid]),
                    ]);
                }
            );
    }

    /**
     * Build the query source of dataTable.
     *
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->userService->getUsersQuery();
    }

    /**
     * Optional method if you want to use the html builder for user listing.
     *
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId('user-table')->columns($this->getColumns())
            ->dom('lfrtip')->minifiedAjax()->orderBy(0);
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
            Column::make('first_name')->title(trans('user.first_name'))->searchable(true),
            Column::make('last_name')->title(trans('user.last_name'))->searchable(true),
            Column::make('email')->title(trans('user.email'))->searchable(true),
            Column::make('mobile_number')->title(trans('user.mobile_number'))->searchable(true),
            Column::make('date_of_birth')->title(trans('user.date_of_birth'))->searchable(true),
            Column::make('status')->title(trans('common.status'))->searchable(false),
            Column::make('created_at')->title(trans('common.created_at'))->searchable(false),
            Column::make('updated_at')->title(trans('common.updated_at'))->searchable(false),
            Column::make('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}
