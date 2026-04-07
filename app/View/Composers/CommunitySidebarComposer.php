<?php declare(strict_types=1);

// app/View/Composers/CommunitySidebarComposer.php

namespace App\View\Composers;

use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Repositories\CommunityRepository;
use Illuminate\View\View;

/**
 * Binds dynamic badge counts to the community sidebar.
 */
class CommunitySidebarComposer
{
    /**
     * @var CommunityRepository
     */
    protected CommunityRepository $communityRepository;

    /**
     * CommunitySidebarComposer constructor.
     *
     * @param CommunityRepository $communityRepository
     */
    public function __construct(CommunityRepository $communityRepository)
    {
        $this->communityRepository = $communityRepository;
    }

    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view): void
    {
        $userId = auth()->id();

        if (! $userId) {
            return;
        }

        $criteria = new ProfileSearchCriteriaDTO(userId: (int) $userId);

        $yourLikesCount = $this->communityRepository->getYourLikesQuery($criteria)->count();
        $newConnectionsCount = $this->communityRepository->getConnectionsQuery($criteria)->count();
        $recentQueueCount = $yourLikesCount + $newConnectionsCount;

        $view->with('yourLikesCount', $yourLikesCount);
        $view->with('newConnectionsCount', $newConnectionsCount);
        $view->with('recentQueueCount', $recentQueueCount);
    }
}
