<?php declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Http\UploadedFile;

/**
 * Admin workshop update service contract.
 */
interface IAdminWorkshopUpdateService
{
    /**
     * Update workshop details and optionally upload assets.
     *
     * @param int $id Workshop identifier.
     * @param array $data Validated update payload.
     * @param UploadedFile|null $workshopImage Optional workshop image file.
     * @param UploadedFile|null $preRecordedVideo Optional pre-recorded video file.
     * @return bool True if the workshop was updated.
     */
    public function updateWorkshop(
        int $id,
        array $data,
        ?UploadedFile $workshopImage,
        ?UploadedFile $preRecordedVideo
    ): bool;
}

