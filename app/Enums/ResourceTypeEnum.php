<?php

namespace App\Enums;

enum ResourceTypeEnum: string
{
    case AUDIO_VIDEO = 'AUDIO_VIDEO';
    case PDF = 'PDF';
    case CONTENT = 'CONTENT';
    case WORKSHOP = 'WORKSHOP';
}
