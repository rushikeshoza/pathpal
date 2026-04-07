<?php

namespace App\DataTables;

use App\Models\Country;
use App\Enums\PermissionEnum;
use App\Services\CountryService;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class CountryDataTable extends DataTable
{
    /**
     * @var CountryService The service for handling country operations.
     */
    protected $countryService;

    /**
     * CountryDataTable constructor
     * @param CountryService $countryService. The service for handling country related operations.
     */
    public function __construct(CountryService $countryService)
    {
        $this->countryService = $countryService;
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
                function (Country $country) {
                    return view("admin.country.actions")->with("countryUuid", $country->uuid);
                }
            )
            ->editColumn(
                "status",
                function (Country $country) {
                    $permissionSlugs = PermissionEnum::Slugs->getAll();
                    return view("admin.layouts.partials.status")->with([
                        "status" => $country->status,
                        "tableId" => "countries-table",
                        "permissionName" => $permissionSlugs["countries"]["change-status"],
                        "url" => route(
                            'admin.countries.change-status',
                            ['countryUuid' => $country->uuid]
                        ),
                    ]);
                }
            )
            ->editColumn(
                "created_at",
                function (Country $country) {
                    return $country->created_at->format("Y-m-d H:i:s");
                }
            )
            ->editColumn(
                "updated_at",
                function (Country $country) {
                    return $country->updated_at->format("Y-m-d H:i:s");
                }
            );
    }

    /**
     * Get the query source of Country data table.
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->countryService->getCountriesQuery();
    }

    /**
     * Country HTML builder.
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId("countries-table")->columns($this->getColumns())->dom("lfrtip")
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the country data table columns definition.
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make("uuid")->title(trans("common.uuid"))->searchable(true),
            Column::make("name")->title(trans("country.name"))->searchable(true),
            Column::make("code")->title(trans("country.code"))->searchable(true),
            Column::make("status")->title(trans("common.status"))->searchable(true),
            Column::make("created_at")->title(trans("common.created_at"))->searchable(false),
            Column::make("updated_at")->title(trans("common.updated_at"))->searchable(false),
            Column::make("actions")->title(trans("common.actions"))->searchable(false)->orderable(false),
        ];
    }
}
