<?php declare(strict_types=1);

namespace App\Enums;

/**
 * Enum representing the compliance status of a user.
 */
enum ComplianceStatusEnum: string
{
    /**
     * User's KYC is pending. This is the default status.
     */
    case KYC_PENDING = 'KYC_PENDING';

    /**
     * User's KYC has been successfully completed.
     */
    case KYC_DONE = 'KYC_DONE';

    /**
     * User is currently on onboarding step 1.
     */
    case ON_BOARD_STEP_1 = 'ON_BOARD_STEP_1';

    /**
     * User is currently on onboarding step 2.
     */
    case ON_BOARD_STEP_2 = 'ON_BOARD_STEP_2';

    /**
     * User is currently on onboarding step 3.
     */
    case ON_BOARD_STEP_3 = 'ON_BOARD_STEP_3';

    /**
     * User is currently on onboarding step 3.1 (Photos Screen).
     */
    case ON_BOARD_STEP_3_1 = 'ON_BOARD_STEP_3_1';

    /**
     * User is currently on onboarding step 4.
     */
    case ON_BOARD_STEP_4 = 'ON_BOARD_STEP_4';

    /**
     * User has successfully completed all onboarding steps.
     */
    case ON_BOARD_COMPLETED = 'ON_BOARD_COMPLETED';
}
