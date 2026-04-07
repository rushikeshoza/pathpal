<?php declare(strict_types=1);

// app/DTO/MoodHistory/MoodHistoryStatsDTO.php

namespace App\DTO\MoodHistory;

final class MoodHistoryStatsDTO
{
    /**
     * @param int $totalEntries
     * @param int $totalEmployees
     * @param float|null $avgMoodScore
     * @param array<string, int> $countsByMood
     */
    public function __construct(
        public readonly int $totalEntries,
        public readonly int $totalEmployees,
        public readonly ?float $avgMoodScore,
        public readonly array $countsByMood,
    ) {
    }
}

