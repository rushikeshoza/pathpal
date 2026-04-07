<?php declare(strict_types=1);

// app/Contracts/IUserPhotoPresignedUrlService.php

namespace App\Contracts;

use Illuminate\Support\Collection;

/**
 * Contract for resolving presigned S3 URLs for user photo collections.
 */
interface IUserPhotoPresignedUrlService
{
    /**
     * Append a `presigned_url` attribute to every photo in the collection.
     * Falls back to the stored path when S3 is unavailable or not configured.
     *
     * @param  Collection $photos
     * @return Collection
     */
    public function appendPresignedUrls(Collection $photos): Collection;

    /**
     * Append a `presigned_avatar` attribute to every user in the collection,
     * and their eager-loaded photos where applicable.
     *
     * @param  Collection $users
     * @return Collection
     */
    public function appendToUsers(Collection $users): Collection;
}
