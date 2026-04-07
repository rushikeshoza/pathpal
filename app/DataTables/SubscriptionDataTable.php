<?php

namespace App\DataTables;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\DataTableAbstract;
use App\Enums\PermissionEnum;
use App\Models\Subscription;
use App\Services\SubscriptionService;

/**
 * Class SubscriptionDataTable
 *
 * DataTable class for rendering Subscription data.
 *
 * @package App\DataTables
 */
class SubscriptionDataTable extends DataTable
{
    /**
     * @var SubscriptionService The service for handling Subscription-related operations.
     */
    protected $subscriptionService;

    /**
     * SubscriptionService constructor.
     *
     * @param SubscriptionService $subscriptionService The service for handlinguser-related operations.
     */
    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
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
                function (Subscription $subscription) {
                    return view('admin.subscription.actions')
                        ->with('subscriptionUuid', $subscription->uuid);
                }
            )
            ->editColumn(
                "description",
                function (Subscription $subscription) {
                    return Str::limit(strip_tags($subscription->description), 250);
                }
            )
            ->editColumn(
                "status",
                function (Subscription $subscription) {
                    $permissionSlugs = PermissionEnum::Slugs->getAll();
                    return view("admin.layouts.partials.status")->with([
                        "status" => $subscription->status,
                        "tableId" => "subscription-table",
                        "permissionName" => $permissionSlugs["subscriptions"]["change-status"],
                        "url" => route(
                            'admin.subscriptions.change-status',
                            ['subscriptionUuid' => $subscription->uuid]
                        ),
                    ]);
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
        return $this->subscriptionService->getSubscriptionsQuery();
    }

    /**
     * Optional method if you want to use the html builder for user listing.
     *
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId('subscription-table')->columns($this->getColumns())
            ->dom('lfrtip')->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the dataTable columns definition for users.
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make('uuid')->title(trans('common.uuid'))->searchable(true),
            Column::make('name')->title(trans('subscription.name'))->searchable(true),
            Column::make('validity')->title(trans('subscription.validity'))->searchable(true),
            Column::make('price')->title(trans('subscription.price'))->searchable(true),
            Column::make('discount')->title(trans('subscription.discount_percentage'))
                ->searchable(true),
            Column::make('start_date')->title(trans('subscription.start_date'))->searchable(true),
            Column::make('end_date')->title(trans('subscription.end_date'))->searchable(true),
            Column::make('description')->title(trans('subscription.description'))->searchable(true),
            Column::make('status')->title(trans('common.status'))->searchable(false),
            Column::make('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}
