<?php declare(strict_types=1);

// app/Services/AffirmationService.php

namespace App\Services;

use App\Contracts\IResourceUploadDiskResolver;
use App\DTO\File\FileUploadDTO;
use App\Enums\AffirmationCanonicalType;
use App\Models\Affirmation;
use App\Repositories\AffirmationRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

/**
 * System affirmations: exactly two seeded rows (MORNING/EVENING); no create/delete.
 */
class AffirmationService
{
    /**
     * @param AffirmationRepository            $affirmationRepository
     * @param FileUploadService                $fileUploadService
     * @param IResourceUploadDiskResolver      $resourceUploadDiskResolver
     */
    public function __construct(
        protected AffirmationRepository $affirmationRepository,
        protected FileUploadService $fileUploadService,
        protected IResourceUploadDiskResolver $resourceUploadDiskResolver,
    ) {
    }

    /**
     * @return Builder
     */
    public function getAffirmationsQuery(): Builder
    {
        return $this->affirmationRepository->query();
    }

    /**
     * @param string $segment morning|evening|MORNING|EVENING
     */
    public function findByCanonicalType(string $segment): ?Affirmation
    {
        $canonical = AffirmationCanonicalType::tryFromRouteValue($segment);
        if ($canonical === null) {
            return null;
        }

        return $this->affirmationRepository->findByType($canonical->toDatabaseType());
    }

    /**
     * Update background, coach, description, timezone, title — not type or is_active.
     *
     * @param array<string, mixed> $data
     */
    public function updateConfigurationByCanonicalType(string $segment, array $data): bool
    {
        $affirmation = $this->findByCanonicalType($segment);
        if ($affirmation === null) {
            return false;
        }

        $payload = [];
        if (array_key_exists('title', $data)) {
            $payload['title'] = $data['title'] !== null && $data['title'] !== ''
                ? (string) $data['title']
                : $affirmation->title;
        }
        if (array_key_exists('description', $data)) {
            $payload['description'] = $data['description'];
        }
        if (array_key_exists('coach_id', $data)) {
            $payload['coach_id'] = $data['coach_id'] !== null ? (int) $data['coach_id'] : null;
        }
        if (array_key_exists('timezone', $data)) {
            $payload['timezone'] = $data['timezone'];
        }

        $path = $this->storeBackgroundImageIfProvided($data);
        if ($path !== null) {
            $payload['background_image'] = $path;
        }

        if ($payload === []) {
            return true;
        }

        return $affirmation->update($payload);
    }

    /**
     * @param string $segment morning|evening|…
     */
    public function toggleActiveByCanonicalType(string $segment, bool $isActive): bool
    {
        $affirmation = $this->findByCanonicalType($segment);
        if ($affirmation === null) {
            return false;
        }

        return $affirmation->update(['is_active' => $isActive]);
    }

    /**
     * Admin JSON: both seeded rows with resolved background URLs.
     *
     * @return list<array<string, mixed>>
     */
    public function getAdminIndexPayload(): array
    {
        return $this->affirmationRepository
            ->getSeededPairOrdered()
            ->map(fn (Affirmation $a) => $this->serializeAffirmationForAdmin($a))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function serializeAffirmationForAdmin(Affirmation $affirmation): array
    {
        $rawBg = $affirmation->getAttributes()['background_image'] ?? null;

        return [
            'uuid' => $affirmation->uuid,
            'type' => $this->canonicalTypeString($affirmation->type),
            'title' => $affirmation->title,
            'description' => $affirmation->description,
            'coach_id' => $affirmation->coach_id,
            'timezone' => $affirmation->timezone,
            'is_active' => (bool) $affirmation->is_active,
            'background_image_path' => $rawBg !== null && $rawBg !== '' ? (string) $rawBg : null,
            'background_image_url' => $this->getBackgroundImageUrl(
                $rawBg !== null && $rawBg !== '' ? (string) $rawBg : null
            ),
            'created_at' => $affirmation->created_at,
        ];
    }

    /**
     * @param string|null $dbType
     */
    private function canonicalTypeString(?string $dbType): string
    {
        return match ($dbType) {
            'MORNING' => AffirmationCanonicalType::Morning->value,
            'EVENING' => AffirmationCanonicalType::Evening->value,
            default => strtolower((string) $dbType),
        };
    }

    /**
     * @param string|null $storedPath
     */
    public function getBackgroundImageUrl(?string $storedPath): ?string
    {
        if ($storedPath === null || $storedPath === '') {
            return null;
        }

        $url = $storedPath;
        if (! str_starts_with($storedPath, 'http://') && ! str_starts_with($storedPath, 'https://')) {
            $diskName = $this->resourceUploadDiskResolver->resolve();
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
     * @param array<string, mixed> $data
     */
    private function storeBackgroundImageIfProvided(array $data): ?string
    {
        if (empty($data['background_image']) || ! $data['background_image']->isValid()) {
            return null;
        }

        $file = $data['background_image'];
        $disk = $this->resourceUploadDiskResolver->resolve();
        $fileUploadDTO = new FileUploadDTO(
            fileData: $file,
            storageEngine: $disk,
            filePath: 'affirmations'
        );
        $stored = $this->fileUploadService->upload($fileUploadDTO);

        return $stored !== false ? (string) $stored : null;
    }
}
