<?php declare(strict_types=1);

namespace App\DataTables;

use App\Models\Workshop;
use App\Services\AdminWorkshopService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class WorkshopDataTable extends DataTable
{
    private const RATING_DECIMALS = 1;

    public function __construct(private readonly AdminWorkshopService $adminWorkshopService)
    {
    }

    private function shouldShowWorkshopRating(Workshop $workshop): bool
    {
        $status = $this->adminWorkshopService->getBookingStatus($workshop);

        return $status === \App\Enums\WorkshopBookingStatusEnum::Completed->value
            || $status === \App\Enums\WorkshopBookingStatusEnum::Archived->value;
    }

    private function formatAverageRating(Workshop $workshop): string
    {
        if (! $this->shouldShowWorkshopRating($workshop)) {
            return '-';
        }

        $reviewsCount = (int) ($workshop->reviews_count ?? 0);
        if ($reviewsCount === 0 || $workshop->average_rating === null) {
            return '-';
        }

        return number_format(
            (float) $workshop->average_rating,
            self::RATING_DECIMALS,
            '.',
            ''
        );
    }

    private function getReviewsCount(Workshop $workshop): ?int
    {
        if (! $this->shouldShowWorkshopRating($workshop)) {
            return null;
        }

        return (int) ($workshop->reviews_count ?? 0);
    }

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<\App\Models\Workshop> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $dataTable = DataTables::eloquent($query);
        $this->applyColumns($dataTable);
        $this->applyFilters($dataTable);

        return $dataTable->rawColumns(['title', 'category', 'coach_name', 'status', 'featured', 'actions']);
    }

    /**
     * @param EloquentDataTable $dataTable
     * @return void
     */
    private function applyColumns(EloquentDataTable $dataTable): void
    {
        $dataTable->editColumn('title', function (Workshop $workshop): string {
            return $this->formatTitleColumn($workshop);
        })
        ->addColumn('coach_name', function (Workshop $workshop): string {
            return $this->formatCoachNameColumn($workshop);
        })
        ->addColumn('category', function (Workshop $workshop): string {
            return $this->formatCategoryColumn($workshop);
        })
        ->addColumn('date', function (Workshop $workshop): string {
            return $this->formatDateColumn($workshop);
        })
        ->addColumn('time', function (Workshop $workshop): string {
            return $this->formatTimeColumn($workshop);
        })
        ->addColumn('timezone', function (Workshop $workshop): string {
            return $workshop->timezoneRef?->name ?? $workshop->timezone ?? config('app.timezone');
        })
        ->addColumn('participant_count', function (Workshop $workshop): int {
            return (int) ($workshop->participant_count ?? 0);
        })
        ->addColumn('capacity', function (Workshop $workshop): int {
            return (int) ($workshop->max_capacity ?? 0);
        })
        ->addColumn('average_rating', function (Workshop $workshop): string {
            return $this->formatAverageRating($workshop);
        })
        ->addColumn('reviews_count', function (Workshop $workshop): string {
            $reviewsCount = $this->getReviewsCount($workshop);
            return $reviewsCount === null ? '-' : (string) $reviewsCount;
        })
        ->addColumn('status', function (Workshop $workshop): string {
            return $this->formatStatusColumn($workshop);
        })
        ->addColumn('featured', function (Workshop $workshop): string {
            return view('admin.workshop.featured')->with('workshop', $workshop)->render();
        })
        ->addColumn('actions', function (Workshop $workshop): string {
            return view('admin.workshop.actions')->with('workshop', $workshop)->render();
        });
    }

    /**
     * @param EloquentDataTable $dataTable
     * @return void
     */
    private function applyFilters(EloquentDataTable $dataTable): void
    {
        $dataTable->filterColumn('coach_name', function ($query, $keyword): void {
            $query->whereHas('coach', function ($coachQuery) use ($keyword): void {
                $coachQuery->where('coach_name', 'ILIKE', "%{$keyword}%");
            });
        })
        ->filterColumn('category', function ($query, $keyword): void {
            $query->whereHas('category', function ($categoryQuery) use ($keyword): void {
                $categoryQuery->where('name', 'ILIKE', "%{$keyword}%");
            });
        });
    }

    private function formatTitleColumn(Workshop $workshop): string
    {
        $title = (string) ($workshop->title ?? '');
        $safeTitle = e($title);

        return '<span class="workshop-title-ellipsis" title="' . $safeTitle . '">' . $safeTitle . '</span>';
    }

    private function formatCoachNameColumn(Workshop $workshop): string
    {
        $name = (string) ($workshop->coach?->full_name ?? 'Not Available');
        $safe = e($name);

        return '<span class="datatable-ellipsis" title="' . $safe . '">' . $safe . '</span>';
    }

    private function formatCategoryColumn(Workshop $workshop): string
    {
        $name = (string) ($workshop->category?->name ?? '-');
        $safe = e($name);

        return '<span class="datatable-ellipsis" title="' . $safe . '">' . $safe . '</span>';
    }

    private function formatDateColumn(Workshop $workshop): string
    {
        $start = $workshop->start_time;
        if (! $start) {
            return '-';
        }
        $tz = $workshop->timezoneRef?->name ?? $workshop->timezone ?? config('app.timezone');
        return $start->copy()->setTimezone($tz)->format('M d, Y');
    }

    private function formatTimeColumn(Workshop $workshop): string
    {
        if (! $workshop->start_time || ! $workshop->end_time) {
            return '-';
        }

        $tz    = $workshop->timezoneRef?->name ?? $workshop->timezone ?? config('app.timezone');
        $start = $workshop->start_time->copy()->setTimezone($tz);
        $end   = $workshop->end_time->copy()->setTimezone($tz);

        return $start->format('g:i A')
            . ' - '
            . $end->format('g:i A');
    }

    private function formatStatusColumn(Workshop $workshop): string
    {
        $status = (string) $this->adminWorkshopService->getBookingStatus($workshop);
        $map    = [
            \App\Enums\WorkshopBookingStatusEnum::Available->value => 'bg-success text-white',
            \App\Enums\WorkshopBookingStatusEnum::Booked->value    => 'bg-info text-white',
            \App\Enums\WorkshopBookingStatusEnum::Full->value      => 'bg-danger text-white',
            \App\Enums\WorkshopBookingStatusEnum::Completed->value => 'bg-secondary text-white',
            \App\Enums\WorkshopBookingStatusEnum::Archived->value
                => 'badge-workshop-status--archived text-white',
            \App\Enums\WorkshopBookingStatusEnum::Cancelled->value => 'bg-warning text-white',
        ];
        $badge = $map[$status] ?? 'bg-secondary text-white';
        $style = $status === \App\Enums\WorkshopBookingStatusEnum::Archived->value
            ? ' style="background-color:#495057;color:#fff"'
            : '';
        $label = $status === \App\Enums\WorkshopBookingStatusEnum::Full->value
            ? trans('workshop.labels.class_full')
            : $status;

        return '<span class="badge ' . $badge . '"' . $style . '>' . e((string) $label) . '</span>';
    }

    /**
     * Get the query source of workshop data table.
     */
    public function query(): QueryBuilder
    {
        $status = strtolower((string) request()->get('status', 'upcoming'));
        if (! in_array($status, ['upcoming', 'past', 'archived'], true)) {
            $status = 'upcoming';
        }

        $filters = request()->only(['category_id', 'coach_id', 'booking_status', 'workshop_date']);

        return $this->adminWorkshopService->getWorkshopsQuery($status, $filters);
    }

    /**
     * Workshop HTML builder.
     */
    public function html(): HtmlBuilder
    {
        $status = request()->get('status', 'upcoming');
        $ajaxParams = ['status' => $status];
        $coachId = request()->get('coach_id');
        if (! empty($coachId)) {
            $ajaxParams['coach_id'] = $coachId;
        }

        return $this->builder()
            ->setTableId('workshops-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->minifiedAjax(route('admin.workshops.index', $ajaxParams))
            ->orderBy(0, 'desc');
    }

    /**
     * Get the workshop data table columns definition.
     */
    protected function getColumns(): array
    {
        return [
            Column::make('created_at')->visible(false)->searchable(false),
            Column::make('title')
                ->title(trans('workshop.labels.title'))
                ->searchable(true)
                ->addClass('workshop-title-cell'),
            Column::computed('category')
                ->title(trans('workshop.labels.category'))
                ->searchable(true)
                ->orderable(false)
                ->addClass('datatable-ellipsis-cell'),
            Column::computed('coach_name')
                ->title(trans('workshop.labels.coach'))
                ->searchable(true)
                ->addClass('datatable-ellipsis-cell'),
            Column::computed('date')->title(trans('workshop.labels.date'))->searchable(false),
            Column::computed('time')->title(trans('workshop.labels.time'))->searchable(false),
            Column::computed('timezone')->title(trans('workshop.labels.timezone'))->searchable(false),
            Column::computed('participant_count')->title(trans('workshop.labels.participants'))->searchable(false),
            Column::computed('capacity')->title(trans('workshop.labels.capacity'))->searchable(false),
            Column::computed('average_rating')->title(trans('workshop.labels.average_rating'))->searchable(false),
            Column::computed('reviews_count')->title(trans('workshop.labels.reviews_count'))->searchable(false),
            Column::computed('status')->title(trans('workshop.labels.booking_status'))->searchable(false),
            Column::computed('featured')->title(trans('workshop.labels.featured'))->searchable(false)->orderable(false),
            Column::computed('actions')->title(trans('workshop.labels.actions'))->searchable(false)->orderable(false),
        ];
    }
}
