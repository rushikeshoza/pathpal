<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Onboarding;

use App\Enums\ComplianceStatusEnum;
use App\Helpers\ComplianceHelper;
use App\Http\Controllers\Web\FrontendBaseController;
use App\Http\Requests\Web\Onboarding\Step1Request;
use App\Http\Requests\Web\Onboarding\Step2Request;
use App\Models\UserProfile;
use App\Services\Web\Onboarding\OnboardingService;
use App\DTO\Web\Onboarding\OnboardingStep1DTO;
use App\DTO\Web\Onboarding\OnboardingStep2DTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Redirect;
use Throwable;
use Illuminate\View\View;

/**
 * Class ConnectionProfileController
 *
 * Controller for the early steps of Connection Profile onboarding.
 */
class ConnectionProfileController extends FrontendBaseController
{
    /**
     * @param OnboardingService $service
     * @param ComplianceHelper  $complianceHelper
     */
    public function __construct(
        private readonly OnboardingService $service,
        private readonly ComplianceHelper $complianceHelper,
    ) {
        $this->moduleName = 'Connection Profile';
    }

    /**
     * Show Step 1 of the Connection Profile onboarding.
     *
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function step1(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($redirect = $this->complianceHelper->redirectIfNotCompliant(
            $user,
            ComplianceStatusEnum::ON_BOARD_STEP_1
        )) {
            return $redirect;
        }

        try {
            $profile = $this->service->getProfile($user) ?? new UserProfile(['user_id' => $user->id]);

            return view('frontend.onboarding.step1', compact('profile'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'path.selection');
        }
    }

    /**
     * Store Step 1 profile data and redirect to Step 2.
     *
     * @param Step1Request $request
     * @return RedirectResponse
     */
    public function storeStep1(Step1Request $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $this->service->saveStep1($request->user(), OnboardingStep1DTO::fromArray($request->validated()));

            FacadesDB::commit();

            return Redirect::route($this->frontendRoutePrefix . 'onboarding.step2');
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'onboarding.step1');
        }
    }

    /**
     * Show Step 2 of the Connection Profile onboarding.
     *
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function step2(Request $request): View|RedirectResponse
    {
        try {
            $user = $request->user();

            if ($redirect = $this->complianceHelper->redirectIfNotCompliant(
                $user,
                ComplianceStatusEnum::ON_BOARD_STEP_2
            )) {
                return $redirect;
            }

            $profile = $this->service->getProfile($user) ?? new UserProfile(['user_id' => $user->id]);

            return view('frontend.onboarding.step2', compact('profile'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'onboarding.step1');
        }
    }

    /**
     * Store Step 2 profile data and redirect to Step 3.
     *
     * @param Step2Request $request
     * @return RedirectResponse
     */
    public function storeStep2(Step2Request $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $this->service->saveStep2($request->user(), OnboardingStep2DTO::fromArray($request->validated()));

            FacadesDB::commit();

            return Redirect::route($this->frontendRoutePrefix . 'onboarding.step3');
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'onboarding.step2');
        }
    }
}
