<?php

namespace App\DataTables;

use App\Models\Review;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Services\ReviewService;
use Yajra\DataTables\DataTableAbstract;
use Illuminate\Support\Str;
use App\Enums\PermissionEnum;

/**
 * Class ReviewDataTable
 *
 * DataTable class for rendering reviews data.
 *
 * @package App\DataTables
 */
class ReviewDataTable extends DataTable
{
    /**
     * @var ReviewService The service for handling review-related operations.
     */
    protected $reviewService;

    /**
     * ReviewDataTable constructor.
     *
     * @param ReviewService $reviewService The service for handling review-related operations.
     */
    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    /**
     * Build the DataTable class.
     *
     * @param  QueryBuilder $query Results from query() method.
     * @return DataTableAbstract
     */
    public function dataTable(QueryBuilder $query): DataTableAbstract
    {
        return DataTables::eloquent($query)
            ->addColumn(
                'actions',
                function (Review $review) {
                    return view('admin.reviews.actions')
                        ->with([
                            "reviewUuid" => $review->uuid,
                            "currentStatus" => $review->status,
                        ]);
                }
            )->editColumn(
                "status",
                function (Review $review) {
                    $permissionSlugs = PermissionEnum::Slugs->getAll();
                    return view("admin.layouts.partials.status")->with([
                        "status" => $review->status,
                        "tableId" => "review-table",
                        "permissionName" => $permissionSlugs['reviews']['change-status'],
                        "url" => route(
                            'admin.reviews.change-status',
                            ['reviewUuid' => $review->uuid]
                        ),
                    ]);
                }
            )->editColumn(
                'review',
                function (Review $review) {
                    return Str::limit($review->review, 50);
                }
            );
    }

    /**
     * Build the query source of dataTable.
     *
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->reviewService->getReviewsQuery();
    }

    /**
     * Optional method if you want to use the html builder for review listing.
     *
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId('review-table')->columns($this->getColumns())
            ->dom('lfrtip')->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the dataTable columns definition for reviews.
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make('uuid')->title(trans('common.uuid'))->searchable(false),
            Column::make('first_name')->title(trans('review.first_name'))->searchable(true),
            Column::make('last_name')->title(trans('review.last_name'))->searchable(true),
            Column::make('email')->title(trans('review.email'))->searchable(true),
            Column::make('mobile_number')->title(trans('review.mobile_number'))->searchable(true),
            Column::make('review')->title(trans('review.review'))->searchable(true),
            Column::make('ratings')->title(trans('review.ratings'))->searchable(true),
            Column::make('status')->title(trans('common.status'))->searchable(false),
            Column::make('created_at')->title(trans('common.created_at'))->searchable(false),
            Column::make('updated_at')->title(trans('common.updated_at'))->searchable(false),
            Column::make('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}
