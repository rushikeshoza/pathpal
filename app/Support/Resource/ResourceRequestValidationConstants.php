<?php declare(strict_types=1);

// app/Support/Resource/ResourceRequestValidationConstants.php

namespace App\Support\Resource;

/**
 * Shared Laravel validation rule fragments for resource admin FormRequests.
 */
final class ResourceRequestValidationConstants
{
    /** @var string */
    public const UPLOADED_PATH_MAX = 'max:500';

    /** @var string */
    public const AUDIO_FILE_MIMES = 'mimes:mp3,wav';

    /** @var string */
    public const AUDIO_FILE_MAX_KILOBYTES = 'max:20480';
}
