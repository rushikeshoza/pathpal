<?php declare(strict_types=1);

// app/DataTables/MoodHistoryDataTable.php

namespace App\DataTables;

use App\Contracts\IMoodHistoryService;
use App\Enums\MoodEnum;
use App\Support\Admin\MoodHistoryListFilters;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

final class MoodHistoryDataTable extends DataTable
{
    public function __construct(private readonly IMoodHistoryService $service)
    {
    }

    /**
     * @param QueryBuilder $query
     * @return DataTableAbstract
     */
    public function dataTable(QueryBuilder $query): DataTableAbstract
    {
        return DataTables::eloquent($query)
            ->addColumn('employee_name', fn ($row): string => $this->formatEmployeeName($row))
            ->editColumn('email', fn ($row): string => $this->formatEmail($row))
            ->editColumn('workplace_name', fn ($row): string => $this->formatWorkplace($row))
            ->editColumn('mood_date', fn ($row): string => $this->formatMoodDate($row))
            ->editColumn('mood', fn ($row): string => $this->formatMood($row))
            ->filterColumn('employee_name', function (QueryBuilder $builder, mixed $keyword): void {
                $this->applyEmployeeNameSearch($builder, is_string($keyword) ? $keyword : '');
            });
    }

    /**
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        $filters = MoodHistoryListFilters::fromCurrentHttpRequest();

        return $this->service->workplaceEmployeeMoodHistoryQuery($filters)
            ->orderByDesc('mood_history.mood_date')
            ->orderByDesc('mood_history.id');
    }

    /**
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        $ajaxUrl = route('admin.mood-history.index', request()->query());

        return $this->builder()
            ->setTableId('mood-history-table')
            ->columns($this->getColumns())
            ->dom('lfrtip')
            ->minifiedAjax($ajaxUrl)
            ->parameters([
                'pageLength' => 10,
                'language' => [
                    'emptyTable' => trans('mood-history.empty_state'),
                ],
            ])
            ->orderBy(3, 'desc');
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::computed('employee_name')
                ->title(trans('mood-history.employee_name'))
                ->orderable(false)
                ->searchable(true),
            Column::make('email')
                ->title(trans('mood-history.email'))
                ->name('users.email')
                ->orderable(false)
                ->searchable(false),
            Column::make('workplace_name')
                ->title(trans('mood-history.workplace_name'))
                ->name('workplaces.name')
                ->orderable(false)
                ->searchable(true),
            Column::make('mood_date')
                ->title(trans('mood-history.mood_selected_date')),
            Column::make('mood')
                ->title(trans('mood-history.mood')),
        ];
    }

    /**
     * @param mixed $row
     * @return string
     */
    private function formatEmployeeName(mixed $row): string
    {
        $first = isset($row->first_name) ? trim((string) $row->first_name) : '';
        $last = isset($row->last_name) ? trim((string) $row->last_name) : '';
        $full = trim($first . ' ' . $last);

        return $full !== '' ? e($full) : '-';
    }

    /**
     * Search employee display name using users.first_name and users.last_name (joined query).
     *
     * @param QueryBuilder $query
     * @param string $keyword
     * @return void
     */
    private function applyEmployeeNameSearch(QueryBuilder $query, string $keyword): void
    {
        $kw = trim($keyword);
        if ($kw === '') {
            return;
        }

        $like = '%' . $this->escapeLike($kw) . '%';
        $query->where(function ($q) use ($like): void {
            $q->whereRaw(
                "TRIM(COALESCE(users.first_name, '') || ' ' || COALESCE(users.last_name, '')) ILIKE ?",
                [$like]
            )
                ->orWhere('users.first_name', 'ILIKE', $like)
                ->orWhere('users.last_name', 'ILIKE', $like);
        });
    }

    /**
     * @param string $value
     * @return string
     */
    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    /**
     * @param mixed $row
     * @return string
     */
    private function formatEmail(mixed $row): string
    {
        $email = isset($row->email) ? trim((string) $row->email) : '';

        return $email !== '' ? e($email) : '-';
    }

    /**
     * @param mixed $row
     * @return string
     */
    private function formatWorkplace(mixed $row): string
    {
        $name = isset($row->workplace_name) ? trim((string) $row->workplace_name) : '';

        return $name !== '' ? e($name) : '-';
    }

    /**
     * @param mixed $row
     * @return string
     */
    private function formatMoodDate(mixed $row): string
    {
        $raw = $row->mood_date ?? null;
        if ($raw instanceof \DateTimeInterface) {
            $value = $raw->format('Y-m-d');
        } else {
            $value = trim((string) ($raw ?? ''));
        }

        return $value !== '' ? e($value) : '-';
    }

    /**
     * @param mixed $row
     * @return string
     */
    private function formatMood(mixed $row): string
    {
        $raw = $row->mood ?? null;
        if ($raw instanceof MoodEnum) {
            return e($raw->label());
        }

        $value = trim((string) ($raw ?? ''));
        $enum = $value !== '' ? MoodEnum::tryFrom($value) : null;

        return $enum ? e($enum->label()) : '-';
    }
}

