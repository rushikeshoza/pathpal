<?php declare(strict_types=1);

// app/Services/Resource/ResourceFileDeleteService.php

namespace App\Services\Resource;

use App\Contracts\Resource\IResourceFileDeleteService;
use Illuminate\Support\Facades\Storage;

class ResourceFileDeleteService implements IResourceFileDeleteService
{
    /**
     * @param string|null $path
     * @return bool
     */
    public function deleteFile(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        $disk = (string) config('resources.uploads.disk', config('filesystems.default'));
        
        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }

        return false;
    }
}
