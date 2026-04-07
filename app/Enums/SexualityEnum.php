<?php declare(strict_types=1);

namespace App\Enums;

/**
 * Enum for user sexuality.
 */
enum SexualityEnum: string
{
    case STRAIGHT = 'straight';
    case GAY = 'gay';
    case LESBIAN = 'lesbian';
    case BISEXUAL = 'bisexual';
    case BICURIOUS = 'bicurious';
    case FLUID = 'fluid';
    case PANSEXUAL = 'pansexual';
    case POLYSEXUAL = 'polysexual';
    case QUEER = 'queer';
    case PREFER_NOT_TO_SAY = 'prefer not to say';
}
