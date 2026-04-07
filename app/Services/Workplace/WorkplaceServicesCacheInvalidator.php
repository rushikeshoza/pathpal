<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceServicesCacheInvalidator.php

namespace App\Services\Workplace;

/**
 * Invalidates cached workplace service dropdown payloads.
 */
class WorkplaceServicesCacheInvalidator
{
    /**
     * @param int $workplaceId
     * @return void
     */
    public function forget(int $workplaceId): void
    {
        cache()->forget($this->cacheKey($workplaceId));
    }

    /**
     * @param int $workplaceId
     * @return string
     */
    private function cacheKey(int $workplaceId): string
    {
        return sprintf('workplace:%d:services', $workplaceId);
    }
}
