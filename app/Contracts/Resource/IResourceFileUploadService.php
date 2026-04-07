<?php declare(strict_types=1);

// app/Contracts/Resource/IResourceFileUploadService.php

namespace App\Contracts\Resource;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

interface IResourceFileUploadService
{
    /**
     * @param  Request  $request
     * @return array
     */
    public function uploadChunkedFile(Request $request): array;

    /**
     * @param UploadedFile $fileData
     * @param string $basePath
     * @return string
     */
    public function uploadFile(UploadedFile $fileData, string $basePath): string;

    /**
     * @return int
     */
    public function getChunkSizeBytes(): int;
}
