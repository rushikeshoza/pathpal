<?php declare(strict_types=1);

namespace App\Contracts;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

/**
 * Section/category lookup and resource payload validation by section type.
 */
interface IResourceAdminValidationService
{
    /**
     * @throws ValidationException
     */
    public function findSectionForCategoryOrFailValidation(int $sectionId, int $categoryId): Model;

    /**
     * @param array<string, mixed> $resourceData
     *
     * @throws ValidationException
     */
    public function assertResourceDataValidForSectionType(
        array $resourceData,
        string $sectionType,
        ?Resource $existingResource
    ): void;
}
