<?php

namespace App\DataTables;

use App\Models\Coach;
use App\Services\CoachService;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class CoachDataTable extends DataTable
{
    /**
     * @var CoachService The service for handling coach operations.
     */
    protected $coachService;

    /**
     * CoachDataTable constructor
    * @param CoachService $coachService. The service for handling coach related operations.
     */
    public function __construct(CoachService $coachService)
    {
        $this->coachService = $coachService;
    }

    /**
     * Build the DataTable class.
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return DataTables::eloquent($query)
            ->addColumn(
                'specialities',
                fn (Coach $coach): string => $this->formatSpecialitiesCell($coach)
            )
            ->addColumn(
                "total_workshops_assigned",
                function (Coach $coach) {
                    return (string) ($coach->workshops_count ?? 0);
                }
            )
            ->addColumn(
                "actions",
                function (Coach $coach) {
                    return view("admin.coach.actions")->with("coachUuid", $coach->uuid);
                }
            )
            ->editColumn(
                "profile_image",
                function (Coach $coach) {
                    $imageUrl = $this->coachService->getProfileImageUrl(
                        isset($coach->getAttributes()['profile_image'])
                            ? (string) $coach->getAttributes()['profile_image']
                            : null
                    );
                    if ($imageUrl === null) {
                        return '-';
                    }

                    return '<img src="' . e($imageUrl) . '" alt="' . e($coach->coach_name) .
                        '" style="width:40px;height:40px;border-radius:50%;object-fit:cover;" />';
                }
            )
            ->editColumn(
                "average_rating",
                function (Coach $coach) {
                    $averageRating = $coach->rating_average ?? 0;
                    return number_format((float) $averageRating, 2);
                }
            )
            ->editColumn(
                "created_at",
                function (Coach $coach) {
                    return $coach->created_at->format("Y-m-d H:i:s");
                }
            )
            ->editColumn(
                "updated_at",
                function (Coach $coach) {
                    return $coach->updated_at->format("Y-m-d H:i:s");
                }
            )
            ->rawColumns(['profile_image', 'actions', 'specialities']);
    }

    /**
     * Single-line ellipsis in the grid; full list on hover via native title tooltip.
     */
    private function formatSpecialitiesCell(Coach $coach): string
    {
        $full = $coach->specialities->pluck('name')->filter()->implode(', ');
        if ($full === '') {
            return '-';
        }

        return '<span class="d-inline-block text-truncate align-middle" style="max-width: 14rem;" title="'
            . e($full)
            . '">'
            . e($full)
            . '</span>';
    }

    /**
     * Get the query source of coach data table.
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        $query = $this->coachService
            ->getCoachesQuery()
            ->with(['specialities:id,name'])
            ->withCount('workshops')
            ->withAvg('workshopReviews as rating_average', 'coach_rating');

        $specialityId = request('speciality_id');

        if (! empty($specialityId)) {
            $query->whereHas('specialities', function ($specialityQuery) use ($specialityId) {
                $specialityQuery->where('specialities.id', $specialityId);
            });
        }

        return $query;
    }

    /**
     * Coach HTML builder.
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()->setTableId("coaches-table")->columns($this->getColumns())->dom("lfrtip")
            ->minifiedAjax()->orderBy(0);
    }

    /**
     * Get the coach data table columns definition.
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make("uuid")->title(trans("coach.coach_id"))->searchable(true),
            Column::make("coach_name")->title(trans("coach.name"))->searchable(true),
            Column::make("profile_image")->title(trans("common.profile_image"))->searchable(false)->orderable(false),
            Column::make('specialities')
                ->title(trans('speciality.module_name_plural'))
                ->searchable(false)
                ->orderable(false)
                ->width('14rem'),
            Column::make("average_rating")->title(trans("coach.average_rating"))->searchable(false),
            Column::make("total_workshops_assigned")->title(trans("coach.total_workshops_assigned"))->searchable(false),
            Column::make("created_at")->title(trans("common.created_at"))->searchable(false),
            Column::make("actions")->title(trans("common.actions"))->searchable(false)->orderable(false),
        ];
    }
}
