<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceFileDeleteService.php

namespace App\Contracts\Resource;

interface IResourceFileDeleteService
{
    /**
     * @param string|null $path
     * @return bool
     */
    public function deleteFile(?string $path): bool;
}
