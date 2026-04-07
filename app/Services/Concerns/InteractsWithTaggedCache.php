<?php
namespace App\Services\Concerns;

use Illuminate\Support\Facades\Cache;

trait InteractsWithTaggedCache
{
    /**
     * Summary of TTL_SECONDS
     * @var int
     */
    protected const TTL_SECONDS = 3600;

    /**
     * Summary of taggedStore
     * @param array $tags
     */
    protected function taggedStore(array $tags)
    {
        return Cache::store(config('cache.default'))->tags($tags);
    }

    /**
     * Summary of userTags
     * @param int $userId
     * @return string[]
     */
    protected function userTags(int $userId): array
    {
        return ["user_{$userId}"];
    }
}
