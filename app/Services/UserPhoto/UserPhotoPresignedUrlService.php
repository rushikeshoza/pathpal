<?php declare(strict_types=1);

// app/Services/UserPhoto/UserPhotoPresignedUrlService.php

namespace App\Services\UserPhoto;

use App\Contracts\IUserPhotoPresignedUrlService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/**
 * Resolves temporary (presigned) S3 URLs for a collection of UserPhoto models.
 *
 * The application stores the uploaded object key in `path`.
 * When Storage::disk('s3') is not available (e.g. on local), the service
 * gracefully falls back to Storage::url(path).
 */
class UserPhotoPresignedUrlService implements IUserPhotoPresignedUrlService
{
    /**
     * @param  Collection $photos
     * @return Collection
     */
    public function appendPresignedUrls(Collection $photos): Collection
    {
        $expiryMinutes = (int) config('filesystems.temporary_url_expiry', 10);
        $expiry        = now()->addMinutes($expiryMinutes);

        return $photos->each(function ($photo) use ($expiry): void {
            $fullPath = rtrim((string)($photo->path ?? ''), '/') . '/' . ltrim((string)($photo->name ?? ''), '/');
            $photo->presigned_url = $this->resolveUrl($fullPath, $expiry);
        });
    }

    /**
     * @param  Collection $users
     * @return Collection
     */
    public function appendToUsers(Collection $users): Collection
    {
        $expiryMinutes = (int) config('filesystems.temporary_url_expiry', 10);
        $expiry        = now()->addMinutes($expiryMinutes);

        return $users->each(function ($user) use ($expiry): void {
            // Priority 1: Use explicitly marked profile picture from photos relation
            if ($user->relationLoaded('photos') && $user->photos instanceof Collection) {
                $profilePic = $user->photos->firstWhere('is_profile_picture', true) ?? $user->photos->first();
                if ($profilePic) {
                    $fullPath = rtrim((string)($profilePic->path ?? ''), '/') . '/' .
                                ltrim((string)($profilePic->name ?? ''), '/');
                    $user->presigned_avatar = $this->resolveUrl($fullPath, $expiry);
                }

                // Also resolve URLs for all photos in the the collection
                $user->photos->each(function ($photo) use ($expiry): void {
                    $fullPath = rtrim((string)($photo->path ?? ''), '/') . '/' .
                                ltrim((string)($photo->name ?? ''), '/');
                    $photo->presigned_url = $this->resolveUrl($fullPath, $expiry);
                });
            }

            // Priority 2: Fallback to users.avatar if presigned_avatar is still empty
            if (empty($user->presigned_avatar) && !empty($user->avatar)) {
                $user->presigned_avatar = $this->resolveUrl((string) $user->avatar, $expiry);
            }
        });
    }

    /**
     * Build the presigned URL for a single photo, falling back to public URL.
     *
     * @param  string $path
     * @param  \Carbon\Carbon|\DateTimeInterface $expiry
     * @return string
     */
    private function resolveUrl(string $path, mixed $expiry): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $key = trim($path, '/');

        // Skip directory-only paths or empty keys
        if ($key === '' || str_ends_with($path, '/') || !str_contains(basename($path), '.')) {
            return '';
        }

        try {
            $url = Storage::disk('s3')->temporaryUrl($key, $expiry);
        } catch (\Throwable $e) {
            $url = Storage::url($key);
        }

        return $url;
    }
}
