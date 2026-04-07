<?php declare(strict_types=1);

// app/Services/Resource/ResourceInteractionService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceInteractionService;
use App\Contracts\IResourceRepository;

class ResourceInteractionService implements IResourceInteractionService
{
    /**
     * @param IResourceRepository $resourceRepository
     */
    public function __construct(
        protected IResourceRepository $resourceRepository
    ) {}

    /**
     * @param  int  $userId
     * @param  int  $resourceId
     * @return void
     */
    public function trackView(int $userId, int $resourceId): void
    {
        $this->resourceRepository->trackResourceView($userId, $resourceId);
    }
}
