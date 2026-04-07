<?php declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Contracts\ICommunityService;
use App\Contracts\IUserPhotoPresignedUrlService;
use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Http\Requests\Community\LikeProfileRequest;
use App\Http\Requests\Community\SearchProfileRequest;
use App\Http\Requests\Community\UnlikeProfileRequest;

/**
 * Handles the "Your Likes" page and its like-management actions.
 */
class YourLikesController extends FrontendBaseController
{
    /**
     * @var ICommunityService
     */
    protected ICommunityService $communityService;

    /**
     * @var IUserPhotoPresignedUrlService
     */
    protected IUserPhotoPresignedUrlService $photoPresignedUrlService;

    /**
     * YourLikesController constructor.
     *
     * @param ICommunityService $communityService
     * @param IUserPhotoPresignedUrlService $photoPresignedUrlService
     */
    public function __construct(
        ICommunityService $communityService,
        IUserPhotoPresignedUrlService $photoPresignedUrlService
    ) {
        $this->communityService         = $communityService;
        $this->photoPresignedUrlService = $photoPresignedUrlService;
    }

    /**
     * Display the current user's likes page or its AJAX pagination payload.
     *
     * @param SearchProfileRequest $request
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(SearchProfileRequest $request)
    {
        $criteria = new ProfileSearchCriteriaDTO(
            userId: (int) auth()->id(),
            search: $request->get('query'),
            perPage: 15
        );

        if ($request->ajax()) {
            $result = $this->communityService->getYourLikes($criteria);

            return $this->sendResponse([
                'success' => true,
                'message' => __('community.likes_retrieved'),
                'data' => [
                    'html' => view('frontend.community.partials.likes-list', [
                        'profiles' => $result['data']['data'],
                    ])->render(),
                    'pagination' => $result['data']['pagination'],
                ],
            ]);
        }

        $paginator = $this->communityService->getYourLikesPaginator($criteria);
        $this->photoPresignedUrlService->appendToUsers(collect($paginator->items()));

        return view('frontend.community.your-likes', [
            'profiles'  => $paginator,
        ]);
    }

    /**
     * Store a new like for the requested profile.
     *
     * @param LikeProfileRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(LikeProfileRequest $request)
    {
        $result = $this->communityService->likeProfile(
            (int) auth()->id(),
            (int) $request->input('receiver_id')
        );

        return $this->sendResponse($result);
    }

    /**
     * Remove a previously created like.
     *
     * @param UnlikeProfileRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(UnlikeProfileRequest $request)
    {
        $result = $this->communityService->unlikeProfile(
            (int) auth()->id(),
            (int) $request->input('receiver_id')
        );

        return $this->sendResponse($result);
    }
}
