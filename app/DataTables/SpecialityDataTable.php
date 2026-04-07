<?php
namespace App\DataTables;

use App\Models\Speciality;
use App\Services\SpecialityService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SpecialityDataTable extends DataTable
{
    /**
     * @var SpecialityService The service for handling speciality operations.
     */
    protected $specialityService;

    /**
     * SpecialityDataTable constructor
     * @param SpecialityService $specialityService. The service for handling speciality related operations.
     */
    public function __construct(SpecialityService $specialityService)
    {
        $this->specialityService = $specialityService;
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
                function (Speciality $speciality) {
                    return view("admin.speciality.actions")->with("specialityUuid", $speciality->uuid);
                }
            )
            ->editColumn(
                "created_at",
                function (Speciality $speciality) {
                    return $speciality->created_at->format("Y-m-d H:i:s");
                }
            )
            ->editColumn(
                "updated_at",
                function (Speciality $speciality) {
                    return $speciality->updated_at->format("Y-m-d H:i:s");
                }
            );
    }

    /**
     * Get the query source of speciality data table.
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->specialityService->getSpecialitiesQuery();
    }

    /**
     * Speciality HTML builder.
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId("specialities-table")->columns($this->getColumns())->dom("lfrtip")
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the speciality data table columns definition.
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make("uuid")->title(trans("common.uuid"))->searchable(true),
            Column::make("name")->title(trans("speciality.name"))->searchable(true),
            Column::make("created_at")->title(trans("common.created_at"))->searchable(false),
            Column::make("updated_at")->title(trans("common.updated_at"))->searchable(false),
            Column::make("actions")->title(trans("common.actions"))->searchable(false)->orderable(false),
        ];
    }
}
