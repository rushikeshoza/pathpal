<?php declare(strict_types=1);

// app/Exports/MoodHistoryExport.php

namespace App\Exports;

use App\Contracts\IMoodHistoryService;
use App\Enums\MoodEnum;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

final class MoodHistoryExport implements FromQuery, WithHeadings, WithMapping
{
    /**
     * @param array<string, mixed> $filters
     */
    public function __construct(
        private readonly array $filters,
        private readonly IMoodHistoryService $moodHistoryService,
    ) {
    }

    /**
     * @return Builder
     */
    public function query(): Builder
    {
        return $this->moodHistoryService
            ->workplaceEmployeeMoodHistoryQuery($this->filters)
            ->orderByDesc('mood_history.mood_date')
            ->orderByDesc('mood_history.id');
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            trans('mood-history.employee_name'),
            trans('mood-history.email'),
            trans('mood-history.workplace_name'),
            trans('mood-history.mood_selected_date'),
            trans('mood-history.mood'),
        ];
    }

    /**
     * @param object $row Query row (joined users + workplaces + mood_history).
     * @return array<int, string>
     */
    public function map($row): array
    {
        $first = isset($row->first_name) ? trim((string) $row->first_name) : '';
        $last = isset($row->last_name) ? trim((string) $row->last_name) : '';
        $full = trim($first . ' ' . $last);

        $email = isset($row->email) ? trim((string) $row->email) : '';
        $workplace = isset($row->workplace_name) ? trim((string) $row->workplace_name) : '';

        return [
            $full !== '' ? $full : '-',
            $email !== '' ? $email : '-',
            $workplace !== '' ? $workplace : '-',
            $this->formatMoodDate($row->mood_date ?? null),
            $this->formatMoodLabel($row->mood ?? null),
        ];
    }

    /**
     * @param mixed $raw
     * @return string
     */
    private function formatMoodDate(mixed $raw): string
    {
        if ($raw instanceof DateTimeInterface) {
            return $raw->format('Y-m-d');
        }

        $value = trim((string) ($raw ?? ''));

        return $value !== '' ? $value : '-';
    }

    /**
     * @param mixed $raw
     * @return string
     */
    private function formatMoodLabel(mixed $raw): string
    {
        if ($raw instanceof MoodEnum) {
            return $raw->label();
        }

        $value = trim((string) ($raw ?? ''));
        $enum = $value !== '' ? MoodEnum::tryFrom($value) : null;

        return $enum ? $enum->label() : '-';
    }
}
