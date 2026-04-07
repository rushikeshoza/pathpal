<?php declare (strict_types = 1);

namespace App\Repositories;

use App\Models\PrivateMessage;
use App\Models\User;
use App\Models\UserConnection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Handles read queries for conversation participants and sidebar listings.
 */
class ConversationReadRepository
{
    /**
     * Fetch connected users visible in the DM sidebar, excluding blocked users.
     * @param int $authId
     * @return Collection<int, \stdClass>|Collection<TKey, TValue>
     */
    public function getSidebarUsers(int $authId): Collection
    {
        $connectedUserIds = UserConnection::query()
            ->where(fn(Builder $query) => $this->applyConnectionScope($query, $authId))
            ->orderByDesc('connected_at')
            ->get(['user_one', 'user_two'])
            ->map(function (UserConnection $connection) use ($authId): int {
                return (int) ($connection->user_one === $authId
                        ? $connection->user_two
                        : $connection->user_one);
            })
            ->unique()
            ->values();

        if ($connectedUserIds->isEmpty()) {
            return collect();
        }

        $filteredIds = $this->filterBlockedUserIds($authId, $connectedUserIds);

        if ($filteredIds->isEmpty()) {
            return collect();
        }

        $users = User::query()
            ->with('photos')
            ->whereIn('id', $filteredIds)
            ->get()
            ->keyBy('id');

        return $filteredIds
            ->map(fn(int $userId) => $users->get($userId))
            ->filter()
            ->values();
    }

    /**
     * Fetch paginated connected users visible in the DM sidebar.
     * @param int $authId
     * @param int $perPage
     * @param int $page
     * @param mixed $search
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getPaginatedSidebarUsers(
        int $authId,
        int $perPage = 10,
        int $page = 1,
        ?string $search = null
    ): LengthAwarePaginator {
        $latestMessageSubquery = PrivateMessage::query()
            ->select('created_at')
            ->where(function ($query) use ($authId) {
                $query->where('sender_id', $authId)
                    ->whereColumn('receiver_id', 'users.id');
            })
            ->orWhere(function ($query) use ($authId) {
                $query->where('receiver_id', $authId)
                    ->whereColumn('sender_id', 'users.id');
            })
            ->orderByDesc('created_at')
            ->limit(1);

        $query = User::query()
            ->select('users.*')
            ->selectSub($latestMessageSubquery, 'latest_message_at')
            ->join('user_connections', function ($join) use ($authId) {
                $join->on(function ($query) use ($authId) {
                    $query->on('user_connections.user_one', '=', 'users.id')
                        ->where('user_connections.user_two', '=', $authId);
                })->orOn(function ($query) use ($authId) {
                    $query->on('user_connections.user_two', '=', 'users.id')
                        ->where('user_connections.user_one', '=', $authId);
                });
            })
            ->where('users.id', '!=', $authId);

        $this->applySidebarBlockFilter($query, $authId);
        $this->applySidebarSearchFilter($query, $search);

        return $query
            ->orderByRaw('latest_message_at DESC NULLS LAST')
            ->orderByDesc('user_connections.connected_at')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Limit a connection query to rows that include the authenticated user.
     * @param Builder $query
     * @param int $authId
     * @return void
     */
    private function applyConnectionScope(Builder $query, int $authId): void
    {
        $query->where('user_one', $authId)
            ->orWhere('user_two', $authId);
    }

    /**
     * Exclude blocked users from the sidebar query.
     * @param Builder $query
     * @param int $authId
     * @return void
     */
    private function applySidebarBlockFilter(Builder $query, int $authId): void
    {
        $query->whereNotExists(function ($blockQuery) use ($authId) {
            $blockQuery->select(DB::raw(1))
                ->from('user_blocks')
                ->where(function ($query) use ($authId) {
                    $query->where('blocker_user_id', $authId)
                        ->whereColumn('blocked_user_id', 'users.id');
                })
                ->orWhere(function ($query) use ($authId) {
                    $query->where('blocked_user_id', $authId)
                        ->whereColumn('blocker_user_id', 'users.id');
                });
        });
    }

    /**
     * Apply the optional sidebar search filter.
     * @param Builder $query
     * @param mixed $search
     * @return void
     */
    private function applySidebarSearchFilter(Builder $query, ?string $search): void
    {
        if ($search === null || $search === '') {
            return;
        }

        $term = '%' . $search . '%';

        $query->where(function (Builder $searchQuery) use ($term) {
            $searchQuery->whereRaw('users.first_name ILIKE ?', [$term])
                ->orWhereRaw('users.last_name ILIKE ?', [$term])
                ->orWhereRaw(
                    "trim(coalesce(users.first_name, '') || ' ' || coalesce(users.last_name, '')) ILIKE ?",
                    [$term]
                );
        });
    }

    /**
     * Remove blocked user IDs from a collection of sidebar user IDs.
     * @param int $authId
     * @param Collection $userIds
     * @return Collection<int, int>
     */
    private function filterBlockedUserIds(int $authId, Collection $userIds): Collection
    {
        $blockedIds = DB::table('user_blocks')
            ->where('blocker_user_id', $authId)
            ->orWhere('blocked_user_id', $authId)
            ->get(['blocker_user_id', 'blocked_user_id'])
            ->flatMap(fn($row) => [(int) $row->blocker_user_id, (int) $row->blocked_user_id])
            ->filter(fn(int $id) => $id !== $authId)
            ->unique()
            ->all();

        return $userIds
            ->filter(fn(int $id) => ! in_array($id, $blockedIds, true))
            ->values();
    }
}
