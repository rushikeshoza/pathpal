<?php declare(strict_types=1);

namespace App\DTO\Web\Onboarding;

use Illuminate\Http\UploadedFile;

/**
 * Class PhotoUploadDTO
 *
 * Immutable DTO for photo upload step.
 *
 * @package App\DTO\Web\Onboarding
 */
readonly class PhotoUploadDTO
{
    /**
     * @param  UploadedFile  $file
     * @param  int           $position
     */
    public function __construct(
        public UploadedFile $file,
        public int $position,
    ) {}

    /**
     * Create DTO from request.
     *
     * @param  array  $data
     * @return self
     */
    public static function fromRequest(array $data): self
    {
        return new self(
            file: $data['file'],
            position: (int) $data['position'],
        );
    }
}
