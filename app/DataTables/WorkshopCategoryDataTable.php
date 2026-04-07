<?php declare(strict_types=1);

namespace App\DataTables;

use App\Models\WorkshopCategory;
use App\Repositories\WorkshopCategoryRepository;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class WorkshopCategoryDataTable extends DataTable
{
    /**
     * @param WorkshopCategoryRepository $workshopCategoryRepository Category data access.
     */
    public function __construct(
        private readonly WorkshopCategoryRepository $workshopCategoryRepository
    ) {
    }

    /**
     * Build the DataTable class.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->editColumn('name', function (WorkshopCategory $category): string {
                $name = (string) ($category->name ?? '');
                $safeName = e($name);

                return '<span class="datatable-ellipsis" title="' . $safeName . '">' . $safeName . '</span>';
            })
            ->addColumn('actions', function (WorkshopCategory $category): string {
                return $this->renderDeleteAction($category);
            })
            ->editColumn('created_at', function (WorkshopCategory $category): string {
                return $category->created_at?->format('Y-m-d H:i:s') ?? '-';
            })
            ->rawColumns(['name', 'actions']);
    }

    /**
     * Get the query source of table data.
     */
    public function query(): QueryBuilder
    {
        return $this->workshopCategoryRepository->query();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('workshop-categories-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->minifiedAjax()
            ->orderBy(0);
    }

    /**
     * Get the data table columns definition.
     *
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('name')
                ->title(trans('workshop.category.labels.name'))
                ->searchable(true)
                ->addClass('datatable-ellipsis-cell'),
            Column::make('status')->title(trans('workshop.category.labels.status'))->searchable(false),
            Column::make('created_at')->title(trans('common.created_at'))->searchable(false),
            Column::computed('actions')
                ->title(trans('common.actions'))
                ->searchable(false)
                ->orderable(false),
        ];
    }

    /**
     * Render category delete action cell.
     */
    private function renderDeleteAction(WorkshopCategory $category): string
    {
        if (! Gate::allows('workshops-delete')) {
            return '-';
        }

        $action = route('admin.workshops.categories.delete', ['categoryId' => $category->id]);
        $token = csrf_token();
        $confirm = e(trans('common.delete_confirmation_text'));
        $label = e(trans('common.delete_action'));

        return '<form method="post" action="' . e($action) . '"'
            . ' onsubmit="return confirm(\'' . $confirm . '\')">'
            . '<input type="hidden" name="_token" value="' . e($token) . '">'
            . '<input type="hidden" name="_method" value="DELETE">'
            . '<button class="btn btn-sm btn-outline-danger" type="submit">' . $label . '</button>'
            . '</form>';
    }
}

