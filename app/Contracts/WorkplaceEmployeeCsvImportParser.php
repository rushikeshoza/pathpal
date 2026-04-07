<?php declare(strict_types=1);

// app/Contracts/WorkplaceEmployeeCsvImportParser.php

namespace App\Contracts;

/**
 * Contract for parsing and splitting workplace employee roster CSV uploads.
 */
interface WorkplaceEmployeeCsvImportParser
{
    /**
     * Whether the first row defines required import columns (normalized header check).
     *
     * @param string $absolutePath
     * @return bool
     */
    public function hasRequiredColumnHeaders(string $absolutePath): bool;

    /**
     * Stream an uploaded CSV into smaller canonical chunk files for parallel queue workers.
     *
     * @param string $sourceAbsolutePath      Full path to the original upload.
     * @param string $targetDirectoryAbsolute Directory to create chunk files in (must be writable).
     * @param string $storageAppRootAbsolute  Local disk root for relative paths.
     * @param int    $maxDataRowsPerChunk     Data rows per chunk file (excluding header).
     * @return array{paths: list<string>, data_row_count: int}|false
     */
    public function splitSourceIntoChunkRelativePaths(
        string $sourceAbsolutePath,
        string $targetDirectoryAbsolute,
        string $storageAppRootAbsolute,
        int $maxDataRowsPerChunk,
    ): array|false;

    /**
     * Iterate rows from a prepared chunk file (with source_line column).
     *
     * @param string   $absolutePath
     * @param callable $onRow        function(int $sourceLine, array<string,string> $cells): void
     * @return bool
     */
    public function eachPreparedChunkRow(string $absolutePath, callable $onRow): bool;
}
