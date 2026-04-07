<?php

declare(strict_types=1);

// app/Repositories/WorkplaceEmployeeUser/WorkplaceEmployeeUserListingRepository.php

namespace App\Repositories\WorkplaceEmployeeUser;

use App\DTO\Workplace\WorkplaceEmployeeUsersListFilterDTO;
use App\Models\WorkplaceEmployee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Listing query builder for workplace employee users (admin).
 */
final class WorkplaceEmployeeUserListingRepository
{
    private const ACCOUNT_TYPE = 'WORKPLACE';
    private const ROSTER_TABLE = 'workplace_employees';
    private const SUFFIX_WORKPLACE_ID = '.workplace_id';
    private const SUFFIX_USER_ID = '.user_id';
    private const SUBSCRIPTION_FILTER_UNASSIGNED_VALUE = 'unassigned';

    /**
     * @return Builder<WorkplaceEmployee>
     */
    public function listingQuery(): Builder
    {
        $we = self::ROSTER_TABLE;
        $u = 'users';

        $query = WorkplaceEmployee::query()
            ->select([
                $we . '.id',
                $we . '.uuid as roster_uuid',
                $we . '.email as roster_email',
                $we . self::SUFFIX_WORKPLACE_ID,
                $we . '.created_at',
                $u . '.uuid',
                $u . '.first_name',
                $u . '.last_name',
                $u . '.status',
                'workplaces.name as workplace_name',
                'workplaces.subscription_plan as workplace_subscription_plan',
                'workplaces.subscription_start as workplace_subscription_start',
                'workplaces.subscription_end as workplace_subscription_end',
                DB::raw('COALESCE(' . $u . '.email, ' . $we . '.email) as email'),
            ])
            ->leftJoin('workplaces', 'workplaces.id', '=', $we . self::SUFFIX_WORKPLACE_ID);

        $this->joinLinkedWorkplaceUserAccounts($query);

        return $query->orderByDesc($we . '.created_at');
    }

    /**
     * @param Builder<WorkplaceEmployee> $query
     */
    public function applyListingFilters(Builder $query, WorkplaceEmployeeUsersListFilterDTO $filters): void
    {
        $this->scopeListingByWorkplaceId($query, $filters->workplaceId);
        $this->scopeListingBySubscriptionFilter($query, $filters->subscriptionFilterValue);
    }

    /**
     * @param Builder<WorkplaceEmployee> $query
     */
    private function joinLinkedWorkplaceUserAccounts(Builder $query): void
    {
        $we = self::ROSTER_TABLE;
        $u = 'users';

        $query->leftJoin($u, function ($join) use ($we, $u): void {
            $join->whereNull($u . '.deleted_at')
                ->where($u . '.account_type', '=', self::ACCOUNT_TYPE)
                ->where(function ($w) use ($we, $u): void {
                    $w->where(function ($a) use ($we, $u): void {
                        $a->whereNotNull($we . self::SUFFIX_USER_ID)
                            ->whereColumn($u . '.id', $we . self::SUFFIX_USER_ID);
                    })->orWhere(function ($b) use ($we, $u): void {
                        $b->whereNull($we . self::SUFFIX_USER_ID)
                            ->whereColumn($u . self::SUFFIX_WORKPLACE_ID, $we . self::SUFFIX_WORKPLACE_ID)
                            ->whereRaw(
                                'LOWER(TRIM(' . $u . '.email)) = LOWER(TRIM(' . $we . '.email))',
                            );
                    });
                });
        });
    }

    /**
     * @param Builder<WorkplaceEmployee> $query
     */
    private function scopeListingByWorkplaceId(Builder $query, ?int $workplaceId): void
    {
        if ($workplaceId === null) {
            return;
        }

        $query->where(self::ROSTER_TABLE . self::SUFFIX_WORKPLACE_ID, $workplaceId);
    }

    /**
     * @param Builder<WorkplaceEmployee> $query
     */
    private function scopeListingBySubscriptionFilter(Builder $query, ?string $subscriptionFilterValue): void
    {
        if ($subscriptionFilterValue === null) {
            return;
        }

        if ($subscriptionFilterValue === self::SUBSCRIPTION_FILTER_UNASSIGNED_VALUE) {
            $query->whereNull('workplaces.subscription_plan');

            return;
        }

        $query->where('workplaces.subscription_plan', $subscriptionFilterValue);
    }
}

