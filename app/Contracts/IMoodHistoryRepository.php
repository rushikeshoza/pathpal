<?php declare(strict_types=1);

// app/Contracts/IMoodHistoryRepository.php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface IMoodHistoryRepository
{
    /**
     * Workplace employee mood history query (excludes individual users).
     *
     * @param array<string, mixed> $filters
     * @return Builder
     */
    public function workplaceEmployeeMoodHistoryQuery(array $filters = []): Builder;

    /**
     * Aggregated stats for workplace employee mood history.
     *
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    public function workplaceEmployeeMoodHistoryStats(array $filters = []): array;

    /**
     * Workplace dropdown options for mood history filters.
     *
     * @param array<string, mixed> $filters
     * @return array<int, string> [workplaceId => workplaceName]
     */
    public function workplaceOptionsForMoodHistory(array $filters = []): array;
}

