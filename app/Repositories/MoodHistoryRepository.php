<?php declare(strict_types=1);

// app/Repositories/MoodHistoryRepository.php

namespace App\Repositories;

use App\Contracts\IMoodHistoryRepository;
use App\Enums\MoodEnum;
use App\Enums\UserTypeEnum;
use App\Models\MoodHistory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class MoodHistoryRepository implements IMoodHistoryRepository
{
    private const USERS_TABLE = 'users';

    private const WORKPLACES_TABLE = 'workplaces';

    private const WORKPLACE_NAME_COLUMN = 'name';

    private const MOOD_TABLE = 'mood_history';

    private const MOOD_DATE_COLUMN = 'mood_date';

    private const FILTER_WORKPLACE_ID = 'workplace_id';

    private const FILTER_MOOD = 'mood';

    private const FILTER_START_DATE = 'start_date';

    private const FILTER_END_DATE = 'end_date';

    public function __construct(private readonly MoodHistory $model)
    {
    }

    /**
     * Base query used for both listing and stats (no select/order).
     *
     * @return Builder
     */
    private function baseWorkplaceEmployeeMoodHistoryQuery(): Builder
    {
        /** @var Builder $query */
        $query = $this->model->newQuery()
            ->join(self::USERS_TABLE, self::USERS_TABLE . '.id', '=', self::MOOD_TABLE . '.user_id')
            ->join(
                self::WORKPLACES_TABLE,
                self::WORKPLACES_TABLE . '.id',
                '=',
                self::USERS_TABLE . '.workplace_id'
            )
            ->whereNull(self::USERS_TABLE . '.deleted_at')
            ->where(self::USERS_TABLE . '.account_type', '=', strtoupper(UserTypeEnum::WORKPLACE->value));

        return $query;
    }

    /**
     * @inheritDoc
     */
    public function workplaceEmployeeMoodHistoryQuery(array $filters = []): Builder
    {
        $base = $this->baseWorkplaceEmployeeMoodHistoryQuery();
        $this->applyFilters($base, $filters);

        return $base
            ->select([
                self::MOOD_TABLE . '.id',
                self::MOOD_TABLE . '.uuid',
                self::MOOD_TABLE . '.user_id',
                self::MOOD_TABLE . '.mood',
                self::MOOD_TABLE . '.' . self::MOOD_DATE_COLUMN,
                self::MOOD_TABLE . '.created_at',
                self::USERS_TABLE . '.first_name',
                self::USERS_TABLE . '.last_name',
                self::USERS_TABLE . '.email',
                self::WORKPLACES_TABLE . '.id as workplace_id',
                self::WORKPLACES_TABLE . '.' . self::WORKPLACE_NAME_COLUMN . ' as workplace_name',
            ]);

    }

    /**
     * @inheritDoc
     */
    public function workplaceEmployeeMoodHistoryStats(array $filters = []): array
    {
        $base = $this->baseWorkplaceEmployeeMoodHistoryQuery();
        $this->applyFilters($base, $filters);

        $totals = (clone $base)->selectRaw('COUNT(*) as total_entries')
            ->selectRaw('COUNT(DISTINCT mood_history.user_id) as total_employees')
            ->selectRaw('AVG(mood_history.mood_score) as avg_mood_score')
            ->first();

        $counts = (clone $base)->select([
            'mood_history.mood',
            DB::raw('COUNT(*) as total'),
        ])->groupBy('mood_history.mood')->pluck('total', 'mood_history.mood')->toArray();

        return [
            'total_entries' => (int) ($totals->total_entries ?? 0),
            'total_employees' => (int) ($totals->total_employees ?? 0),
            'avg_mood_score' => isset($totals->avg_mood_score) ? (float) $totals->avg_mood_score : null,
            'counts_by_mood' => $counts,
        ];
    }

    /**
     * @inheritDoc
     */
    public function workplaceOptionsForMoodHistory(array $filters = []): array
    {
        $base = $this->baseWorkplaceEmployeeMoodHistoryQuery();
        $this->applyFilters($base, $this->withoutWorkplaceIdFilter($filters));

        return (clone $base)
            ->select([
                self::WORKPLACES_TABLE . '.id',
                self::WORKPLACES_TABLE . '.' . self::WORKPLACE_NAME_COLUMN,
            ])
            ->distinct()
            ->orderBy(self::WORKPLACES_TABLE . '.' . self::WORKPLACE_NAME_COLUMN)
            ->pluck(
                self::WORKPLACES_TABLE . '.' . self::WORKPLACE_NAME_COLUMN,
                self::WORKPLACES_TABLE . '.id',
            )
            ->map(fn ($name): string => (string) $name)
            ->toArray();
    }

    /**
     * @param Builder $query
     * @param array<string, mixed> $filters
     * @return void
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        $this->applyWorkplaceFilter($query, $filters[self::FILTER_WORKPLACE_ID] ?? null);
        $this->applyMoodFilter($query, $filters[self::FILTER_MOOD] ?? null);
        $this->applyDateRangeFilter(
            $query,
            $filters[self::FILTER_START_DATE] ?? null,
            $filters[self::FILTER_END_DATE] ?? null
        );
    }

    /**
     * @param Builder $query
     * @param mixed $workplaceId
     * @return void
     */
    private function applyWorkplaceFilter(Builder $query, mixed $workplaceId): void
    {
        $id = is_numeric($workplaceId) ? (int) $workplaceId : 0;
        if ($id <= 0) {
            return;
        }

        $query->where(self::WORKPLACES_TABLE . '.id', '=', $id);
    }

    /**
     * @param Builder $query
     * @param mixed $mood
     * @return void
     */
    private function applyMoodFilter(Builder $query, mixed $mood): void
    {
        $raw = is_string($mood) ? trim($mood) : '';
        if ($raw === '') {
            return;
        }

        $value = Str::upper($raw);
        if (MoodEnum::tryFrom($value) === null) {
            return;
        }

        $query->where(self::MOOD_TABLE . '.mood', '=', $value);
    }

    /**
     * @param Builder $query
     * @param mixed $startDate
     * @param mixed $endDate
     * @return void
     */
    private function applyDateRangeFilter(Builder $query, mixed $startDate, mixed $endDate): void
    {
        $start = $this->dateStringOrNull($startDate);
        $end = $this->dateStringOrNull($endDate);

        if ($start === null && $end === null) {
            return;
        }

        if ($start !== null && $end !== null) {
            $from = min($start, $end);
            $to = max($start, $end);
            $query->whereBetween(self::MOOD_TABLE . '.' . self::MOOD_DATE_COLUMN, [$from, $to]);
            return;
        }

        if ($start !== null) {
            $query->where(self::MOOD_TABLE . '.' . self::MOOD_DATE_COLUMN, '>=', $start);
            return;
        }

        $query->where(self::MOOD_TABLE . '.' . self::MOOD_DATE_COLUMN, '<=', (string) $end);
    }

    /**
     * @param mixed $value
     * @return string|null
     */
    private function dateStringOrNull(mixed $value): ?string
    {
        $raw = is_string($value) ? trim($value) : '';
        if ($raw === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            return null;
        }

        $dt = \DateTimeImmutable::createFromFormat('!Y-m-d', $raw);
        $errors = \DateTimeImmutable::getLastErrors();
        $hasErrors = is_array($errors)
            && (((int) ($errors['warning_count'] ?? 0)) > 0 || ((int) ($errors['error_count'] ?? 0)) > 0);
        return $dt !== false && ! $hasErrors ? $raw : null;
    }

    /**
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    private function withoutWorkplaceIdFilter(array $filters): array
    {
        unset($filters[self::FILTER_WORKPLACE_ID]);

        return $filters;
    }
}

