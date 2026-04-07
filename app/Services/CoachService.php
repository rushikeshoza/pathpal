<?php

namespace App\Services;

use App\Repositories\CoachRepository;
use App\DTO\File\FileUploadDTO;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CoachService
{
    /**
     * @var CoachRepository The repository for dealing with coach data.
     */
    protected $coachRepository;

    /**
     * @var FileUploadService Same upload path as resource files (S3 when configured).
     */
    protected FileUploadService $fileUploadService;

    /**
     * @param CoachRepository $coachRepository The repository for interacting with coach data.
     * @param FileUploadService $fileUploadService
     */
    public function __construct(CoachRepository $coachRepository, FileUploadService $fileUploadService)
    {
        $this->coachRepository = $coachRepository;
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Get the query builder for coach.
     * @return Builder
     */
    public function getCoachesQuery(): Builder
    {
        return $this->coachRepository->query();
    }

    /**
     * Create a new coach.
     * @param array $coachData The data for creating the coach.
     * @return Model The created coach data.
     */
    public function createCoach(array $coachData): Model
    {
        $payload = [
            'coach_name' => $coachData['coach_name'],
            'bio' => $coachData['bio'] ?? null,
        ];

        $specialityIds = $this->resolveSpecialityIds($coachData);

        $profileImagePath = $this->storeProfileImageIfProvided($coachData);
        if ($profileImagePath !== null) {
            $payload['profile_image'] = $profileImagePath;
        }

        $coach = $this->coachRepository->create($payload);

        if (! empty($specialityIds)) {
            $coach->specialities()->sync($specialityIds);
        }

        return $coach;
    }

    /**
     * Update an existing coach.
     *
     * @param string $coachUuid The UUID of the coach to be updated.
     * @param array $coachData The data for updating the coach.
     * @return bool True on successful update, false otherwise.
     */
    public function updateCoach(string $coachUuid, array $coachData): bool
    {
        $coach = $this->coachRepository->findByUuid($coachUuid);

        $payload = [
            'coach_name' => $coachData['coach_name'],
            'bio' => $coachData['bio'] ?? null,
        ];

        $profileImagePath = $this->storeProfileImageIfProvided($coachData);
        if ($profileImagePath !== null) {
            $payload['profile_image'] = $profileImagePath;
        }

        $updated = $coach->update($payload);

        $specialityIds = $this->resolveSpecialityIds($coachData);

        $coach->specialities()->sync($specialityIds);

        return $updated;
    }

    /**
     * Resolve speciality ids from request payload.
     *
     * @param array $coachData
     * @return array<int, int>
     */
    private function resolveSpecialityIds(array $coachData): array
    {
        $specialityIds = $coachData['specialities'] ?? [];

        return array_values(array_unique($specialityIds));
    }

    /**
     * Store coach profile image and return stored path.
     *
     * @param array $coachData
     * @return string|null
     */
    private function storeProfileImageIfProvided(array $coachData): ?string
    {
        if (empty($coachData['profile_image']) || ! $coachData['profile_image']->isValid()) {
            return null;
        }

        $file = $coachData['profile_image'];
        $disk = $this->resolveUploadDisk();
        $fileUploadDTO = new FileUploadDTO(
            fileData: $file,
            storageEngine: $disk,
            filePath: 'coaches'
        );
        $stored = $this->fileUploadService->upload($fileUploadDTO);

        return $stored !== false ? (string) $stored : null;
    }

    /**
     * Browser-ready URL for displaying a coach profile image (S3 temporary URL or disk URL).
     *
     * @param string|null $storedPath Object key, relative path, or absolute URL.
     * @return string|null
     */
    public function getProfileImageUrl(?string $storedPath): ?string
    {
        if ($storedPath === null || $storedPath === '') {
            return null;
        }

        $url = $storedPath;
        if (! str_starts_with($storedPath, 'http://') && ! str_starts_with($storedPath, 'https://')) {
            $diskName = $this->resolveUploadDisk();
            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk($diskName);

            if ($diskName === 's3') {
                $expiryMinutes = (int) config('resources.temporary_url_expiry_minutes', 10);
                $url = $disk->temporaryUrl($storedPath, now()->addMinutes($expiryMinutes));
            } else {
                $url = $disk->url($storedPath);
            }
        }

        return $url;
    }

    /**
     * Match ResourceService: prefer resources.uploads.disk (e.g. s3), fallback when S3 not configured.
     *
     * @return string
     */
    private function resolveUploadDisk(): string
    {
        $preferredDisk = (string) config('resources.uploads.disk', config('filesystems.default'));

        if ($preferredDisk !== 's3') {
            return $preferredDisk;
        }

        if ($this->isS3Configured()) {
            return 's3';
        }

        return (string) config('resources.uploads.fallback_disk', config('filesystems.default'));
    }

    /**
     * @return bool
     */
    private function isS3Configured(): bool
    {
        if (! class_exists('League\\Flysystem\\AwsS3V3\\PortableVisibilityConverter')) {
            return false;
        }

        $s3 = (array) config('filesystems.disks.s3', []);

        return ! empty($s3['key'])
            && ! empty($s3['secret'])
            && ! empty($s3['region'])
            && ! empty($s3['bucket']);
    }

    /**
     * Find a coach by its UUID.
     *
     * @param string $uuid The UUID of the coach.
     * @return Model|null The coach model or null if not found.
     */
    public function findByCoachUuid(string $uuid): ?Model
    {
        return $this->coachRepository->findByUuid($uuid);
    }

    /**
     * Deleting an existing coach.
     * @param string $coachUuid The Uuid of the coach to be deleted.
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteCoachByUuid(string $coachUuid): bool
    {
        return $this->coachRepository->deleteByUuid($coachUuid);
    }
}
