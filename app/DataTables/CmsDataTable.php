<?php

namespace App\DataTables;

use App\Models\Cms;
use Illuminate\Support\Str;
use App\Services\CmsService;
use App\Enums\PermissionEnum;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CmsDataTable extends DataTable
{
    /**
     * @var CmsService The service for handling cms operations.
     */
    protected $cmsService;

    /**
     * CmsDataTable constructor
     * @param CmsService $cmsService. The service for handling admin user-related operations.
     */
    public function __construct(CmsService $cmsService)
    {
        $this->cmsService = $cmsService;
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
                function (Cms $cms) {
                    return view("admin.cms.actions")
                        ->with("cmsUuid", $cms->uuid);
                }
            )
            ->editColumn(
                "status",
                function (Cms $cms) {
                    $permissionSlugs = PermissionEnum::Slugs->getAll();
                    return view("admin.layouts.partials.status")->with([
                        "status" => $cms->status,
                        "tableId" => "cms-table",
                        "permissionName" => $permissionSlugs['cms']['change-status'],
                        "url" => route(
                            'admin.cms.change-status',
                            ['cmsUuid' => $cms->uuid]
                        ),
                    ]);
                }
            )
            ->editColumn(
                "content",
                function (Cms $cms) {
                    return Str::limit(strip_tags($cms->content), 50);
                }
            );
    }

    /**
     * Get the query source of CMS dataTable.
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->cmsService->getCmsQuery();
    }

    /**
     * CMS html builder.
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId("cms-table")->columns($this->getColumns())->dom("lfrtip")
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the CMS dataTable columns definition.
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make("uuid")->title(trans("common.uuid"))->searchable(true),
            Column::make("title")->title(trans("cms.title"))->searchable(true),
            Column::make("slug")->title(trans("cms.slug"))->searchable(true),
            Column::make("content")->title(trans("cms.content"))->searchable(true),
            Column::make("status")->title(trans("common.status"))->searchable(false),
            Column::make("created_at")->title(trans("common.created_at"))->searchable(false),
            Column::make("updated_at")->title(trans("common.updated_at"))->searchable(false),
            Column::make("actions")->title(trans("common.actions"))->searchable(false)->orderable(false),
        ];
    }
}
