<?php declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\IResourceRepository;
use App\Models\Resource;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class ResourceRepository
 *
 * Repository class for interacting with the `Resource` model.
 *
 * @package App\Repositories
 */
class ResourceRepository extends BaseRepository implements IResourceRepository
{
    /**
     * ResourceRepository constructor.
     *
     * @param Resource $model The underlying model for the repository.
     */
    public function __construct(Resource $model)
    {
        $this->model = $model;
    }

    /**
     * Build resource query with relations.
     *
     * @return Builder
     */
    public function queryWithRelations(): Builder
    {
        return $this->query()->with([
            'category:id,name',
            'section:id,name,resource_type',
            'workshop:id,title',
            'media:id,resource_id,media_type,duration_minutes,file_url',
        ]);
    }

    /**
     * Get past workshops with uploaded recordings.
     *
     * @return Collection
     */
    public function getPastWorkshopOptions(): Collection
    {
        return Workshop::query()
            ->select(['id', 'title', 'workshop_image_path', 'pre_recorded_video_path', 'end_time'])
            ->whereNotNull('pre_recorded_video_path')
            ->whereNotNull('end_time')
            ->where('end_time', '<', now())
            ->orderByDesc('end_time')
            ->get();
    }

    /**
     * Get a single past workshop with recording.
     *
     * @param int $workshopId
     * @return Workshop|null
     */
    public function getPastWorkshopById(int $workshopId): ?Workshop
    {
        return Workshop::query()
            ->whereKey($workshopId)
            ->whereNotNull('pre_recorded_video_path')
            ->whereNotNull('end_time')
            ->where('end_time', '<', now())
            ->first();
    }

    /**
     * Get the latest resources.
     *
     * @param int $limit
     * @return Collection
     */
    public function getLatestResources(int $limit): Collection
    {
        return $this->queryWithRelations()
            ->where('is_published', 1)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Track a resource view by a user.
     *
     * @param int $userId
     * @param int $resourceId
     * @return void
     */
    public function trackResourceView(int $userId, int $resourceId): void
    {
        DB::table('recently_viewed_resources')->updateOrInsert(
            ['user_id' => $userId, 'resource_id' => $resourceId],
            ['viewed_at' => now()]
        );
    }

    /**
     * Get recently viewed resources for a user.
     *
     * @param int $userId
     * @param int $limit
     * @param int $hours
     * @return Collection
     */
    public function getRecentlyViewedResources(int $userId, int $limit, int $hours): Collection
    {
        return $this->model->newQuery()
            ->join('recently_viewed_resources', 'resources.id', '=', 'recently_viewed_resources.resource_id')
            ->where('recently_viewed_resources.user_id', $userId)
            ->where('recently_viewed_resources.viewed_at', '>=', now()->subHours($hours))
            ->where('resources.is_published', 1)
            ->orderByDesc('recently_viewed_resources.viewed_at')
            ->limit($limit)
            ->with([
                'category:id,name',
                'section:id,name,resource_type',
                'media:id,resource_id,media_type,duration_minutes,file_url',
            ])
            ->select('resources.*')
            ->get();
    }
}
