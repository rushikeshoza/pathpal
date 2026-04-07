<?php declare(strict_types=1);

// app/Http/Controllers/Web/CommunityController.php

namespace App\Http\Controllers\Web;

use App\Contracts\ICommunityRepository;
use App\Contracts\ICommunityService;
use App\Contracts\IUserPhotoPresignedUrlService;
use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Http\Requests\Community\HideProfileRequest;
use App\Http\Requests\Community\SearchProfileRequest;
use App\Models\User;
use App\Services\SuggestedProfileCacheService;

/**
 * Handles community pages related to suggested profiles and profile detail modals.
 */
class CommunityController extends FrontendBaseController
{
    /**
     * @var ICommunityService
     */
    protected ICommunityService $communityService;

    /**
     * @var ICommunityRepository
     */
    protected ICommunityRepository $communityRepository;

    /**
     * @var IUserPhotoPresignedUrlService
     */
    protected IUserPhotoPresignedUrlService $photoPresignedUrlService;

    /**
     * @var SuggestedProfileCacheService
     */
    protected SuggestedProfileCacheService $suggestedProfileCacheService;

    /**
     * CommunityController constructor.
     *
     * @param ICommunityService $communityService
     * @param ICommunityRepository $communityRepository
     * @param SuggestedProfileCacheService $suggestedProfileCacheService
     * @param IUserPhotoPresignedUrlService $photoPresignedUrlService
     */
    public function __construct(
        ICommunityService $communityService,
        ICommunityRepository $communityRepository,
        SuggestedProfileCacheService $suggestedProfileCacheService,
        IUserPhotoPresignedUrlService $photoPresignedUrlService
    ) {
        $this->communityService = $communityService;
        $this->communityRepository = $communityRepository;
        $this->suggestedProfileCacheService = $suggestedProfileCacheService;
        $this->photoPresignedUrlService = $photoPresignedUrlService;
    }

    /**
     * Display suggested profiles for the authenticated user.
     *
     * @param SearchProfileRequest $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\View\View
     */
    public function suggestedProfiles(
        SearchProfileRequest $request
    ): \Illuminate\Http\JsonResponse|\Illuminate\View\View {
        $user = auth()->user()->loadMissing(['profile.city', 'preference']);

        if ($prefValidation = $this->communityService->validatePreferences($user, (bool) $request->ajax())) {
            return $request->ajax()
                ? $this->sendResponse($prefValidation, 403)
                : view($prefValidation['view'], $prefValidation['data']);
        }

        $criteria = ProfileSearchCriteriaDTO::fromRequest($user, $request);

        if ($request->ajax()) {
            return $this->prepareAjaxResponse(
                $this->communityService->getSuggestedProfiles($criteria, $user),
                'frontend.community.partials.profile-list'
            );
        }

        $paginator = $this->communityService->getSuggestedProfilesPaginator($criteria, $user);
        $this->photoPresignedUrlService->appendToUsers(collect($paginator->items()));

        return view('frontend.community.suggested-profiles', ['profiles' => $paginator, 'noSidebar' => true]);
    }

    /**
     * Render profile details for the modal popup.
     *
     * @param User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function profileDetails(User $user): \Illuminate\Http\JsonResponse
    {
        $data = $this->communityService->getProfileDetails($user);
        $data['data'] = ['html' => view('frontend.components.modals.profile-detail', $data)->render()];

        return $this->sendResponse(array_merge($data, ['message' => __('community.profile_retrieved')]));
    }

    /**
     * Hide a profile from future suggested-profile results.
     *
     * @param HideProfileRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function hideProfile(HideProfileRequest $request): \Illuminate\Http\JsonResponse
    {
        return $this->sendResponse(
            $this->communityService->hideProfile((int) auth()->id(), (int) $request->validated()['user_id'])
        );
    }

    /**
     * Convert a paginated service response into the standard AJAX payload shape.
     *
     * @param array $result
     * @param string $viewPath
     * @return \Illuminate\Http\JsonResponse
     */
    protected function prepareAjaxResponse(array $result, string $viewPath)
    {
        $result['data'] = [
            'html' => view($viewPath, ['profiles' => $result['data']['data']])->render(),
            'pagination' => $result['data']['pagination'] ?? null,
        ];

        return $this->sendResponse($result);
    }
}
