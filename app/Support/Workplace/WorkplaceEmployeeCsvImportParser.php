<?php declare(strict_types=1);

// app/Support/Workplace/WorkplaceEmployeeCsvImportParser.php

namespace App\Support\Workplace;

use App\Contracts\WorkplaceEmployeeCsvImportParser as WorkplaceEmployeeCsvImportParserContract;

/**
 * Reads workplace employee roster CSV (email column).
 */
final class WorkplaceEmployeeCsvImportParser implements WorkplaceEmployeeCsvImportParserContract
{
    /**
     * @param WorkplaceEmployeeCsvImportCsvAccess        $csvAccess Row / header access.
     * @param WorkplaceEmployeeCsvImportCsvIteration     $csvIteration Data + chunk row loops.
     * @param WorkplaceEmployeeCsvImportSourceSplitter     $sourceSplitter Chunk file dispatch.
     */
    public function __construct(
        private readonly WorkplaceEmployeeCsvImportCsvAccess $csvAccess,
        private readonly WorkplaceEmployeeCsvImportCsvIteration $csvIteration,
        private readonly WorkplaceEmployeeCsvImportSourceSplitter $sourceSplitter,
    ) {
    }

    /**
     * Map canonical keys to zero-based column indexes, or null if headers are invalid.
     *
     * @param string $absolutePath
     * @return array<string, int>|null
     */
    public function columnIndexMap(string $absolutePath): ?array
    {
        return $this->csvAccess->columnIndexMap($absolutePath);
    }

    /**
     * @param string $absolutePath
     * @return bool
     */
    public function hasRequiredColumnHeaders(string $absolutePath): bool
    {
        return $this->csvAccess->columnIndexMap($absolutePath) !== null;
    }

    /**
     * @param string   $absolutePath
     * @param callable $onRow        function(
     *                               int $lineNumber,
     *                               array{
     *                                   email:string,
     *                               } $cells
     *                           ): void
     * @return bool
     */
    public function eachDataRow(string $absolutePath, callable $onRow): bool
    {
        return $this->csvIteration->eachDataRow($absolutePath, $onRow);
    }

    /**
     * @param string $sourceAbsolutePath
     * @param string $targetDirectoryAbsolute
     * @param string $storageAppRootAbsolute
     * @param int    $maxDataRowsPerChunk
     * @return array{paths: list<string>, data_row_count: int}|false
     */
    public function splitSourceIntoChunkRelativePaths(
        string $sourceAbsolutePath,
        string $targetDirectoryAbsolute,
        string $storageAppRootAbsolute,
        int $maxDataRowsPerChunk,
    ): array|false {
        return $this->sourceSplitter->splitSourceIntoChunkRelativePaths(
            $sourceAbsolutePath,
            $targetDirectoryAbsolute,
            $storageAppRootAbsolute,
            $maxDataRowsPerChunk,
        );
    }

    /**
     * @param string   $absolutePath
     * @param callable $onRow        function(
     *                               int $sourceLine,
     *                               array{
     *                                   email:string,
     *                               } $cells
     *                           ): void
     * @return bool
     */
    public function eachPreparedChunkRow(string $absolutePath, callable $onRow): bool
    {
        return $this->csvIteration->eachPreparedChunkRow($absolutePath, $onRow);
    }
}
