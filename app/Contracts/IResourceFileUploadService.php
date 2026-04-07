<?php declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Resource admin file URLs, chunked uploads, and storage paths.
 */
interface IResourceFileUploadService
{
    /**
     * @return string|null
     */
    public function getFileUrl(?string $path): ?string;

    /**
     * @return int
     */
    public function getChunkSizeBytes(): int;

    /**
     * @return array{completed: bool, path: string|null}
     */
    public function uploadChunkedFile(Request $request): array;

    /**
     * @return string Stored relative path
     */
    public function uploadFile(UploadedFile $fileData, string $basePath): string;

    /**
     * @return string
     */
    public function getUploadBasePathByTarget(string $target): string;
}
