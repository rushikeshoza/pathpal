<?php declare(strict_types=1);

// app/DataTables/AffirmationDataTable.php

namespace App\DataTables;

use App\Enums\AffirmationCanonicalType;
use App\Models\Affirmation;
use App\Services\AffirmationService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

/**
 * Seeded morning/evening affirmations only (no create/delete).
 */
class AffirmationDataTable extends DataTable
{
    /**
     * @param AffirmationService $affirmationService
     */
    public function __construct(protected AffirmationService $affirmationService)
    {
    }

    /**
     * @param QueryBuilder $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->addColumn(
                'coach_name',
                function (Affirmation $affirmation) {
                    return $affirmation->coach !== null ? $affirmation->coach->coach_name : '-';
                }
            )
            ->addColumn(
                'toggle_active',
                function (Affirmation $affirmation) {
                    $canonicalType = AffirmationCanonicalType::routeSegmentFromDatabaseType($affirmation->type);

                    return view('admin.affirmation.partials.toggle', compact('affirmation', 'canonicalType'));
                }
            )
            ->addColumn(
                'actions',
                function (Affirmation $affirmation) {
                    $canonicalType = AffirmationCanonicalType::routeSegmentFromDatabaseType($affirmation->type);

                    return view('admin.affirmation.actions')->with('canonicalType', $canonicalType);
                }
            )
            ->editColumn(
                'background_image',
                function (Affirmation $affirmation) {
                    $raw = $affirmation->getAttributes()['background_image'] ?? null;
                    $imageUrl = $this->affirmationService->getBackgroundImageUrl(
                        $raw !== null && $raw !== '' ? (string) $raw : null
                    );
                    if ($imageUrl === null) {
                        return '-';
                    }

                    return '<img src="' . e($imageUrl) . '" alt="' . e((string) $affirmation->title) .
                        '" style="width:40px;height:40px;object-fit:cover;" />';
                }
            )
            ->editColumn(
                'is_active',
                function (Affirmation $affirmation) {
                    return $affirmation->is_active
                        ? trans('common.active')
                        : trans('common.inactive');
                }
            )
            ->editColumn(
                'created_at',
                function (Affirmation $affirmation) {
                    $created = $affirmation->created_at;

                    return $created !== null ? $created->format('Y-m-d H:i:s') : '-';
                }
            )
            ->rawColumns(['background_image', 'actions', 'toggle_active']);
    }

    /**
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->affirmationService
            ->getAffirmationsQuery()
            ->whereIn('type', [
                AffirmationCanonicalType::Morning->toDatabaseType(),
                AffirmationCanonicalType::Evening->toDatabaseType(),
            ])
            ->with(['coach:id,coach_name']);
    }

    /**
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId('affirmations-table')->columns($this->getColumns())->dom('lfrtip')
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('uuid')->title(trans('affirmation.affirmation_id'))->searchable(true),
            Column::make('type')->title(trans('affirmation.type'))->searchable(true),
            Column::make('title')->title(trans('affirmation.title'))->searchable(true),
            Column::make('background_image')
                ->title(trans('affirmation.background_image'))
                ->searchable(false)
                ->orderable(false),
            Column::make('coach_name')->title(trans('coach.module_name'))->searchable(false)->orderable(false),
            Column::make('is_active')->title(trans('affirmation.is_active'))->searchable(false),
            Column::make('toggle_active')
                ->title(trans('affirmation.toggle_action'))
                ->searchable(false)
                ->orderable(false),
            Column::make('created_at')->title(trans('common.created_at'))->searchable(false),
            Column::make('actions')->title(trans('common.actions'))->searchable(false)->orderable(false),
        ];
    }
}
