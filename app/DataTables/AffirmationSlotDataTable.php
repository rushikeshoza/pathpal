<?php

declare(strict_types=1);

// app/DataTables/AffirmationSlotDataTable.php

namespace App\DataTables;

use App\Enums\AffirmationCanonicalType;
use App\Models\AffirmationSlot;
use App\Services\AffirmationSlotService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

/**
 * Admin listing for affirmation slots.
 */
class AffirmationSlotDataTable extends DataTable
{
    /**
     * @param AffirmationSlotService $slotService
     */
    public function __construct(protected AffirmationSlotService $slotService)
    {
    }

    /**
     * @param QueryBuilder $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->addColumn(
                'affirmation_type',
                function (AffirmationSlot $slot) {
                    return $slot->affirmation !== null ? (string) $slot->affirmation->type : '-';
                }
            )
            ->addColumn(
                'actions',
                function (AffirmationSlot $slot) {
                    return view('admin.affirmation-slot.actions')->with('slotUuid', $slot->uuid);
                }
            )
            ->editColumn(
                'slot_type',
                function (AffirmationSlot $slot) {
                    return match ($slot->slot_type) {
                        'PRE_RECORDED' => trans('affirmationSlot.slot_type_pre_recorded'),
                        'LIVE' => trans('affirmationSlot.slot_type_live'),
                        default => $slot->slot_type !== null ? (string) $slot->slot_type : '-',
                    };
                }
            )
            ->editColumn(
                'start_time',
                function (AffirmationSlot $slot) {
                    return $this->slotService->formatSlotInstantForDisplay($slot->start_time, $slot->timezone);
                }
            )
            ->editColumn(
                'end_time',
                function (AffirmationSlot $slot) {
                    return $this->slotService->formatSlotInstantForDisplay($slot->end_time, $slot->timezone);
                }
            )
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        $query = $this->slotService->getSlotsQuery()->with(['affirmation:id,type']);

        $filterType = request('affirmation_type');
        if ($filterType !== null && $filterType !== '') {
            $canonical = AffirmationCanonicalType::tryFromRouteValue((string) $filterType);
            if ($canonical !== null) {
                $dbType = $canonical->toDatabaseType();
                $query->whereHas('affirmation', static function ($q) use ($dbType) {
                    $q->where('type', $dbType);
                });
            }
        }

        return $query;
    }

    /**
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId('affirmation-slots-table')->columns($this->getColumns())->dom('lfrtip')
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('uuid')->title(trans('affirmationSlot.slot_id'))->searchable(true),
            Column::make('affirmation_type')->title(trans('affirmation.type'))->searchable(false)->orderable(false),
            Column::make('slot_type')->title(trans('affirmationSlot.slot_type'))->searchable(true),
            Column::make('start_time')->title(trans('affirmationSlot.start_time'))->searchable(false),
            Column::make('end_time')->title(trans('affirmationSlot.end_time'))->searchable(false),
            Column::make('status')->title(trans('common.status'))->searchable(true),
            Column::make('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}
