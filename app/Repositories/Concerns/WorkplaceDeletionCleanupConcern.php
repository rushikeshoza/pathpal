<?php declare(strict_types=1);

namespace App\Repositories\Concerns;

use App\Enums\UserStatusEnum;
use App\Models\User;
use App\Models\WorkplaceEmployee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

trait WorkplaceDeletionCleanupConcern
{
    /**
     * @return array<int, string>
     */
    abstract protected function workplaceUserAccountTypes(): array;

    /**
     * Bulk update related workplace users for deletion cleanup.
     *
     * @param int $workplaceId
     * @return int
     */
    public function workplaceUsersDeactivateAndPrefix(int $workplaceId): int
    {
        $deletedAt = now()->toDateTimeString();

        return User::withTrashed()
            ->where('workplace_id', $workplaceId)
            ->whereIn('account_type', $this->workplaceUserAccountTypes())
            ->where(function (Builder $query): void {
                $query
                    ->whereNull('deleted_at')
                    ->orWhere('status', '!=', UserStatusEnum::INACTIVE->value)
                    ->orWhere('email', 'not like', 'del+%');
            })
            ->update([
                'status' => UserStatusEnum::INACTIVE->value,
                'email' => DB::raw("CASE WHEN email LIKE 'del+%' THEN email ELSE concat('del+', email) END"),
                'deleted_at' => DB::raw("COALESCE(deleted_at, '{$deletedAt}')"),
                'updated_at' => $deletedAt,
            ]);
    }

    /**
     * Run post-delete cleanup for workplace users and employees.
     *
     * @param int $workplaceId
     * @return array{updated_users:int,soft_deleted_employees:int}
     */
    public function workplaceUserDelete(int $workplaceId): array
    {
        $updatedUsers = $this->workplaceUsersDeactivateAndPrefix($workplaceId);
        $softDeletedEmployees = $this->softDeleteWorkplaceEmployees($workplaceId);

        return [
            'updated_users' => $updatedUsers,
            'soft_deleted_employees' => $softDeletedEmployees,
        ];
    }

    /**
     * Prefix employee emails and soft delete workplace employee rows.
     *
     * @param int $workplaceId
     * @return int
     */
    public function softDeleteWorkplaceEmployees(int $workplaceId): int
    {
        $deletedAt = now()->toDateTimeString();

        return WorkplaceEmployee::query()
            ->where('workplace_id', $workplaceId)
            ->whereNull('deleted_at')
            ->update([
                'email' => DB::raw("CASE WHEN email LIKE 'del+%' THEN email ELSE concat('del+', email) END"),
                'deleted_at' => $deletedAt,
                'updated_at' => $deletedAt,
            ]);
    }
}
