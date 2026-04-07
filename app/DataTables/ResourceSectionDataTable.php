<?php

namespace App\DataTables;

use App\Models\ResourceSection;
use App\Services\ResourceSectionService;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class ResourceSectionDataTable extends DataTable
{
    /**
     * @var ResourceSectionService The service for handling resource section operations.
     */
    protected ResourceSectionService $resourceSectionService;

    /**
     * ResourceSectionDataTable constructor.
     *
     * @param ResourceSectionService $resourceSectionService The service for handling resource section operations.
     */
    public function __construct(ResourceSectionService $resourceSectionService)
    {
        $this->resourceSectionService = $resourceSectionService;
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
                function (ResourceSection $resourceSection) {
                    return view("admin.resource-section.actions")
                        ->with("resourceSectionUuid", $resourceSection->uuid);
                }
            )
            ->addColumn(
                "category",
                function (ResourceSection $resourceSection) {
                    return $resourceSection->category?->name ?? '-';
                }
            )
            ->editColumn(
                "resource_type",
                function (ResourceSection $resourceSection) {
                    $resourceTypeMap = [
                        'AUDIO_VIDEO' => trans('resourceSection.types.audio_video'),
                        'PDF' => trans('resourceSection.types.pdf'),
                        'CONTENT' => trans('resourceSection.types.content'),
                        'WORKSHOP' => trans('resourceSection.types.workshop'),
                    ];

                    return $resourceTypeMap[$resourceSection->resource_type] ?? '-';
                }
            )
            ->editColumn(
                "created_at",
                function (ResourceSection $resourceSection) {
                    return $resourceSection->created_at->format("Y-m-d H:i:s");
                }
            )
            ->editColumn(
                "updated_at",
                function (ResourceSection $resourceSection) {
                    return $resourceSection->updated_at->format("Y-m-d H:i:s");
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
        return $this->resourceSectionService->getResourceSectionsQuery();
    }

    /**
     * Resource category HTML builder.
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId("resource-sections-table")->columns($this->getColumns())->dom("lfrtip")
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
            Column::make("category")->title(trans("resourceSection.category"))->searchable(false)->orderable(false),
            Column::make("name")->title(trans("resourceSection.name"))->searchable(true),
            Column::make("resource_type")->title(trans("resourceSection.resource_type"))->searchable(false),
            Column::make("created_at")->title(trans("common.created_at"))->searchable(false),
            Column::make("updated_at")->title(trans("common.updated_at"))->searchable(false),
            Column::make("actions")->title(trans("common.actions"))->searchable(false)->orderable(false),
        ];
    }
}
