<?php

namespace App\DataTables;

use App\Models\State;
use App\Enums\PermissionEnum;
use App\Services\StateService;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class StateDataTable extends DataTable
{
    /**
     * @var StateService The service for handling state operations.
     */
    protected $stateService;

    /**
     * StateDataTable constructor
     * @param StateService $stateService. The service for handling state related operations.
     */
    public function __construct(StateService $stateService)
    {
        $this->stateService = $stateService;
    }

    /**
     * Build the DataTable class.
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->addColumn(
                "actions",
                function (State $state) {
                    return view("admin.state.actions")->with("stateUuid", $state->uuid);
                }
            )
            ->editColumn(
                "status",
                function (State $state) {
                    $permissionSlugs = PermissionEnum::Slugs->getAll();
                    return view("admin.layouts.partials.status")->with([
                        "status" => $state->status,
                        "tableId" => "states-table",
                        "permissionName" => $permissionSlugs["states"]["change-status"],
                        "url" => route("admin.states.change-status", ["stateUuid" => $state->uuid]),
                    ]);
                }
            )
            ->editColumn(
                "country_id",
                function (State $state) {
                    return $state->country->name ?? "Not Available";
                }
            )
            ->editColumn(
                "created_at",
                function (State $state) {
                    return $state->created_at->format("Y-m-d H:i:s");
                }
            )
            ->editColumn(
                "updated_at",
                function (State $state) {
                    return $state->updated_at->format("Y-m-d H:i:s");
                }
            );
    }

    /**
     * Get the query source of state data table.
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->stateService->getStatesQuery();
    }

    /**
     * State HTML builder.
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId("states-table")->columns($this->getColumns())->dom("lfrtip")
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the state data table columns definition.
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make("uuid")->title(trans("common.uuid"))->searchable(true),
            Column::make("name")->title(trans("state.name"))->searchable(true),
            Column::make("code")->title(trans("state.code"))->searchable(true),
            Column::make("country_id")->title(trans("state.country"))->searchable(true),
            Column::make("status")->title(trans("common.status"))->searchable(true),
            Column::make("created_at")->title(trans("common.created_at"))->searchable(false),
            Column::make("updated_at")->title(trans("common.updated_at"))->searchable(false),
            Column::make("actions")->title(trans("common.actions"))->searchable(false)->orderable(false),
        ];
    }
}
