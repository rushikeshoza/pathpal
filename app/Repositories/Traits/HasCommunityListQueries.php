<?php declare(strict_types=1);

namespace App\Repositories\Traits;

use App\DTO\Community\ProfileSearchCriteriaDTO;
use Illuminate\Database\Eloquent\Builder;

/**
 * Builds recent queue, likes, and connection queries for the community repository.
 */
trait HasCommunityListQueries
{
    private const PHOTOS_SELECT = 'photos:id,user_id,name,path,is_profile_picture';

    /**
     * Build the queue of users who liked the authenticated user.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @return Builder
     */
    public function getRecentQueueQuery(ProfileSearchCriteriaDTO $criteria): Builder
    {
        $query = $this->buildCommunityListQuery()
            ->whereHas('senderLikes', function ($q) use ($criteria) {
                $q->selectRaw('1')->where('receiver', $criteria->userId);
            })
            ->whereDoesntHave('receiverLikes', function ($q) use ($criteria) {
                $q->selectRaw('1')->where('sender', $criteria->userId);
            });

        if ($criteria->search) {
            $this->applySearch($query, $criteria->search);
        }

        return $query;
    }

    /**
     * Build the query for profiles liked by the authenticated user.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @return Builder
     */
    public function getYourLikesQuery(ProfileSearchCriteriaDTO $criteria): Builder
    {
        $query = $this->buildCommunityListQuery()
            ->whereHas('receiverLikes', function ($q) use ($criteria) {
                $q->selectRaw('1')->where('sender', $criteria->userId);
            })
            ->whereDoesntHave('senderLikes', function ($q) use ($criteria) {
                $q->selectRaw('1')->where('receiver', $criteria->userId);
            });

        if ($criteria->search) {
            $this->applySearch($query, $criteria->search);
        }

        return $query;
    }

    /**
     * Build the mutual-connections query for the authenticated user.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @return Builder
     */
    public function getConnectionsQuery(ProfileSearchCriteriaDTO $criteria): Builder
    {
        $query = $this->buildCommunityListQuery()
            ->where('id', '!=', $criteria->userId)
            ->where(function ($q) use ($criteria) {
                $q->whereHas('connectionsAsUserTwo', function ($subQuery) use ($criteria) {
                    $subQuery->selectRaw('1')->where('user_one', $criteria->userId);
                })->orWhereHas('connectionsAsUserOne', function ($subQuery) use ($criteria) {
                    $subQuery->selectRaw('1')->where('user_two', $criteria->userId);
                });
            });

        if ($criteria->search) {
            $this->applySearch($query, $criteria->search);
        }

        return $query;
    }

    /**
     * Build the shared base query for queue, likes, and connection lists.
     *
     * @return Builder
     */
    protected function buildCommunityListQuery(): Builder
    {
        return $this->model->newQuery()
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
                        'relationship_type',
                        'grief',
                    ]);
                },
                self::PHOTOS_SELECT,
            ]);
    }
}
