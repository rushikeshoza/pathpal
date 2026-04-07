<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceUpdateService.php

namespace App\Contracts\Resource;

interface IResourceUpdateService
{
    /**
     * @param string $resourceUuid
     * @param array $resourceData
     * @return bool
     */
    public function updateResource(string $resourceUuid, array $resourceData): bool;
}
