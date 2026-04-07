<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceCreateService.php

namespace App\Contracts\Resource;

use Illuminate\Database\Eloquent\Model;

interface IResourceCreateService
{
    /**
     * @param array $resourceData
     * @return Model
     */
    public function createResource(array $resourceData): Model;
}
