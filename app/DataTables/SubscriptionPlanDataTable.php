<?php declare(strict_types=1);

// app/DataTables/SubscriptionPlanDataTable.php

namespace App\DataTables;

use App\Contracts\SubscriptionPlanAdminRepositoryInterface;
use App\Models\SubscriptionPlan;
use App\Support\Subscription\SubscriptionPlanPricingMath;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

/**
 * Admin DataTable for subscription plans (list pricing; benefits read-only in UI).
 */
final class SubscriptionPlanDataTable extends DataTable
{
    /**
     * @param SubscriptionPlanAdminRepositoryInterface $planRepository
     */
    public function __construct(
        private readonly SubscriptionPlanAdminRepositoryInterface $planRepository,
    ) {
    }

    /**
     * @param QueryBuilder<SubscriptionPlan> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->addColumn(
                'pricing_display',
                fn (SubscriptionPlan $plan): string => $this->renderPricingCell($plan),
            )
            ->addColumn(
                'benefits_display',
                fn (SubscriptionPlan $plan): string => $this->renderBenefitsCell($plan),
            )
            ->addColumn(
                'actions',
                fn (SubscriptionPlan $plan): string => $this->renderActionsCell($plan),
            )
            ->rawColumns(['pricing_display', 'benefits_display', 'actions']);
    }

    /**
     * @return QueryBuilder<SubscriptionPlan>
     */
    public function query(): QueryBuilder
    {
        return $this->planRepository->adminListDataTableQuery();
    }

    /**
     * HTML builder for the subscription plans table.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('subscription-plans-table')
            ->columns($this->getColumns())
            ->responsive(true)
            ->parameters(['responsive' => true])
            ->dom('lfrtip')
            ->minifiedAjax()
            ->orderBy(0);
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('name')->title(trans('subscription_plans.columns.plan_name'))->searchable(true),
            Column::computed('pricing_display')
                ->title(trans('subscription_plans.columns.pricing'))
                ->searchable(false)
                ->orderable(false),
            Column::computed('benefits_display')
                ->title(trans('subscription_plans.columns.benefits'))
                ->searchable(false)
                ->orderable(false),
            Column::computed('actions')
                ->title(trans('common.actions'))
                ->searchable(false)
                ->orderable(false),
        ];
    }

    private function renderPricingCell(SubscriptionPlan $plan): string
    {
        return view('admin.subscription-plans.datatables.pricing', ['plan' => $plan])->render();
    }

    private function renderBenefitsCell(SubscriptionPlan $plan): string
    {
        $lines = SubscriptionPlanPricingMath::benefitLines((int) ($plan->free_workshops ?? 0));

        return view('admin.subscription-plans.datatables.benefits', ['lines' => $lines])->render();
    }

    private function renderActionsCell(SubscriptionPlan $plan): string
    {
        return view('admin.subscription-plans.datatables.actions', [
            'planUuid' => (string) $plan->uuid,
        ])->render();
    }
}
