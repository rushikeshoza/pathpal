<?php

namespace App\DataTables;

use App\Services\AuditService;
use OwenIt\Auditing\Models\Audit;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

/**
 * Class AuditDataTable
 *
 * DataTable class for rendering Audits data.
 *
 * @package App\DataTables
 */
class AuditDataTable extends DataTable
{
    /**
     * @var AuditService The service for handling Audit related operations.
     */
    protected $auditService;

    /**
     * AuditDataTable constructor.
     *
     * @param AuditService $auditService The service for handling admin user-related operations.
     */
    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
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
            ->editColumn(
                'old_values',
                function (Audit $audit) {
                    return json_encode($audit->old_values);
                }
            )
            ->editColumn(
                'new_values',
                function (Audit $audit) {
                    return json_encode($audit->new_values);
                }
            )->editColumn(
                'created_at',
                function (Audit $audit) {
                    $date = $audit->created_at ?? false;
                    return $date ? $date->toDateTimeString() : null;
                }
            )
            ->editColumn(
                'updated_at',
                function (Audit $audit) {
                    $date = $audit->updated_at ?? false;
                    return $date ? $date->toDateTimeString() : null;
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
        return $this->auditService->getAuditsQuery()->with("user");
    }

    /**
     * Optional method if you want to use the html builder.
     *
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId('audit-table')->columns($this->getColumns())->dom('lfrtip')
            ->minifiedAjax()->orderBy(8);
    }

    /**
     * Get the dataTable columns definition.
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make('user.name')->title(trans('audit.user_name'))->searchable(true),
            Column::make('event')->title(trans('audit.event'))->searchable(true),
            Column::make('auditable_type')->title(trans('audit.auditable_type'))->searchable(true),
            Column::make('old_values')->title(trans('audit.old_values'))->searchable(true),
            Column::make('new_values')->title(trans('audit.new_values'))->searchable(true),
            Column::make('url')->title(trans('audit.url'))->searchable(true),
            Column::make('ip_address')->title(trans('audit.ip_address'))->searchable(true),
            Column::make('user_agent')->title(trans('audit.user_agent'))->searchable(true),
            Column::make('created_at')->title(trans('common.created_at'))->searchable(true),
            Column::make('updated_at')->title(trans('common.updated_at'))->searchable(true),
        ];
    }
}
