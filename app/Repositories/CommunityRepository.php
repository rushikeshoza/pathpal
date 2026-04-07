<?php declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\ICommunityRepository;
use App\Models\User;
use App\Repositories\Traits\HasCommunityFilters;
use App\Repositories\Traits\HasCommunityListQueries;
use App\Repositories\Traits\HasCommunityPersistence;
use App\Repositories\Traits\HasSuggestedProfileQueries;

/**
 * Coordinates community query and persistence helpers through focused traits.
 */
class CommunityRepository extends BaseRepository implements ICommunityRepository
{
    use HasCommunityFilters;
    use HasCommunityListQueries;
    use HasSuggestedProfileQueries;
    use HasCommunityPersistence;

    /**
     * @var UserHiddenProfileRepository
     */
    protected UserHiddenProfileRepository $userHiddenProfileRepository;

    /**
     * @var UserLikeRepository
     */
    protected UserLikeRepository $userLikeRepository;

    /**
     * @var ConnectionRepository
     */
    protected ConnectionRepository $connectionRepository;

    /**
     * CommunityRepository constructor.
     *
     * @param User $model
     * @param UserHiddenProfileRepository $userHiddenProfileRepository
     * @param UserLikeRepository $userLikeRepository
     * @param ConnectionRepository $connectionRepository
     */
    public function __construct(
        User $model,
        UserHiddenProfileRepository $userHiddenProfileRepository,
        UserLikeRepository $userLikeRepository,
        ConnectionRepository $connectionRepository
    ) {
        parent::__construct($model);
        $this->userHiddenProfileRepository = $userHiddenProfileRepository;
        $this->userLikeRepository          = $userLikeRepository;
        $this->connectionRepository        = $connectionRepository;
    }
}
