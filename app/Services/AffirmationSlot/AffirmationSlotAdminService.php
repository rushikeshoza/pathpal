<?php declare(strict_types=1);

// app/Services/AffirmationSlot/AffirmationSlotAdminService.php

namespace App\Services\AffirmationSlot;

use App\Models\AffirmationSlot;
use App\Repositories\AffirmationSlotRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Admin-facing helpers for slots (query/view/format/delete).
 */
class AffirmationSlotAdminService
{
    /**
     * @param AffirmationSlotRepository $slotRepository
     */
    public function __construct(protected AffirmationSlotRepository $slotRepository)
    {
    }

    /**
     * @return Builder
     */
    public function getSlotsQuery(): Builder
    {
        return $this->slotRepository->query();
    }

    /**
     * Slot with parent affirmation for admin detail view.
     *
     * @param string $uuid
     *
     * @return AffirmationSlot|null
     */
    public function findSlotForAdminView(string $uuid): ?AffirmationSlot
    {
        $slot = $this->slotRepository->findByUuidLoose($uuid);
        if ($slot === null) {
            return null;
        }
        $slot->load(['affirmation:id,type,title']);

        return $slot;
    }

    /**
     * DB stores instants in UTC; show wall time in the slot's affirmation timezone.
     *
     * @param Carbon|null $instant
     * @param string|null $timezone
     *
     * @return string
     */
    public function formatSlotInstantForDisplay(?Carbon $instant, ?string $timezone): string
    {
        if ($instant === null) {
            return '-';
        }
        $tz = $timezone !== null && trim($timezone) !== ''
            ? trim($timezone)
            : (string) config('app.timezone', 'UTC');

        return $instant->copy()->timezone($tz)->format('Y-m-d H:i');
    }

    /**
     * @param string $slotUuid
     */
    public function deleteSlotByUuid(string $slotUuid): bool
    {
        return $this->slotRepository->deleteByUuidLoose($slotUuid);
    }
}

