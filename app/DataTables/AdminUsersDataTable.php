<?php

namespace App\DataTables;

use App\Models\AdminUser;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Services\AdminUserService;
use Yajra\DataTables\DataTableAbstract;

/**
 * Class AdminUsersDataTable
 *
 * DataTable class for rendering admin users data.
 *
 * @package App\DataTables
 */
class AdminUsersDataTable extends DataTable
{
    /**
     * @var AdminUserService The service for handling admin user-related operations.
     */
    protected $adminUserService;

    /**
     * AdminUsersDataTable constructor.
     *
     * @param AdminUserService $adminUserService The service for handling admin user-related operations.
     */
    public function __construct(AdminUserService $adminUserService)
    {
        $this->adminUserService = $adminUserService;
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
                function (AdminUser $user) {
                    return view('admin.admin-user.actions')
                        ->with('adminUserUuid', $user->uuid);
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
        return $this->adminUserService->getAdminUsersQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     *
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId('admin-user-table')->columns($this->getColumns())->dom('lfrtip')
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the dataTable columns definition.
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make('uuid')->title(trans('common.uuid'))->searchable(true),
            Column::make('name')->title(trans('admin-user.name'))->searchable(true),
            Column::make('email')->title(trans('admin-user.email'))->searchable(true),
            Column::make('created_at')->title(trans('common.created_at'))->searchable(false),
            Column::make('updated_at')->title(trans('common.updated_at'))->searchable(false),
            Column::make('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}
