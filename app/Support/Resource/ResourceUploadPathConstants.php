<?php declare(strict_types=1);

// app/Support/Resource/ResourceUploadPathConstants.php

namespace App\Support\Resource;

/**
 * Default storage path segments for resource file uploads (override via config when needed).
 */
final class ResourceUploadPathConstants
{
    /** @var string */
    public const AUDIO = 'resources/audio';

    /** @var string */
    public const PDF = 'resources/pdfs';

    /** @var string */
    public const IMAGE = 'resources/images';
}
