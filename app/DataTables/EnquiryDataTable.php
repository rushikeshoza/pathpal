<?php

namespace App\DataTables;

use App\Models\Enquiry;
use Illuminate\Support\Str;
use App\Enums\PermissionEnum;
use App\Services\EnquiryService;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class EnquiryDataTable extends DataTable
{
    /**
     * @var EnquiryService The service for handling enquiry related operations.
     */
    protected $enquiryService;

    /**
     * EnquiryDataTable constructor.
     * @param EnquiryService $enquiryService The service for handling enquiry related operations.
     */
    public function __construct(EnquiryService $enquiryService)
    {
        $this->enquiryService = $enquiryService;
    }

    /**
     * Build the DataTable class.
     * @param  QueryBuilder $query Results from query() method.
     * @return DataTableAbstract
     */
    public function dataTable(QueryBuilder $query): DataTableAbstract
    {
        return DataTables::eloquent($query)
            ->addColumn(
                "actions",
                function (Enquiry $enquiry) {
                    return view("admin.enquiry.actions")
                        ->with([
                            "enquiryUuid" => $enquiry->uuid,
                            "currentStatus" => $enquiry->status,
                        ]);
                }
            )
            ->editColumn(
                "status",
                function (Enquiry $enquiry) {
                    $permissionSlugs = PermissionEnum::Slugs->getAll();
                    return view("admin.layouts.partials.status")->with([
                        "status" => $enquiry->status,
                        "tableId" => "enquiry-table",
                        "permissionName" => $permissionSlugs['enquiries']['change-status'],
                        "url" => route(
                            'admin.enquiry.change-status',
                            ['enquiryUuid' => $enquiry->uuid]
                        ),
                    ]);
                }
            )
            ->editColumn(
                "message",
                function (Enquiry $enquiry) {
                    return Str::limit(strip_tags($enquiry->message), 50);
                }
            );
    }

    /**
     * Build the query source of dataTable.
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->enquiryService->getEnquiriesQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId("enquiry-table")->columns($this->getColumns())->dom("lfrtip")
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the dataTable columns definition.
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make("uuid")->title(trans("common.uuid"))->searchable(true),
            Column::make("name")->title(trans("enquiry.name"))->searchable(true),
            Column::make("email")->title(trans("enquiry.email"))->searchable(true),
            Column::make("subject")->title(trans("enquiry.subject"))->searchable(true),
            Column::make("message")->title(trans("enquiry.message"))->searchable(true),
            Column::make("status")->title(trans("common.status"))->searchable(false),
            Column::make("created_at")->title(trans("common.created_at"))->searchable(false),
            Column::make("updated_at")->title(trans("common.updated_at"))->searchable(false),
            Column::make("actions")->title(trans("common.actions"))->searchable(false)->orderable(false),
        ];
    }
}
