<?php declare(strict_types=1);

// app/Contracts/IResourceUploadDiskResolver.php

namespace App\Contracts;

/**
 * Resolves the filesystem disk used for resource-style uploads (S3 vs local fallback).
 */
interface IResourceUploadDiskResolver
{
    /**
     * Preferred disk from config, with S3 fallback when credentials are incomplete.
     *
     * @return string Disk name for {@see \Illuminate\Support\Facades\Storage::disk()}
     */
    public function resolve(): string;
}
