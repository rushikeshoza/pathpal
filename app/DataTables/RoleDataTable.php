<?php

namespace App\DataTables;

use App\Models\Role;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Services\RoleService;

/**
 * Class RoleDataTable
 *
 * DataTable class for rendering roles data.
 *
 * @package App\DataTables
 */
class RoleDataTable extends DataTable
{
    /**
     * @var RoleService The service for handling admin role-related operations.
     */
    protected $roleService;

    /**
     * RoleDataTable constructor.
     *
     * @param RoleService $roleService The service for handling admin role-related operations.
     */
    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     *
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable(QueryBuilder $query)
    {
        return DataTables::eloquent($query)
            ->addColumn(
                'actions',
                function (Role $role) {
                    return view('admin.role.actions')->with(['roleUuid' => $role->uuid]);
                }
            );
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->roleService->getRoleQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('role-table')
            ->columns($this->getColumns())
            ->responsive(true)
            ->parameters(["responsive" => true])
            ->dom('lfrtip')
            ->minifiedAjax()
            ->orderBy(0);
    }

    /**
     * Get the dataTable columns definition.
     *
     * @return array
     */
    public function getColumns(): array
    {
        return [
            Column::make('uuid')->title(trans('common.uuid'))->searchable(true),
            Column::make('name')->title(trans('role.name'))->searchable(true),
            Column::make('actions')->title(trans('common.actions'))->searchable(false),
        ];
    }
}
