<?php

declare(strict_types=1);
// app/Http/Controllers/Web/ProfileFieldController.php

namespace App\Http\Controllers\Web;

use App\Http\Requests\Profile\UpdateProfileFieldRequest;
use App\Http\Requests\Profile\ToggleVisibilityRequest;
use App\Http\Requests\Profile\UpdateEmailRequest;
use App\Http\Requests\Profile\UpdatePhoneRequest;
use App\Models\User;
use App\Contracts\IProfileService;
use App\Services\Profile\ProfileTabService;
use App\DTO\Profile\ProfileFieldUpdateDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB as FacadesDB;
use Throwable;

/**
 * Class ProfileFieldController
 *
 * Handles AJAX-based profile field updates, visibility toggles, and email/phone updates.
 */
final class ProfileFieldController extends FrontendBaseController
{
    /**
     * @param IProfileService   $profileService
     * @param ProfileTabService $profileTabService
     */
    public function __construct(
        private readonly IProfileService $profileService,
        private readonly ProfileTabService $profileTabService
    ) {
    }

    /**
     * Update a single profile field via AJAX.
     *
     * @param  UpdateProfileFieldRequest  $request
     * @return JsonResponse
     */
    public function updateField(UpdateProfileFieldRequest $request): JsonResponse
    {
        try {
            /** @var User $user */
            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => trans('profile.unauthorized')], 401);
            }

            $data = $request->validated();
            if (($data['field'] ?? null) === 'profile_name') {
                $data['value'] = [
                    'first_name' => $data['first_name'] ?? '',
                    'last_name'  => $data['last_name'] ?? '',
                ];
            }

            // Check for visibility switch in modal (e.g., show_religion)
            $showField = 'show_' . ($data['field'] ?? '');
            
            // Age mapping fix: date_of_birth uses show_age in DB
            if ($data['field'] === 'date_of_birth' && !$request->has($showField)) {
                $showField = 'show_age';
            }

            if ($request->has($showField)) {
                $data['is_visible'] = (bool) $request->input($showField);
            }

            $dto = ProfileFieldUpdateDTO::fromArray($data);
            $updated = $this->profileTabService->updateField($user, $dto);

            return response()->json([
                'success' => $updated,
                'message' => trans($updated ? 'profile.field_updated_successfully' : 'profile.field_update_failed', [
                    'field' => ucfirst(str_replace('_', ' ', $dto->field))
                ]),
            ]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'profile.index');
        }
    }

    /**
     * Toggle visibility of a profile field via AJAX.
     *
     * @param  ToggleVisibilityRequest  $request
     * @return JsonResponse
     */
    public function toggleVisibility(ToggleVisibilityRequest $request): JsonResponse
    {
        try {
            /** @var User $user */
            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => trans('profile.unauthorized')], 401);
            }

            $toggled = $this->profileTabService->toggleVisibility(
                $user,
                $request->validated('field'),
                (bool) $request->validated('is_visible')
            );

            return response()->json([
                'success' => $toggled,
                'message' => trans('profile.field_updated_successfully', ['field' => 'Visibility']),
            ]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'profile.index');
        }
    }

    /**
     * Update email address (initiates verification).
     *
     * @param  UpdateEmailRequest  $request
     * @return JsonResponse|RedirectResponse
     */
    public function updateEmail(UpdateEmailRequest $request): JsonResponse|RedirectResponse
    {
        /** @var User|null $user */
        $user = Auth::user();
        $newEmail = $request->validated('email');

        $response = null;
        if (!$user) {
            $response = $this->errorResponse($request, trans('profile.unauthorized'), 401);
        } elseif ($user->email === $newEmail) {
            $response = $request->ajax()
                ? response()->json(['success' => true])
                : redirect()->back();
        } else {
            FacadesDB::beginTransaction();
            try {
                $sent = $this->profileService->initiateEmailUpdate($user, $newEmail);
                FacadesDB::commit();
                $response = $this->successResponse(
                    $request,
                    trans('profile.verification_email_sent'),
                    $sent
                );
            } catch (Throwable $th) {
                FacadesDB::rollBack();
                $response = $this->handleControllerError($th, $this->frontendRoutePrefix . 'profile.index');
            }
        }

        return $response;
    }

    /**
     * Update phone number.
     *
     * @param  UpdatePhoneRequest  $request
     * @return JsonResponse|RedirectResponse
     */
    public function updatePhone(UpdatePhoneRequest $request): JsonResponse|RedirectResponse
    {
        /** @var User|null $user */
        $user = Auth::user();

        $response = null;
        if (!$user) {
            $response = $this->errorResponse($request, trans('profile.unauthorized'), 401);
        } else {
            try {
                $updated = $this->profileService->updatePhone(
                    $user,
                    $request->validated('mobile_number'),
                    $request->validated('mobile_country_code')
                );
                $response = $this->successResponse(
                    $request,
                    trans('profile.phone_updated_successfully'),
                    $updated
                );
            } catch (Throwable $th) {
                $response = $this->handleControllerError($th, $this->frontendRoutePrefix . 'profile.index');
            }
        }

        return $response;
    }

    /**
     * Unblock a user.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function unblock(int $id): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            /** @var User $user */
            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => trans('profile.unauthorized')], 401);
            }

            $success = $this->profileService->unblockUser($user, $id);
            FacadesDB::commit();
            return response()->json(['success' => $success]);
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'profile.index');
        }
    }

    /**
     * Verify email change via token (pending email stored server-side).
     *
     * @param  string  $token
     * @return RedirectResponse
     */
    public function verifyEmailChange(string $token): RedirectResponse
    {
        FacadesDB::beginTransaction();
        $redirect = null;
        try {
            /** @var User|null $user */
            $user = Auth::user();
            $validationError = $this->emailChangeVerificationErrorMessage($user, $token);
            if ($validationError !== null) {
                FacadesDB::rollBack();
                $redirect = $this->profileIndexErrorRedirect($validationError);
            } else {
                /** @var User $user */
                $user = Auth::user();
                if (!$this->profileService->completeEmailUpdate($user)) {
                    FacadesDB::rollBack();
                    $redirect = $this->profileIndexErrorRedirect(trans('profile.email_change_invalid'));
                } else {
                    FacadesDB::commit();
                    $redirect = redirect()->route('frontend.profile.index')
                        ->with('success', trans('profile.email_updated_successfully'));
                }
            }
        } catch (Throwable) {
            FacadesDB::rollBack();
            $redirect = $this->profileIndexErrorRedirect(trans('common.something_went_wrong'));
        }

        return $redirect
            ?? $this->profileIndexErrorRedirect(trans('common.something_went_wrong'));
    }

    /**
     * @param  User|null  $user
     * @param  string     $token
     * @return string|null Translated error message, or null when validation passes.
     */
    private function emailChangeVerificationErrorMessage(?User $user, string $token): ?string
    {
        if (!$user || $user->email_verification_token !== $token) {
            $message = trans('profile.unauthorized');
        } elseif ($user->pending_email === null || $user->pending_email === '') {
            $message = trans('profile.email_change_invalid');
        } elseif ($user->email_verification_expires_at === null
            || now()->greaterThan($user->email_verification_expires_at)
        ) {
            $message = trans('profile.verification_link_expired');
        } else {
            $message = null;
        }

        return $message;
    }

    /**
     * @param  string  $message
     * @return RedirectResponse
     */
    private function profileIndexErrorRedirect(string $message): RedirectResponse
    {
        return redirect()->route('frontend.profile.index')->with('error', $message);
    }

    /**
     * @param  Request  $request
     * @param  string   $msg
     * @param  bool     $status
     * @return JsonResponse|RedirectResponse
     */
    private function successResponse(Request $request, string $msg, bool $status): JsonResponse|RedirectResponse
    {
        if ($request->ajax()) {
            return response()->json(['success' => $status, 'message' => $msg]);
        }
        return redirect()->back()->with($status ? 'success' : 'error', $msg);
    }

    /**
     * @param  Request  $request
     * @param  string   $msg
     * @param  int      $code
     * @return JsonResponse|RedirectResponse
     */
    private function errorResponse(Request $request, string $msg, int $code = 500): JsonResponse|RedirectResponse
    {
        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => $msg], $code);
        }
        return redirect()->back()->with('error', $msg);
    }
}
