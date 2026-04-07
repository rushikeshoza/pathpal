<?php

namespace App\DataTables;

use App\Models\City;
use App\Services\CityService;
use App\Enums\PermissionEnum;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class CityDataTable extends DataTable
{
    /**
     * @var CityService The service for handling city operations.
     */
    protected $cityService;

    /**
     * CityDataTable constructor
     * @param CityService $cityService. The service for handling city related operations.
     */
    public function __construct(CityService $cityService)
    {
        $this->cityService = $cityService;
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
                function (City $city) {
                    return view("admin.city.actions")->with("cityUuid", $city->uuid);
                }
            )
            ->editColumn(
                "status",
                function (City $city) {
                    $permissionSlugs = PermissionEnum::Slugs->getAll();
                    return view("admin.layouts.partials.status")->with([
                        "status" => $city->status,
                        "tableId" => "cities-table",
                        "permissionName" => $permissionSlugs["cities"]["change-status"],
                        "url" => route("admin.cities.change-status", ["cityUuid" => $city->uuid]),
                    ]);
                }
            )
            ->editColumn(
                "state_id",
                function (City $city) {
                    return $city->state->name ?? "Not Available";
                }
            )
            ->editColumn(
                "country_id",
                function (City $city) {
                    return $city->country->name ?? "Not Available";
                }
            )
            ->editColumn(
                "created_at",
                function (City $city) {
                    return $city->created_at->format("Y-m-d H:i:s");
                }
            )
            ->editColumn(
                "updated_at",
                function (City $city) {
                    return $city->updated_at->format("Y-m-d H:i:s");
                }
            );
    }

    /**
     * Get the query source of city data table.
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->cityService->getCitiesQuery();
    }

    /**
     * City HTML builder.
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId("cities-table")->columns($this->getColumns())->dom("lfrtip")
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the city data table columns definition.
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make("uuid")->title(trans("common.uuid"))->searchable(true),
            Column::make("name")->title(trans("city.name"))->searchable(true),
            Column::make("code")->title(trans("city.code"))->searchable(true),
            Column::make("state_id")->title(trans("city.state"))->searchable(true),
            Column::make("country_id")->title(trans("state.country"))->searchable(true),
            Column::make("status")->title(trans("common.status"))->searchable(true),
            Column::make("created_at")->title(trans("common.created_at"))->searchable(false),
            Column::make("updated_at")->title(trans("common.updated_at"))->searchable(false),
            Column::make("actions")->title(trans("common.actions"))->searchable(false)->orderable(false),
        ];
    }
}
