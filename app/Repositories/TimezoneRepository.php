<?php declare(strict_types=1);
// app/Repositories/TimezoneRepository.php

namespace App\Repositories;

use App\Models\Timezone;
use Illuminate\Database\Eloquent\Collection;

/**
 * Read-only repository for timezone dropdowns and lookups.
 */
class TimezoneRepository
{
    /**
     * @param Timezone $timezone
     */
    public function __construct(private readonly Timezone $timezone)
    {
    }

    /**
     * @return Collection<int, Timezone>
     */
    public function getDropdownList(): Collection
    {
        return $this->timezone
            ->newQuery()
            ->select(['id', 'name', 'label'])
            ->orderBy('label')
            ->get();
    }

    /**
     * @param int $timezoneId
     * @return string|null
     */
    public function findNameById(int $timezoneId): ?string
    {
        $name = $this->timezone
            ->newQuery()
            ->whereKey($timezoneId)
            ->value('name');

        return is_string($name) && trim($name) !== '' ? $name : null;
    }
}

