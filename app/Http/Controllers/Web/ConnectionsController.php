<?php declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Contracts\ICommunityService;
use App\Contracts\IUserPhotoPresignedUrlService;
use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Http\Requests\Community\SearchProfileRequest;
use App\Services\ConnectionCacheService;
use App\Services\ConnectionService;

/**
 * Handles the mutual connections page and its AJAX pagination payload.
 */
class ConnectionsController extends FrontendBaseController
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
     * ConnectionsController constructor.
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
     * Display the current user's connections page or its AJAX pagination payload.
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
            $result = $this->communityService->getConnections($criteria);

            return $this->sendResponse([
                'success' => true,
                'message' => __('community.connections_retrieved'),
                'data' => [
                    'html' => view('frontend.community.partials.likes-list', [
                        'profiles' => $result['data']['data'],
                        'isConnection' => true,
                    ])->render(),
                    'pagination' => $result['data']['pagination'],
                ],
            ]);
        }

        $paginator = $this->communityService->getConnectionsPaginator($criteria);
        $this->photoPresignedUrlService->appendToUsers(collect($paginator->items()));

        return view('frontend.community.connections', [
            'profiles'  => $paginator,
        ]);
    }
}
