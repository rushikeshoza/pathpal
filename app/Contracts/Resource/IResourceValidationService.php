<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceValidationService.php

namespace App\Contracts\Resource;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

interface IResourceValidationService
{
    /**
     * @param int $sectionId
     * @param int $categoryId
     * @return Model
     * @throws ValidationException
     */
    public function validateSectionForCategory(int $sectionId, int $categoryId): Model;

    /**
     * @param array $resourceData
     * @param string $sectionType
     * @param Resource|null $existingResource
     * @throws ValidationException
     */
    public function assertResourceDataValid(
        array $resourceData,
        string $sectionType,
        ?Resource $existingResource
    ): void;
}
