<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\DTO\Frontend\KycInfoDTO;
use App\Enums\ComplianceStatusEnum;
use App\Http\Requests\User\KycStoreRequest;
use App\Services\CountryService;
use App\Services\StateService;
use App\Services\CityService;
use App\Services\UserProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB as FacadesDB;
use Throwable;
use Illuminate\Http\JsonResponse;

/**
 * Class KycController
 *
 * Controller for handling KYC information.
 *
 * @package App\Http\Controllers\Web
 */
class KycController extends FrontendBaseController
{
    /**
     * KycController constructor.
     *
     * @param  UserProfileService  $userProfileService
     * @param  CountryService      $countryService
     * @param  StateService        $stateService
     * @param  CityService         $cityService
     */
    public function __construct(
        protected UserProfileService $userProfileService,
        protected CountryService $countryService,
        protected StateService $stateService,
        protected CityService $cityService
    ) {
        $this->moduleName = 'KYC Info';
    }

    /**
     * Display the KYC Info screen.
     *
     * @return View|RedirectResponse
     */
    public function index(): View|RedirectResponse
    {
        try {
            $user = Auth::user();

            $redirect = match ($user->compliance_status) {
                ComplianceStatusEnum::KYC_DONE->value => Redirect::route($this->frontendRoutePrefix . 'path.selection'),
                ComplianceStatusEnum::KYC_PENDING->value => null,
                default => Redirect::route($this->frontendRoutePrefix . 'home'),
            };

            if ($redirect) {
                return $redirect;
            }

            $countries = $this->countryService->getAll();

            $trialDays = $this->userProfileService->getRemainingTrialDays($user);

            return view('frontend.onboarding.kyc-info', compact('countries', 'trialDays'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'home');
        }
    }

    /**
     * Store user KYC details.
     *
     * @param KycStoreRequest $request
     * @return RedirectResponse
     */
    public function store(KycStoreRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $dto = KycInfoDTO::fromRequest($request);
            $user = Auth::user();

            $this->userProfileService->saveKycInfo($user, $dto);

            $user->update(['compliance_status' => ComplianceStatusEnum::KYC_DONE->value]);

            FacadesDB::commit();

            return Redirect::route($this->frontendRoutePrefix . 'path.selection')->with(
                'success',
                trans('user.kyc_completed_message')
            );
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'kyc.info');
        }
    }


    /**
     * Get states by country ID.
     *
     * @param int $countryId
     * @return JsonResponse
     */
    public function getStates(int $countryId): JsonResponse
    {
        try {
            $states = $this->stateService->getAllStates($countryId);
            return response()->json(['success' => true, 'data' => $states]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'kyc.info');
        }
    }

    /**
     * Get cities by state ID.
     *
     * @param int $stateId
     * @return JsonResponse
     */
    public function getCities(int $stateId): JsonResponse
    {
        try {
            $cities = $this->cityService->getCities($stateId);
            return response()->json(['success' => true, 'data' => $cities]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'kyc.info');
        }
    }
}
