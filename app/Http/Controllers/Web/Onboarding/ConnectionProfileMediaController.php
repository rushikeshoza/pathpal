<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Onboarding;

use App\Enums\ComplianceStatusEnum;
use App\Helpers\ComplianceHelper;
use App\Http\Controllers\Web\FrontendBaseController;
use App\Http\Requests\Web\Onboarding\Step3PhotoDeleteRequest;
use App\Http\Requests\Web\Onboarding\Step3PhotoUploadRequest;
use App\Http\Requests\Web\Onboarding\Step3Request;
use App\Models\UserProfile;
use App\Services\Web\Onboarding\OnboardingService;
use App\DTO\Web\Onboarding\OnboardingStep3DTO;
use App\DTO\Web\Onboarding\PhotoUploadDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Redirect;
use Throwable;
use Illuminate\View\View;

/**
 * Class ConnectionProfileMediaController
 *
 * Handles Bio and Photos steps of the Connection Profile onboarding.
 */
class ConnectionProfileMediaController extends FrontendBaseController
{
    /**
     * @param OnboardingService $service
     * @param ComplianceHelper  $complianceHelper
     */
    public function __construct(
        private readonly OnboardingService $service,
        private readonly ComplianceHelper $complianceHelper,
    ) {
        $this->moduleName = 'Connection Profile Media';
    }

    /**
     * Show Step 3 (Bio) of the Connection Profile onboarding.
     *
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function step3(Request $request): View|RedirectResponse
    {
        try {
            $user = $request->user();

            if ($redirect = $this->complianceHelper->redirectIfNotCompliant(
                $user,
                ComplianceStatusEnum::ON_BOARD_STEP_3
            )) {
                return $redirect;
            }

            $profile = $this->service->getProfile($user) ?? new UserProfile(['user_id' => $user->id]);

            return view('frontend.onboarding.step3', compact('profile'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'onboarding.step2');
        }
    }

    /**
     * Store Step 3 (Bio) data and redirect to Photos screen.
     *
     * @param Step3Request $request
     * @return RedirectResponse
     */
    public function storeStep3(Step3Request $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $this->service->saveStep3($request->user(), OnboardingStep3DTO::fromArray($request->validated()));

            FacadesDB::commit();

            return Redirect::route($this->frontendRoutePrefix . 'onboarding.profile.photos');
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'onboarding.step3');
        }
    }

    /**
     * Show Photos screen (Step 3.1) of the Connection Profile onboarding.
     *
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function photos(Request $request): View|RedirectResponse
    {
        try {
            $user = $request->user();

            if ($redirect = $this->complianceHelper->redirectIfNotCompliant(
                $user,
                ComplianceStatusEnum::ON_BOARD_STEP_3_1
            )) {
                return $redirect;
            }

            $photos = $this->service->getPhotos($user);
            $availableSlots = $this->service->getAvailableSlots($user);

            return view('frontend.onboarding.photos', compact('photos', 'availableSlots'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'onboarding.step3');
        }
    }

    /**
     * Store a photo for a specific slot (Step 3.1).
     *
     * @param Step3PhotoUploadRequest $request
     * @return JsonResponse
     */
    public function storePhoto(Step3PhotoUploadRequest $request): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            $photo = $this->service->savePhoto($request->user(), PhotoUploadDTO::fromRequest($request->validated()));

            FacadesDB::commit();

            return response()->json([
                'success' => true,
                'data' => [
                    'path' => $photo->path,
                    'position' => $photo->position,
                    'url' => $this->service->getTemporaryUrl('s3', $photo->path),
                ]
            ]);
        } catch (Throwable) {
            FacadesDB::rollBack();
            return response()->json([
                'success' => false,
                'message' => trans('common.something_went_wrong')
            ], 500);
        }
    }

    /**
     * Delete a photo from a specific slot (Step 3.1).
     *
     * @param Step3PhotoDeleteRequest $request
     * @return JsonResponse
     */
    public function deletePhoto(Step3PhotoDeleteRequest $request): JsonResponse
    {
        FacadesDB::beginTransaction();
        $payload = ['success' => false, 'message' => trans('common.something_went_wrong')];
        $status = 500;
        try {
            $user = $request->user();
            $position = (int) $request->validated('position');

            if ($this->service->getPhotos($user)->count() <= 1) {
                FacadesDB::rollBack();
                $payload = [
                    'success' => false,
                    'message' => 'Profile must have at least one photo.',
                ];
                $status = 422;
            } else {
                $success = $this->service->deletePhoto($user, $position);
                FacadesDB::commit();
                $payload = ['success' => $success];
                $status = 200;
            }
        } catch (Throwable) {
            FacadesDB::rollBack();
        }

        return response()->json($payload, $status);
    }

    /**
     * Skip photos screen and move to Step 4.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function skipPhotos(Request $request): RedirectResponse
    {
        try {
            $this->service->skipStep3Photos($request->user());

            return Redirect::route($this->frontendRoutePrefix . 'onboarding.get.started');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'onboarding.profile.photos');
        }
    }
}
