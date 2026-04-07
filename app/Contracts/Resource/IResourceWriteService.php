<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceWriteService.php

namespace App\Contracts\Resource;

use Illuminate\Database\Eloquent\Model;

interface IResourceWriteService
{
    /**
     * @param  array  $resourceData
     * @return Model
     */
    public function createResource(array $resourceData): Model;

    /**
     * @param  string  $resourceUuid
     * @param  array   $resourceData
     * @return bool
     */
    public function updateResource(string $resourceUuid, array $resourceData): bool;

    /**
     * @param  string  $resourceUuid
     * @return bool
     */
    public function deleteResourceByUuid(string $resourceUuid): bool;
}
