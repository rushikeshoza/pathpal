<?php declare(strict_types=1);

namespace App\Contracts;

use App\Models\Resource;

/**
 * Builds persisted resource attributes from validated admin request data.
 */
interface IResourcePayloadBuilderService
{
    /**
     * @param array<string, mixed> $resourceData
     *
     * @return array<string, mixed>
     */
    public function buildPayload(
        array $resourceData,
        string $sectionType,
        ?Resource $existingResource = null
    ): array;
}
