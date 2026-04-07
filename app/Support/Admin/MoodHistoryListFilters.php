<?php declare(strict_types=1);

// app/Support/Admin/MoodHistoryListFilters.php

namespace App\Support\Admin;

use Illuminate\Http\Request;

/**
 * Query keys for Mood History listing, DataTables, and CSV export (single source of truth).
 */
final class MoodHistoryListFilters
{
    /**
     * @var list<string>
     */
    public const KEYS = ['workplace_id', 'mood', 'start_date', 'end_date'];

    /**
     * @param Request $request
     * @return array<string, mixed>
     */
    public static function fromRequest(Request $request): array
    {
        return $request->only(self::KEYS);
    }

    /**
     * @return array<string, mixed>
     */
    public static function fromCurrentHttpRequest(): array
    {
        return request()->only(self::KEYS);
    }
}
