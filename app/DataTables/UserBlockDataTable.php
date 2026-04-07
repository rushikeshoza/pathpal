<?php declare(strict_types=1);

// app/DataTables/UserBlockDataTable.php

namespace App\DataTables;

use App\Models\User;
use App\Models\UserBlock;
use App\Services\AdminUserBlockService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

final class UserBlockDataTable extends DataTable
{
    private readonly AdminUserBlockService $service;

    public function __construct(AdminUserBlockService $service)
    {
        $this->service = $service;
    }

    public function dataTable(QueryBuilder $query): DataTableAbstract
    {
        return DataTables::eloquent($query)
            ->addColumn('blocked_user', fn (UserBlock $block): string => $this->columnBlockedUser($block))
            ->addColumn('blocked_by', fn (UserBlock $block): string => $this->columnBlockedBy($block))
            ->addColumn('status', fn (): string => $this->columnStatusBadge())
            ->editColumn('created_at', fn (UserBlock $block): string => $this->columnCreatedAt($block))
            ->addColumn('actions', fn (UserBlock $block) => $this->columnActions($block))
            ->filterColumn('blocked_user', function ($query, $keyword): void {
                $this->applyUserRelationFilter($query, $keyword, 'blockedUser');
            })
            ->filterColumn('blocked_by', function ($query, $keyword): void {
                $this->applyUserRelationFilter($query, $keyword, 'blocker');
            })
            ->rawColumns(['status', 'actions']);
    }

    private function columnBlockedUser(UserBlock $block): string
    {
        return $this->formatRelatedUserDisplay($block->blockedUser);
    }

    private function columnBlockedBy(UserBlock $block): string
    {
        return $this->formatRelatedUserDisplay($block->blocker);
    }

    /**
     * @param User|null $user
     */
    private function formatRelatedUserDisplay(?User $user): string
    {
        if (! $user) {
            return '-';
        }

        $name = trim((string) $user->first_name . ' ' . (string) $user->last_name);

        return $name !== '' ? e($name) : e((string) ($user->email ?? '-'));
    }

    private function columnStatusBadge(): string
    {
        return '<span class="badge bg-danger">' . e(trans('blocked-user.status_blocked')) . '</span>';
    }

    private function columnCreatedAt(UserBlock $block): string
    {
        return $block->created_at !== null ? $block->created_at->format('Y-m-d H:i:s') : '-';
    }

    /**
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    private function columnActions(UserBlock $block)
    {
        return view('admin.blocked-user.actions')->with([
            'blockUuid' => (string) $block->uuid,
        ]);
    }

    /**
     * @param mixed  $query
     * @param mixed  $keyword
     * @param string $relation blockedUser|blocker
     */
    private function applyUserRelationFilter($query, $keyword, string $relation): void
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

    public function query(): QueryBuilder
    {
        return $this->service
            ->getBlocksQuery()
            ->select('user_blocks.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('user-block-table')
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
            Column::computed('blocked_user')
                ->title(trans('blocked-user.blocked_user'))
                ->orderable(false)
                ->searchable(true),
            Column::computed('blocked_by')
                ->title(trans('blocked-user.blocked_by'))
                ->orderable(false)
                ->searchable(true),
            Column::computed('status')
                ->title(trans('common.status'))
                ->orderable(false)
                ->searchable(false),
            Column::make('created_at')
                ->title(trans('common.created_at'))
                ->searchable(false),
            Column::computed('actions')
                ->title(trans('common.actions'))
                ->orderable(false)
                ->searchable(false)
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
}

