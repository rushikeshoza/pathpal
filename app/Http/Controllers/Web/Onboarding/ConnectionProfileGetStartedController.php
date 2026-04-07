<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Onboarding;

use App\Enums\ComplianceStatusEnum;
use App\Enums\GenderPreferenceEnum;
use App\Enums\RelationshipTypeEnum;
use App\Enums\SexualityEnum;
use App\Helpers\ComplianceHelper;
use App\Http\Controllers\Web\FrontendBaseController;
use App\Http\Requests\Web\Onboarding\Step4Request;
use App\Models\UserProfile;
use App\Services\Web\Onboarding\OnboardingService;
use App\DTO\Web\Onboarding\OnboardingStep4DTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Redirect;
use Throwable;
use Illuminate\View\View;

/**
 * Class ConnectionProfileGetStartedController
 *
 * Handles Step 4 (Get Started) of the Connection Profile onboarding.
 */
class ConnectionProfileGetStartedController extends FrontendBaseController
{
    /**
     * @param OnboardingService $service
     * @param ComplianceHelper  $complianceHelper
     */
    public function __construct(
        private readonly OnboardingService $service,
        private readonly ComplianceHelper $complianceHelper,
    ) {
        $this->moduleName = 'Connection Profile Get Started';
    }

    /**
     * Show Step 4 (Get Started) of the Connection Profile onboarding.
     *
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function step4(Request $request): View|RedirectResponse
    {
        try {
            $user = $request->user();

            if ($redirect = $this->complianceHelper->redirectIfNotCompliant(
                $user,
                ComplianceStatusEnum::ON_BOARD_STEP_3_1
            )) {
                return $redirect;
            }

            $profile = $this->service->getProfile($user) ?? new UserProfile(['user_id' => $user->id]);
            $sexualities = SexualityEnum::cases();
            $genderPreferences = GenderPreferenceEnum::cases();
            $relationshipTypes = RelationshipTypeEnum::cases();

            return view('frontend.onboarding.step4', compact(
                'profile',
                'sexualities',
                'genderPreferences',
                'relationshipTypes'
            ));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'onboarding.step3');
        }
    }

    /**
     * Store Step 4 (Get Started) data and redirect to Suggested Profiles.
     *
     * @param Step4Request $request
     * @return RedirectResponse
     */
    public function storeStep4(Step4Request $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $this->service->saveStep4($request->user(), OnboardingStep4DTO::fromArray($request->validated()));

            FacadesDB::commit();

            return Redirect::route($this->frontendRoutePrefix . 'community.suggested.profiles');
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return Redirect::route($this->frontendRoutePrefix . 'onboarding.get.started')
                ->with('error', trans('common.something_went_wrong'))
                ->withInput();
        }
    }
}
