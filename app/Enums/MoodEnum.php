<?php declare(strict_types=1);

// app/Enums/MoodEnum.php

namespace App\Enums;

enum MoodEnum: string
{
    case VERY_UNHAPPY = 'VERY_UNHAPPY';
    case UNHAPPY = 'UNHAPPY';
    case NEUTRAL = 'NEUTRAL';
    case HAPPY = 'HAPPY';
    case VERY_HAPPY = 'VERY_HAPPY';

    public function label(): string
    {
        return match ($this) {
            self::VERY_UNHAPPY => 'Very Unhappy',
            self::UNHAPPY => 'Unhappy',
            self::NEUTRAL => 'Neutral',
            self::HAPPY => 'Happy',
            self::VERY_HAPPY => 'Very Happy',
        };
    }
}

