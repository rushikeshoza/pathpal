<?php declare(strict_types=1);

// app/DataTables/UserReportDataTable.php

namespace App\DataTables;

use App\Models\UserReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Services\AdminUserReportService;

final class UserReportDataTable extends DataTable
{
    private readonly AdminUserReportService $service;

    public function __construct(AdminUserReportService $service)
    {
        $this->service = $service;
    }

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query
     * @return DataTableAbstract
     */
    public function dataTable(QueryBuilder $query): DataTableAbstract
    {
        return DataTables::eloquent($query)
            ->addColumn('reported_user', 
                fn (UserReport $report): string => $this->formatUserDisplay($report->reportedUser))
            ->addColumn('reporter_name', fn (UserReport $report): string => $this->formatUserDisplay($report->reporter))
            ->editColumn('comments', fn (UserReport $report): string => $this->formatComments($report))
            ->editColumn('created_at', fn (UserReport $report): string => $this->formatCreatedAt($report))
            ->addColumn('actions', fn (UserReport $report) => $this->renderActions($report))
            ->filterColumn('reported_user', function ($q, $keyword): void {
                $this->applyUserRelationFilter($q, $keyword, 'reportedUser');
            })
            ->filterColumn('reporter_name', function ($q, $keyword): void {
                $this->applyUserRelationFilter($q, $keyword, 'reporter');
            })
            ->rawColumns(['actions']);
    }

    /**
     * Build the query source of dataTable.
     *
     * @return QueryBuilder
     */
    public function query(): QueryBuilder
    {
        return $this->service
            ->getReportsQuery()
            ->select('user_reports.*');
    }

    /**
     * Optional method if you want to use the html builder for report listing.
     *
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('user-report-table')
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
            Column::computed('reported_user')
                ->title(trans('reported-user.reported_user'))
                ->orderable(false)
                ->searchable(true),
            Column::computed('reporter_name')
                ->title(trans('reported-user.reporter_name'))
                ->orderable(false)
                ->searchable(true),
            Column::make('comments')
                ->title(trans('reported-user.issue_description')),
            Column::make('created_at')
                ->title(trans('common.created_at')),
            Column::computed('actions')
                ->title(trans('common.actions'))
                ->exportable(false)
                ->printable(false)
                ->width(80)
                ->addClass('text-center'),
        ];
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['%', '_'], ['\\%', '\\_'], $value);
    }

    /**
     * @param User|null $user
     * @return string
     */
    private function formatUserDisplay(?User $user): string
    {
        if ($user === null) {
            return '-';
        }

        $name = trim((string) $user->first_name . ' ' . (string) $user->last_name);
        $label = $name !== '' ? $name : (string) ($user->email ?? '-');

        return e($label);
    }

    /**
     * @param UserReport $report
     * @return string
     */
    private function formatComments(UserReport $report): string
    {
        $text = trim((string) ($report->comments ?? ''));

        return $text !== '' ? e($text) : '-';
    }

    /**
     * @param UserReport $report
     * @return string
     */
    private function formatCreatedAt(UserReport $report): string
    {
        return $report->created_at !== null ? $report->created_at->format('Y-m-d H:i:s') : '-';
    }

    /**
     * @param UserReport $report
     * @return mixed
     */
    private function renderActions(UserReport $report): mixed
    {
        return view('admin.reported-user.actions')->with([
            'reportUuid' => (string) $report->uuid,
        ]);
    }

    /**
     * @param mixed $query
     * @param mixed $keyword
     * @param string $relation
     * @return void
     */
    private function applyUserRelationFilter(mixed $query, mixed $keyword, string $relation): void
    {
        $kw = is_string($keyword) ? trim($keyword) : '';
        if ($kw === '') {
            return;
        }

        $like = '%' . $this->escapeLike($kw) . '%';
        $query->orWhereHas($relation, function ($userQ) use ($like): void {
            $userQ->where(function ($q) use ($like): void {
                $q->where('first_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like)
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", [$like])
                    ->orWhere('email', 'like', $like);
            });
        });
    }
}

