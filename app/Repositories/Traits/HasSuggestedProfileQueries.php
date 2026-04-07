<?php declare (strict_types = 1);

namespace App\Repositories\Traits;

use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Builds suggested-profile queries for the community repository.
 */
trait HasSuggestedProfileQueries
{
    private const CITY_SELECT   = 'profile.city:id,name';
    private const PHOTOS_SELECT = 'photos:id,user_id,name,path,is_profile_picture';

    /**
     * Build the suggested-profiles query for the authenticated user.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @param User|null $authUser
     * @return Builder
     */
    public function getSuggestedProfilesQuery(
        ProfileSearchCriteriaDTO $criteria,
        ?User $authUser = null
    ): Builder {
        $query = $this->getBaseQuery($criteria->userId);

        if ($criteria->search) {
            $this->applySearch($query, $criteria->search);
        }

        if ($criteria->interestedInGender) {
            $this->applyGenderFilter($query, $criteria->interestedInGender);
        }

        if ($criteria->relationshipType) {
            $this->applyRelationshipTypeFilter($query, $criteria->relationshipType);
        }

        $user = $authUser ?? $this->model->find($criteria->userId);

        if ($user && $user->workplace_id) {
            $query->where(function ($q) use ($user) {
                $q->where(function ($sub) use ($user) {
                    $sub->where('workplace_id', '!=', $user->workplace_id)
                        ->orWhereNull('workplace_id');
                })->orWhere('is_anonymous', false);
            });
        }

        $this->applyAdvancedMatching($query, $user);

        return $query;
    }

    /**
     * Build the base user query with eager loads shared by suggested profiles.
     *
     * @param int $userId
     * @return Builder
     */
    protected function getBaseQuery(int $userId): Builder
    {
        $query = $this->model->newQuery()
            ->select([
                'users.id',
                'users.uuid',
                'users.first_name',
                'users.last_name',
                'users.avatar',
            ])
            ->with([
                'profile' => function ($q) {
                    $q->select([
                        'id',
                        'user_id',
                        'city_id',
                        'occupation',
                        'birth_year',
                        'bio_headline',
                        'bio',
                        'gender',
                        'relationship_type',
                        'grief',
                        'ethnicity',
                        'religion',
                        'education_level',
                        'children',
                        'pets',
                    ]);
                },
                self::CITY_SELECT,
                self::PHOTOS_SELECT,
            ])
            ->where('id', '!=', $userId)
            ->whereHas('profile', function ($q) {
                $q->selectRaw('1');
            });

        return $this->applyExclusions($query, $userId);
    }

    /**
     * Exclude users that have already been liked, connected, hidden, or blocked.
     *
     * @param Builder $query
     * @param int $userId
     * @return Builder
     */
    protected function applyExclusions(Builder $query, int $userId): Builder
    {
        $this->applyLikedUserExclusion($query, $userId);
        $this->applyConnectionExclusion($query, $userId);
        $this->applyHiddenProfileExclusion($query, $userId);
        $this->applyBlockedUserExclusion($query, $userId);
        $this->applyBlockedByUserExclusion($query, $userId);

        return $query;
    }

    /**
     * Exclude profiles already liked by the authenticated user.
     *
     * @param Builder $query
     * @param int $userId
     * @return void
     */
    protected function applyLikedUserExclusion(Builder $query, int $userId): void
    {
        $query->whereNotExists(function ($q) use ($userId) {
            $q->selectRaw('1')
                ->from('user_likes')
                ->whereNull('deleted_at')
                ->where(function ($subQuery) use ($userId) {
                    $subQuery->where('sender', $userId)
                        ->whereColumn('receiver', 'users.id');
                });
        });
    }

    /**
     * Exclude profiles already connected to the authenticated user.
     *
     * @param Builder $query
     * @param int $userId
     * @return void
     */
    protected function applyConnectionExclusion(Builder $query, int $userId): void
    {
        $query->whereNotExists(function ($q) use ($userId) {
            $q->selectRaw('1')
                ->from('user_connections')
                ->where(function ($subQuery) use ($userId) {
                    $subQuery->where('user_one', $userId)
                        ->whereColumn('user_two', 'users.id')
                        ->orWhere('user_two', $userId)
                        ->whereColumn('user_one', 'users.id');
                });
        });
    }

    /**
     * Exclude profiles hidden by or hiding the authenticated user.
     *
     * @param Builder $query
     * @param int $userId
     * @return void
     */
    protected function applyHiddenProfileExclusion(Builder $query, int $userId): void
    {
        $query->whereNotExists(function ($q) use ($userId) {
            $q->selectRaw('1')
                ->from('user_hidden_profiles')
                ->whereNull('deleted_at')
                ->where(function ($subQuery) use ($userId) {
                    $subQuery->where('user_id', $userId)
                        ->whereColumn('hidden_user_id', 'users.id')
                        ->orWhere('hidden_user_id', $userId)
                        ->whereColumn('user_id', 'users.id');
                });
        });
    }

    /**
     * Exclude profiles blocked by the authenticated user.
     *
     * @param Builder $query
     * @param int $userId
     * @return void
     */
    protected function applyBlockedUserExclusion(Builder $query, int $userId): void
    {
        $query->whereNotExists(function ($q) use ($userId) {
            $q->selectRaw('1')
                ->from('user_blocks')
                ->where('blocker_user_id', $userId)
                ->whereColumn('blocked_user_id', 'users.id');
        });
    }

    /**
     * Exclude profiles that have blocked the authenticated user.
     *
     * @param Builder $query
     * @param int $userId
     * @return void
     */
    protected function applyBlockedByUserExclusion(Builder $query, int $userId): void
    {
        $query->whereNotExists(function ($q) use ($userId) {
            $q->selectRaw('1')
                ->from('user_blocks')
                ->where('blocked_user_id', $userId)
                ->whereColumn('blocker_user_id', 'users.id');
        });
    }
}
