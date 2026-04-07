<?php declare(strict_types=1);

// app/Http/Requests/AffirmationSlot/AffirmationSlotRules.php

namespace App\Http\Requests\AffirmationSlot;

/**
 * Shared validation fragments for affirmation slot preview/generate flows.
 */
final class AffirmationSlotRules
{
    public const DURATION_MINUTES = 'required|integer|in:15,30,45,60';
}
