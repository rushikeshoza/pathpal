<?php declare(strict_types=1);

// app/DataTables/EmailTemplateDataTable.php

namespace App\DataTables;

use App\Enums\PermissionEnum;
use App\Models\EmailTemplate;
use App\Services\EmailTemplateService;
use App\Support\Admin\SystemEmailTemplateLabels;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EmailTemplateDataTable extends DataTable
{
    public function __construct(
        protected EmailTemplateService $emailTemplateService,
    ) {
    }

    /**
     * @param QueryBuilder $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->addColumn('template_display_name', fn (EmailTemplate $row): string => $this->displayNameCell($row))
            ->addColumn('actions', fn (EmailTemplate $row) => $this->actionsCell($row))
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->emailTemplateService->getPredefinedTemplatesListingQuery();
    }

    /**
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('email-templates-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->minifiedAjax()
            ->orderBy(3, 'desc');
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::computed('template_display_name')
                ->title(trans('templates.column_name'))
                ->searchable(false)
                ->orderable(false),
            Column::make('subject')
                ->title(trans('templates.column_subject'))
                ->searchable(true),
            Column::make('email_type')
                ->visible(false)
                ->searchable(true),
            Column::make('updated_at')
                ->title(trans('common.updated_at'))
                ->searchable(false),
            Column::computed('actions')
                ->title(trans('common.actions'))
                ->searchable(false)
                ->orderable(false),
        ];
    }

    private function displayNameCell(EmailTemplate $row): string
    {
        return e(SystemEmailTemplateLabels::templateName((string) $row->email_type));
    }

    /**
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    private function actionsCell(EmailTemplate $row)
    {
        $permissionSlugs = PermissionEnum::Slugs->getAll();

        return view('admin.email-template.actions')->with([
            'templateUuid' => $row->uuid,
            'permissionSlugs' => $permissionSlugs,
        ]);
    }
}
