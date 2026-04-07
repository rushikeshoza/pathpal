<?php

namespace App\DataTables;

use App\Enums\ResourceTypeEnum;
use App\Models\Resource;
use App\Services\ResourceService;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class ResourceDataTable extends DataTable
{
    protected ResourceService $resourceService;

    public function __construct(ResourceService $resourceService)
    {
        $this->resourceService = $resourceService;
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->addColumn(
                'category',
                fn (Resource $resource) => $resource->category?->name ?? '-'
            )
            ->addColumn(
                'section',
                fn (Resource $resource) => $resource->section?->name ?? '-'
            )
            ->addColumn(
                'resource_type_label',
                fn (Resource $resource) => $resource->section?->resource_type
                    ? trans('resourceSection.types.' . strtolower($resource->section->resource_type))
                    : '-'
            )
            ->addColumn(
                'actions',
                function (Resource $resource) {
                    return view('admin.resource.actions')->with('resourceUuid', $resource->uuid);
                }
            )
            ->addColumn(
                'file_urls',
                fn (Resource $resource) => $this->resourceService->getResourceFileUrls($resource)
            )
            ->editColumn(
                'created_at',
                function (Resource $resource) {
                    return $resource->created_at?->format('Y-m-d H:i:s');
                }
            )
            ->editColumn(
                'updated_at',
                function (Resource $resource) {
                    return $resource->updated_at?->format('Y-m-d H:i:s');
                }
            )
            ->rawColumns(['actions']);
    }

    public function query(): QueryBuilder
    {
        $query = $this->resourceService->getResourcesQuery();

        $categoryId = request('category_id');
        if ($categoryId !== null && $categoryId !== '') {
            $categoryIdInt = (int) $categoryId;
            if ($categoryIdInt > 0) {
                $query->where('category_id', $categoryIdInt);
            }
        }

        $resourceTypeRaw = request('resource_type');
        if (is_string($resourceTypeRaw) && $resourceTypeRaw !== '') {
            $resourceType = ResourceTypeEnum::tryFrom($resourceTypeRaw);
            if ($resourceType !== null) {
                $query->whereHas('section', function ($sectionQuery) use ($resourceType): void {
                    $sectionQuery->where('resource_type', $resourceType->value);
                });
            }
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId('resources-table')->columns($this->getColumns())->dom('lfrtip')
            ->minifiedAjax()->orderBy(0);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('uuid')->title(trans('common.uuid'))->searchable(true),
            Column::make('title')->title(trans('resources.name'))->searchable(true),
            Column::make('category')->title(trans('resources.category'))->searchable(false)->orderable(false),
            Column::make('section')->title(trans('resources.section'))->searchable(false)->orderable(false),
            Column::make('resource_type_label')
                ->title(trans('resources.resource_type'))->searchable(false)->orderable(false),
            Column::make('created_at')->title(trans('common.created_at'))->searchable(false),
            Column::make('updated_at')->title(trans('common.updated_at'))->searchable(false),
            Column::make('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}
