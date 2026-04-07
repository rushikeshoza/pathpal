<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceDeleteService.php

namespace App\Contracts\Resource;

interface IResourceDeleteService
{
    /**
     * @param string $resourceUuid
     * @return bool
     */
    public function deleteResourceByUuid(string $resourceUuid): bool;
}
