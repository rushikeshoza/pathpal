<?php declare(strict_types=1);

// app/Support/Resource/ResourceEditViewDataAssembler.php

namespace App\Support\Resource;

use App\Models\Resource;

/**
 * Builds the full variable bag for the admin resource edit view.
 */
final class ResourceEditViewDataAssembler
{
    public function __construct(
        private readonly ResourceFormViewDataResolver $resourceFormViewDataResolver,
        private readonly ResourceMediaPathResolver $resourceMediaPathResolver,
    ) {
    }

    /**
     * @param Resource $resource
     * @param string   $adminRoutePrefix
     *
     * @return array<string, mixed>
     */
    public function assembleForEdit(Resource $resource, string $adminRoutePrefix): array
    {
        $resource->loadMissing('media');

        return array_merge(
            $this->resourceFormViewDataResolver->resolveFormData($adminRoutePrefix),
            $this->resourceMediaPathResolver->resolveForView($resource),
            ['resource' => $resource],
        );
    }
}
