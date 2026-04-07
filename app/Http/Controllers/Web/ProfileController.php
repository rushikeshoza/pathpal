<?php

declare(strict_types=1);
// app/Http/Controllers/Web/ProfileController.php

namespace App\Http\Controllers\Web;

use App\Models\User;
use App\Http\Requests\Profile\ToggleAnonymityRequest;
use App\Contracts\IProfileService;
use App\Enums\UserTypeEnum;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB as FacadesDB;
use App\Services\CountryService;
use App\Services\Profile\ProfileTabService;
use App\Services\Profile\ProfileOptionsService;
use App\Contracts\IUserPhotoPresignedUrlService;
use Illuminate\Support\Facades\Auth;
use Throwable;

/**
 * Class ProfileController
 *
 * Handles user profile and account management.
 */
final class ProfileController extends FrontendBaseController
{
    private const PARAM_TAB = 'tab';
    private const PARAM_SUB_TAB = 'sub_tab';
    private const TAB_MANAGE_PROFILE = 'manage-profile';
    private const SUB_TAB_ACCOUNT_INFO = 'account-info';

    /**
     * @param IProfileService $profileService
     * @param CountryService $countryService
     * @param ProfileTabService $profileTabService
     * @param ProfileOptionsService $profileOptionsService
     * @param IUserPhotoPresignedUrlService $photoPresignedUrlService
     */
    public function __construct(
        private readonly IProfileService $profileService,
        private readonly CountryService $countryService,
        private readonly ProfileTabService $profileTabService,
        private readonly ProfileOptionsService $profileOptionsService,
        private readonly IUserPhotoPresignedUrlService $photoPresignedUrlService
    ) {
        $this->moduleName = trans('profile.module_name');
    }

    /**
     * Display the My Profile screen.
     *
     * @param  Request $request
     * @return View|RedirectResponse|JsonResponse
     */
    public function index(Request $request): View|RedirectResponse|JsonResponse
    {
        try {
            /** @var User $user */
            $user = Auth::user();
            $accountInfo = $this->profileService->getAccountInfo($user);
            $countries = $this->countryService->getAll();

            if ($request->ajax()) {
                return $this->handleSubTabRequest($request);
            }

            if ($user) {
                $this->photoPresignedUrlService->appendToUsers(collect([$user]));
            }

            return view($this->frontendViewPrefix . 'profile.index', [
                'user'         => $user,
                'accountInfo'  => $accountInfo,
                'countries'    => $countries,
                'profile'      => $this->profileTabService->getProfile($user),
                'options'      => $this->profileOptionsService->getAllOptions(),
                'blockedUsers' => $this->profileService->getBlockedUsers($user),
                'activeTab'    => $request->get(self::PARAM_TAB, self::TAB_MANAGE_PROFILE),
                'activeSubTab' => $request->get(self::PARAM_SUB_TAB, self::SUB_TAB_ACCOUNT_INFO),
            ]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'home');
        }
    }

    /**
     * @param Request $request
     * @return View|JsonResponse
     */
    private function handleSubTabRequest(Request $request): View|JsonResponse
    {
        $subTab = $request->get(self::PARAM_SUB_TAB, self::SUB_TAB_ACCOUNT_INFO);
        /** @var User $user */
        $user = Auth::user();

        $accountInfo = $this->profileService->getAccountInfo($user);
        $profile = $this->profileTabService->getProfile($user);
        $options = $this->profileOptionsService->getAllOptions();

        $tabs = [
            self::SUB_TAB_ACCOUNT_INFO => [
                $this->frontendViewPrefix . 'profile.tabs.account-info',
                ['user' => $user, 'accountInfo' => $accountInfo]
            ],
            'blocked-accounts' => [
                $this->frontendViewPrefix . 'profile.tabs.blocked-accounts',
                ['blockedUsers' => $this->profileService->getBlockedUsers($user)]
            ],
            'profile-tab' => [
                $this->frontendViewPrefix . 'profile.tabs.profile-tab',
                [
                    'user'    => $user,
                    'profile' => $profile,
                    'options' => $options
                ]
            ],
            'my-bio' => [$this->frontendViewPrefix . 'profile.tabs.my-bio', []],
            'photos' => [$this->frontendViewPrefix . 'profile.tabs.photos', []],
            'connection-preferences' => [$this->frontendViewPrefix . 'profile.tabs.connection-preferences', []],
        ];

        if (!isset($tabs[$subTab])) {
            return response()->json(['error' => trans('profile.invalid_sub_tab')], 400);
        }

        if ($user) {
            $this->photoPresignedUrlService->appendToUsers(collect([$user]));
        }

        return view($tabs[$subTab][0], $tabs[$subTab][1]);
    }

    /**
     * @param  Request $request
     * @return JsonResponse
     */
    public function toggleAnonymity(ToggleAnonymityRequest $request): JsonResponse
    {
        FacadesDB::beginTransaction();
        try {
            /** @var User $user */
            $user = Auth::user();
            if ($user->account_type !== UserTypeEnum::WORKPLACE->value) {
                return response()->json(['error' => trans('profile.unauthorized')], 403);
            }
            $success = $this->profileService->toggleAnonymity(
                $user,
                (bool) $request->validated('is_anonymous')
            );
            FacadesDB::commit();
            return response()->json(['success' => $success]);
        } catch (Throwable) {
            FacadesDB::rollBack();
            return response()->json(['error' => trans('common.something_went_wrong')], 500);
        }
    }
}
