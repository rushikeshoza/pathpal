<?php

declare(strict_types=1);

// app/Http/Controllers/Web/ProfileBioController.php

namespace App\Http\Controllers\Web;

use App\Contracts\IProfileBioService;
use App\DTO\Profile\ProfileBioDTO;
use App\Http\Requests\Profile\UpdateBioRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB as FacadesDB;
use Throwable;

/**
 * Class ProfileBioController
 */
final class ProfileBioController extends FrontendBaseController
{
    /**
     * @param IProfileBioService $profileBioService
     */
    public function __construct(
        private readonly IProfileBioService $profileBioService
    ) {
    }

    /**
     * Update user bio.
     *
     * @param  UpdateBioRequest  $request
     * @return RedirectResponse|JsonResponse
     */
    public function updateBio(UpdateBioRequest $request): RedirectResponse|JsonResponse
    {
        try {
            /** @var User $user */
            $user = Auth::user();
            if (!$user) {
                return $this->errorResponse($request, trans('profile.unauthorized'), 401);
            }

            FacadesDB::beginTransaction();

            $dto = ProfileBioDTO::fromArray($request->validated());
            $updated = $this->profileBioService->updateBio($user, $dto);

            $response = null;
            if ($updated) {
                FacadesDB::commit();
                $msg = trans('profile.bio_updated_successfully');
                $response = $this->successResponse($request, $msg);
            } else {
                FacadesDB::rollBack();
                $msg = trans('profile.bio_update_failed');
                $response = $this->errorResponse($request, $msg, 500);
            }
            
            return $response;
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'profile.index');
        }
    }

    private function successResponse(Request $request, string $msg): JsonResponse|RedirectResponse
    {
        return $request->ajax()
            ? response()->json(['success' => true, 'message' => $msg])
            : redirect()->back()->with('success', $msg);
    }

    private function errorResponse(Request $request, string $msg, int $code): JsonResponse|RedirectResponse
    {
        return $request->ajax()
            ? response()->json(['success' => false, 'message' => $msg], $code)
            : redirect()->back()->with('error', $msg)->withInput();
    }
}
