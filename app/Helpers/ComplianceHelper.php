<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Enums\ComplianceStatusEnum;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

/**
 * Class ComplianceHelper
 *
 * Provides utility methods for checking and managing user compliance status.
 */
class ComplianceHelper
{
    /**
     * Redirect mapping for each compliance status.
     *
     * @var array<string, string>
     */
    private const STATUS_ROUTE_MAP = [
        ComplianceStatusEnum::KYC_PENDING->value => 'frontend.kyc.info',
        ComplianceStatusEnum::KYC_DONE->value => 'frontend.onboarding.step1',
        ComplianceStatusEnum::ON_BOARD_STEP_1->value => 'frontend.onboarding.step1',
        ComplianceStatusEnum::ON_BOARD_STEP_2->value => 'frontend.onboarding.step2',
        ComplianceStatusEnum::ON_BOARD_STEP_3->value => 'frontend.onboarding.step3',
        ComplianceStatusEnum::ON_BOARD_STEP_3_1->value => 'frontend.onboarding.profile.photos',
        ComplianceStatusEnum::ON_BOARD_STEP_4->value => 'frontend.onboarding.get.started',
        ComplianceStatusEnum::ON_BOARD_COMPLETED->value => 'frontend.dashboard',
    ];

    /**
     * Check if the user is allowed to access the specific onboarding step.
     * Force redirects to the pending step if they try to skip ahead.
     *
     * @param  User  $user
     * @param  ComplianceStatusEnum  $requiredStatus
     * @return RedirectResponse|null
     */
    public function redirectIfNotCompliant(User $user, ComplianceStatusEnum $requiredStatus): ?RedirectResponse
    {
        $orderedStatuses = [
            ComplianceStatusEnum::KYC_PENDING->value,
            ComplianceStatusEnum::KYC_DONE->value,
            ComplianceStatusEnum::ON_BOARD_STEP_1->value,
            ComplianceStatusEnum::ON_BOARD_STEP_2->value,
            ComplianceStatusEnum::ON_BOARD_STEP_3->value,
            ComplianceStatusEnum::ON_BOARD_STEP_3_1->value,
            ComplianceStatusEnum::ON_BOARD_STEP_4->value,
            ComplianceStatusEnum::ON_BOARD_COMPLETED->value,
        ];

        $userStatus = $user->compliance_status;
        $userIndex = array_search($userStatus, $orderedStatuses, true);
        $requiredIndex = array_search($requiredStatus->value, $orderedStatuses, true);

        if ($userIndex === false || $requiredIndex === false) {
            return Redirect::route('frontend.kyc.info');
        }

        if ($userIndex < $requiredIndex) {
            $pendingRoute = self::STATUS_ROUTE_MAP[$userStatus] ?? 'frontend.dashboard';
            $requiredRoute = self::STATUS_ROUTE_MAP[$requiredStatus->value] ?? '';

            // Only redirect if the pending route is different from where the user is trying to go
            if ($pendingRoute !== $requiredRoute) {
                return Redirect::route($pendingRoute);
            }
        }

        return null;
    }
}
