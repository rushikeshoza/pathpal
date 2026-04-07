<?php declare (strict_types = 1);

// app/Http/Controllers/Web/DashboardController.php

namespace App\Http\Controllers\Web;

use App\Contracts\Frontend\IWorkshopService;
use App\Contracts\ICommunityService;
use App\Contracts\IUserPhotoPresignedUrlService;
use App\Contracts\Resource\IResourceReadService;
use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Helpers\ComplianceHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Handles the authenticated user's dashboard/home screen.
 */
class DashboardController extends FrontendBaseController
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
     * @var IResourceReadService
     */
    protected IResourceReadService $resourceReadService;

    /**
     * @var IWorkshopService
     */
    protected IWorkshopService $workshopService;

    /**
     * @var ComplianceHelper
     */
    protected ComplianceHelper $complianceHelper;

    /**
     * DashboardController constructor.
     *
     * @param ICommunityService $communityService
     * @param IUserPhotoPresignedUrlService $photoPresignedUrlService
     * @param IResourceReadService $resourceReadService
     * @param IWorkshopService $workshopService
     * @param ComplianceHelper $complianceHelper
     */
    public function __construct(
        ICommunityService $communityService,
        IUserPhotoPresignedUrlService $photoPresignedUrlService,
        IResourceReadService $resourceReadService,
        IWorkshopService $workshopService,
        ComplianceHelper $complianceHelper
    ) {
        $this->communityService         = $communityService;
        $this->photoPresignedUrlService = $photoPresignedUrlService;
        $this->resourceReadService      = $resourceReadService;
        $this->workshopService          = $workshopService;
        $this->complianceHelper         = $complianceHelper;
    }

    /**
     * Display the dashboard with suggested profiles.
     *
     * @return View|RedirectResponse
     */
    public function index(): View | RedirectResponse
    {
        $user = auth()->user()->loadMissing(['profile.city', 'preference']);

        // Onboarding redirection check
        // $onboard4 = ComplianceStatusEnum::ON_BOARD_STEP_4;
        // if ($redirect = $this->complianceHelper->redirectIfNotCompliant($user, $onboard4)) {
        //     return $redirect;
        // }

        $criteria = new ProfileSearchCriteriaDTO(
            userId: (int) $user->id,
            interestedInGender: $user->preference?->interested_in_gender,
            relationshipType: $user->preference?->relationship_type,
            perPage: 8
        );

        $profiles = $this->communityService->getSuggestedProfiles($criteria, $user);
        $this->photoPresignedUrlService->appendToUsers(collect($profiles['data']['data'] ?? []));

        $latestResources = $this->resourceReadService->getLatestResources(8);
        $recentlyViewed  = $this->resourceReadService->getRecentlyViewedResources(
            (int) $user->id,
            4,
            48
        );

        // Fetch workshops via Service (handles states and images)
        $featuredWorkshops = $this->workshopService->getFeaturedWorkshops((int) $user->id, 1);
        $featuredWorkshop  = $featuredWorkshops->first();

        $upcomingWorkshops = $this->workshopService->getUpcomingWorkshops((int) $user->id, 8);

        return view('frontend.dashboard.index', [
            'suggestedProfiles'       => $profiles['data']['data'] ?? [],
            'missingPreferences'      => empty($user->preference?->relationship_type),
            'latestResources'         => $latestResources,
            'recentlyViewedResources' => $recentlyViewed,
            'featuredWorkshop'        => $featuredWorkshop,
            'upcomingWorkshops'       => $upcomingWorkshops,
        ]);
    }
}
