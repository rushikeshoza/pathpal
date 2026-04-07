<?php declare(strict_types=1);

// app/Services/MoodHistory/MoodHistoryService.php

namespace App\Services\MoodHistory;

use App\Contracts\IMoodHistoryRepository;
use App\Contracts\IMoodHistoryService;
use App\DTO\MoodHistory\MoodHistoryStatsDTO;
use App\Enums\MoodEnum;
use Illuminate\Database\Eloquent\Builder;

final class MoodHistoryService implements IMoodHistoryService
{
    public function __construct(private readonly IMoodHistoryRepository $repository)
    {
    }

    /**
     * @inheritDoc
     */
    public function workplaceEmployeeMoodHistoryQuery(array $filters = []): Builder
    {
        return $this->repository->workplaceEmployeeMoodHistoryQuery($filters);
    }

    /**
     * @inheritDoc
     */
    public function workplaceEmployeeMoodHistoryStats(array $filters = []): MoodHistoryStatsDTO
    {
        $raw = $this->repository->workplaceEmployeeMoodHistoryStats($filters);
        $counts = is_array($raw['counts_by_mood'] ?? null) ? $raw['counts_by_mood'] : [];

        return new MoodHistoryStatsDTO(
            totalEntries: (int) ($raw['total_entries'] ?? 0),
            totalEmployees: (int) ($raw['total_employees'] ?? 0),
            avgMoodScore: $this->nullableFloat($raw['avg_mood_score'] ?? null),
            countsByMood: $this->normalizeCountsByMood($counts),
        );
    }

    /**
     * @inheritDoc
     */
    public function workplaceOptionsForMoodHistory(array $filters = []): array
    {
        return $this->repository->workplaceOptionsForMoodHistory($filters);
    }

    /**
     * @param mixed $value
     * @return float|null
     */
    private function nullableFloat(mixed $value): ?float
    {
        if ($value === null) {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    /**
     * @param array<string, mixed> $counts
     * @return array<string, int>
     */
    private function normalizeCountsByMood(array $counts): array
    {
        $out = [];
        foreach (MoodEnum::cases() as $mood) {
            $key = $mood->value;
            $out[$key] = (int) ($counts[$key] ?? 0);
        }

        return $out;
    }
}

