<?php declare(strict_types=1);

// app/Services/Resource/ResourceFileUploadService.php

namespace App\Services\Resource;

use App\Contracts\IResourceFileUploadService as AdminResourceFileUploadService;
use App\Contracts\IResourceUploadDiskResolver;
use App\Contracts\Resource\IResourceFileUploadService as LegacyResourceFileUploadService;
use App\DTO\File\FileUploadDTO;
use App\Exceptions\ResourceUploadChunkMissingException;
use App\Services\FileUploadService;
use App\Support\Resource\ResourceUploadPathConstants;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResourceFileUploadService implements
    AdminResourceFileUploadService,
    LegacyResourceFileUploadService
{
    public function __construct(
        private readonly IResourceUploadDiskResolver $resourceUploadDiskResolver,
        private readonly FileUploadService $fileUploadService,
    ) {
    }

    public function getFileUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $diskName = $this->resourceUploadDiskResolver->resolve();
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk($diskName);

        if ($diskName === 's3') {
            $expiryMinutes = (int) config('resources.temporary_url_expiry_minutes', 10);

            return $disk->temporaryUrl($path, now()->addMinutes($expiryMinutes));
        }

        return $disk->url($path);
    }

    public function getChunkSizeBytes(): int
    {
        return (int) config('resources.uploads.chunk_size_bytes', 5 * 1024 * 1024);
    }

    public function uploadChunkedFile(Request $request): array
    {
        $uploadId = (string) $request->input('upload_id');
        $chunkIndex = (int) $request->input('chunk_index');
        $totalChunks = (int) $request->input('total_chunks');
        $target = (string) $request->input('target');
        $originalName = (string) $request->input('original_name');
        $chunk = $request->file('chunk');

        if (! $chunk instanceof UploadedFile) {
            throw ValidationException::withMessages([
                'chunk' => [trans('validation.required', ['attribute' => 'chunk'])],
            ]);
        }

        $tempDisk = Storage::disk('local');
        $tempDir = "chunks/resources/{$uploadId}";
        $tempDisk->put(
            "{$tempDir}/part_{$chunkIndex}",
            file_get_contents($chunk->getRealPath())
        );

        $parts = collect($tempDisk->files($tempDir))
            ->filter(fn (string $file): bool => str_contains($file, '/part_'))
            ->sortBy(
                fn (string $file): int => (int) str_replace('part_', '', basename($file))
            )
            ->values();

        if ($parts->count() < $totalChunks) {
            return ['completed' => false, 'path' => null];
        }

        $assembledFilename = 'assembled_' . Str::random(10) . '_' . basename($originalName);
        $assembledRelativePath = "{$tempDir}/{$assembledFilename}";
        $assembledAbsolutePath = $tempDisk->path($assembledRelativePath);

        $handle = fopen($assembledAbsolutePath, 'ab');

        foreach (range(0, $totalChunks - 1) as $index) {
            $partPath = "{$tempDir}/part_{$index}";

            if (! $tempDisk->exists($partPath)) {
                if (is_resource($handle)) {
                    fclose($handle);
                }

                $tempDisk->delete($assembledRelativePath);

                throw new ResourceUploadChunkMissingException(
                    trans('resources.validation.chunk_missing')
                );
            }

            fwrite($handle, $tempDisk->get($partPath));
        }

        fclose($handle);

        $assembledFile = new UploadedFile(
            $assembledAbsolutePath,
            basename($originalName),
            $chunk->getClientMimeType(),
            null,
            true
        );

        $storedPath = $this->uploadFile(
            $assembledFile,
            $this->getUploadBasePathByTarget($target)
        );

        $tempDisk->deleteDirectory($tempDir);

        return ['completed' => true, 'path' => $storedPath];
    }

    public function uploadFile(UploadedFile $fileData, string $basePath): string
    {
        $uploadDTO = new FileUploadDTO(
            fileData: $fileData,
            storageEngine: $this->resourceUploadDiskResolver->resolve(),
            filePath: $basePath
        );

        return (string) $this->fileUploadService->upload($uploadDTO);
    }

    public function getUploadBasePathByTarget(string $target): string
    {
        return match ($target) {
            'audio' => (string) config(
                'resources.uploads.audio_path',
                ResourceUploadPathConstants::AUDIO
            ),
            'pdf' => (string) config(
                'resources.uploads.pdf_path',
                ResourceUploadPathConstants::PDF
            ),
            default => (string) config(
                'resources.uploads.image_path',
                ResourceUploadPathConstants::IMAGE
            ),
        };
    }
}
