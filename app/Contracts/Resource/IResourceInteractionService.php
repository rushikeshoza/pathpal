<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceInteractionService.php

namespace App\Contracts\Resource;

interface IResourceInteractionService
{
    /**
     * @param  int  $userId
     * @param  int  $resourceId
     * @return void
     */
    public function trackView(int $userId, int $resourceId): void;
}
