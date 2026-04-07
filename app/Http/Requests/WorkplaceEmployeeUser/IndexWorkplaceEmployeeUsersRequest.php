<?php declare(strict_types=1);

namespace App\Http\Requests\WorkplaceEmployeeUser;

use App\DTO\Workplace\WorkplaceEmployeeUsersListFilterDTO;
use App\Models\AdminUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Query parameters for the workplace employee users admin DataTable (index + AJAX).
 */
class IndexWorkplaceEmployeeUsersRequest extends FormRequest
{
    /**
     * Allowed subscription filter values; must stay in sync with WorkplaceEmployeeSubscriptionFilterEnum cases.
     *
     * @see \App\Enums\WorkplaceEmployeeSubscriptionFilterEnum
     * @var list<string>
     */
    private const SUBSCRIPTION_FILTER_VALUES = ['unassigned', 'TIER_10', 'TIER_15'];

    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * Builds list filters from the current query and route context (soft-invalid values become null).
     *
     * @param int|null $routeWorkplaceId Active workplace id when URL is scoped by workplace UUID.
     * @return WorkplaceEmployeeUsersListFilterDTO
     */
    public function toListFilterDto(?int $routeWorkplaceId): WorkplaceEmployeeUsersListFilterDTO
    {
        $admin = Auth::guard('admin')->user();
        $adminUser = $admin instanceof AdminUser ? $admin : null;

        $validatedWorkplaceId = $this->softValidateWorkplaceId($this->query('workplace_id'));
        $subscriptionValue = $this->softValidateSubscriptionFilter($this->query('subscription_filter'));
        $workplaceId = $this->resolveListingWorkplaceId(
            $validatedWorkplaceId,
            $routeWorkplaceId,
            $this->query->has('workplace_id'),
            $adminUser,
        );

        return new WorkplaceEmployeeUsersListFilterDTO($workplaceId, $subscriptionValue);
    }

    /**
     * @param int|null $validatedWorkplaceFilter
     * @param int|null $routeWorkplaceId
     * @param bool     $workplaceIdQueryPresent
     * @param AdminUser|null $admin
     * @return int|null
     */
    private function resolveListingWorkplaceId(
        ?int $validatedWorkplaceFilter,
        ?int $routeWorkplaceId,
        bool $workplaceIdQueryPresent,
        ?AdminUser $admin,
    ): ?int {
        if ($admin !== null && !$admin->can('users-list')) {
            return $routeWorkplaceId ?? $validatedWorkplaceFilter;
        }

        if ($routeWorkplaceId !== null && !$workplaceIdQueryPresent) {
            return $routeWorkplaceId;
        }

        return $validatedWorkplaceFilter;
    }

    /**
     * @param mixed $raw
     * @return int|null
     */
    private function softValidateWorkplaceId(mixed $raw): ?int
    {
        if ($raw === null || $raw === '') {
            return null;
        }

        $validator = Validator::make(
            ['workplace_id' => $raw],
            [
                'workplace_id' => [
                    'integer',
                    Rule::exists('workplaces', 'id')->whereNull('deleted_at'),
                ],
            ],
        );

        if ($validator->fails()) {
            return null;
        }

        return (int) $validator->validated()['workplace_id'];
    }

    /**
     * @param mixed $raw
     * @return string|null
     */
    private function softValidateSubscriptionFilter(mixed $raw): ?string
    {
        if ($raw === null || $raw === '') {
            return null;
        }

        $validator = Validator::make(
            ['subscription_filter' => $raw],
            [
                'subscription_filter' => [
                    'string',
                    Rule::in(self::SUBSCRIPTION_FILTER_VALUES),
                ],
            ],
        );

        if ($validator->fails()) {
            return null;
        }

        return (string) $validator->validated()['subscription_filter'];
    }
}
