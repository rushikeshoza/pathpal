<?php declare(strict_types=1);

// app/Contracts/IMoodHistoryService.php

namespace App\Contracts;

use App\DTO\MoodHistory\MoodHistoryStatsDTO;
use Illuminate\Database\Eloquent\Builder;

interface IMoodHistoryService
{
    /**
     * @param array<string, mixed> $filters
     * @return Builder
     */
    public function workplaceEmployeeMoodHistoryQuery(array $filters = []): Builder;

    /**
     * @param array<string, mixed> $filters
     * @return MoodHistoryStatsDTO
     */
    public function workplaceEmployeeMoodHistoryStats(array $filters = []): MoodHistoryStatsDTO;

    /**
     * @param array<string, mixed> $filters
     * @return array<int, string> [workplaceId => workplaceName]
     */
    public function workplaceOptionsForMoodHistory(array $filters = []): array;
}

