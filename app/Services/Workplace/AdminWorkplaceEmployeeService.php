<?php declare(strict_types=1);

namespace App\Services\Workplace;

use App\Contracts\WorkplaceEmployeeRepository;
use App\Models\User;
use App\Models\Workplace;
use App\Models\WorkplaceEmployee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * Admin presentation and query coordination for workplace employee roster rows.
 */
class AdminWorkplaceEmployeeService
{
    private const DATE_DISPLAY_FORMAT = 'Y-m-d';

    /**
     * @param WorkplaceEmployeeRepository $workplaceEmployeeRepository Roster persistence.
     */
    public function __construct(
        private readonly WorkplaceEmployeeRepository $workplaceEmployeeRepository,
    ) {
    }

    /**
     * @param int $workplaceId Workplace primary key.
     * @return Builder
     */
    public function listingQuery(int $workplaceId): Builder
    {
        return $this->workplaceEmployeeRepository->getAdminListingQueryForWorkplace($workplaceId);
    }

    /**
     * @param int $workplaceId Workplace primary key.
     * @return int
     */
    public function countActive(int $workplaceId): int
    {
        return $this->workplaceEmployeeRepository->countActiveForWorkplace($workplaceId);
    }

    /**
     * Guard manual/CSV import: duplicate emails are rejected with a validation message.
     *
     * @param int    $workplaceId Active workplace id.
     * @param string $email       Email to register on the roster.
     * @return void
     * @throws ValidationException When the email is already on the roster.
     */
    public function assertEmailNotAlreadyOnRoster(int $workplaceId, string $email): void
    {
        if ($this->workplaceEmployeeRepository->isEmployeeEmailValid($workplaceId, $email)) {
            throw ValidationException::withMessages([
                'email' => [trans('workplace.employee_messages.duplicate_email')],
            ]);
        }
    }

    /**
     * @param WorkplaceEmployee $employee Roster row with user / userByEmail eager-loaded when possible.
     * @return string
     */
    public function resolveDisplayName(WorkplaceEmployee $employee): string
    {
        $fromLinkedUser = $this->fullNameFromUser($employee->user);
        if ($fromLinkedUser !== '') {
            return $fromLinkedUser;
        }

        $fromEmailMatch = $this->fullNameFromUser($employee->userByEmail);

        return $fromEmailMatch !== '' ? $fromEmailMatch : '-';
    }

    /**
     * @param Workplace|null $workplace Workplace relation from roster row.
     * @return string
     */
    public function formatWorkplaceSubscriptionSummary(?Workplace $workplace): string
    {
        if ($workplace === null) {
            return '-';
        }

        $segments = $this->subscriptionSegments($workplace);

        return $segments !== [] ? implode(' · ', $segments) : '-';
    }

    /**
     * Signup complete when a non-deleted user shares the same email (see repository withExists).
     *
     * @param WorkplaceEmployee $employee Roster row.
     * @return bool
     */
    public function hasCompletedSignup(WorkplaceEmployee $employee): bool
    {
        return (bool) ($employee->user_by_email_exists ?? false);
    }

    /**
     * @param User|null $user User model or null.
     * @return string
     */
    private function fullNameFromUser(?User $user): string
    {
        if ($user === null) {
            return '';
        }

        return trim(
            sprintf(
                '%s %s',
                (string) ($user->first_name ?? ''),
                (string) ($user->last_name ?? ''),
            ),
        );
    }

    /**
     * @param Workplace $workplace Workplace model.
     * @return array<int, string>
     */
    private function subscriptionSegments(Workplace $workplace): array
    {
        $segments = [];
        $plan = trim((string) ($workplace->subscription_plan ?? ''));
        if ($plan !== '') {
            $segments[] = trans('workplace.employee_fields.subscription_plan_label', ['plan' => $plan]);
        }

        $startLabel = $this->formatOptionalDate($workplace->subscription_start);
        if ($startLabel !== null) {
            $segments[] = trans('workplace.employee_fields.subscription_start_label', ['date' => $startLabel]);
        }

        $endLabel = $this->formatOptionalDate($workplace->subscription_end);
        if ($endLabel !== null) {
            $segments[] = trans('workplace.employee_fields.subscription_end_label', ['date' => $endLabel]);
        }

        return $segments;
    }

    /**
     * @param mixed $value Carbon|string|null Raw subscription date.
     * @return string|null
     */
    private function formatOptionalDate(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof Carbon) {
            return $value->format(self::DATE_DISPLAY_FORMAT);
        }

        $asString = trim((string) $value);

        return $asString !== '' ? $asString : null;
    }
}
