<?php

namespace App\DataTables;

use App\Models\ResourceCategory;
use App\Services\ResourceCategoryService;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class ResourceCategoryDataTable extends DataTable
{
    /**
     * @var ResourceCategoryService The service for handling resource category operations.
     */
    protected $resourceCategoryService;

    /**
     * ResourceCategoryDataTable constructor.
     *
     * @param ResourceCategoryService $resourceCategoryService The service for handling resource category operations.
     */
    public function __construct(ResourceCategoryService $resourceCategoryService)
    {
        $this->resourceCategoryService = $resourceCategoryService;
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
                function (ResourceCategory $resourceCategory) {
                    return view("admin.resource-category.actions")
                        ->with("resourceCategoryUuid", $resourceCategory->uuid);
                }
            )
            ->editColumn(
                "created_at",
                function (ResourceCategory $resourceCategory) {
                    return $resourceCategory->created_at->format("Y-m-d H:i:s");
                }
            )
            ->editColumn(
                "updated_at",
                function (ResourceCategory $resourceCategory) {
                    return $resourceCategory->updated_at->format("Y-m-d H:i:s");
                }
            )
            ->rawColumns(['actions']);
    }

    /**
     * Get the query source of resource category data table.
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->resourceCategoryService->getResourceCategoriesQuery();
    }

    /**
     * Resource category HTML builder.
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId("resource-categories-table")->columns($this->getColumns())->dom("lfrtip")
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the resource category data table columns definition.
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make("uuid")->title(trans("common.uuid"))->searchable(true),
            Column::make("name")->title(trans("resourceCategory.name"))->searchable(true),
            Column::make("created_at")->title(trans("common.created_at"))->searchable(false),
            Column::make("updated_at")->title(trans("common.updated_at"))->searchable(false),
            Column::make("actions")->title(trans("common.actions"))->searchable(false)->orderable(false),
        ];
    }
}
