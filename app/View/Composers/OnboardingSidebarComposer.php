<?php

namespace App\View\Composers;

use App\Services\UserProfileService;
use Illuminate\View\View;

/**
 * Binds data for the onboarding sidebar, including subscription status and trial information.
 */
class OnboardingSidebarComposer
{
    /**
     * @var UserProfileService
     */
    protected UserProfileService $userProfileService;

    /**
     * OnboardingSidebarComposer constructor.
     *
     * @param UserProfileService $userProfileService
     */
    public function __construct(UserProfileService $userProfileService)
    {
        $this->userProfileService = $userProfileService;
    }

    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view): void
    {
        $user = auth()->user();

        if (!$user) {
            $view->with('showUpgradeCard', false);
            $view->with('trialDays', 0);
            return;
        }

        $view->with('showUpgradeCard', $user->shouldShowUpgradeCard());
        $view->with('trialDays', $this->userProfileService->getRemainingTrialDays($user));
    }
}
