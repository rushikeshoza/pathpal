<?php declare(strict_types=1);

// app/Support/Workplace/WorkplaceEmployeeCsvImportSourceSplitter.php

namespace App\Support\Workplace;

/**
 * Validates inputs and delegates streaming split to the chunk pipeline.
 */
final class WorkplaceEmployeeCsvImportSourceSplitter
{
    /**
     * @param WorkplaceEmployeeCsvImportCsvAccess            $csvAccess File + cell helpers.
     * @param WorkplaceEmployeeCsvImportChunkSplitPipeline   $splitPipeline Row-to-chunk writer loop.
     */
    public function __construct(
        private readonly WorkplaceEmployeeCsvImportCsvAccess $csvAccess,
        private readonly WorkplaceEmployeeCsvImportChunkSplitPipeline $splitPipeline,
    ) {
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
        $map = $this->csvAccess->columnIndexMap($sourceAbsolutePath);
        if ($map === null) {
            return false;
        }

        if (! $this->ensureTargetDirectoryExists($targetDirectoryAbsolute)) {
            return false;
        }

        return $this->splitPipeline->streamRowsIntoChunkFiles(
            $sourceAbsolutePath,
            $targetDirectoryAbsolute,
            $storageAppRootAbsolute,
            $maxDataRowsPerChunk,
            $map,
        );
    }

    /**
     * @param string $targetDirectoryAbsolute
     * @return bool
     */
    private function ensureTargetDirectoryExists(string $targetDirectoryAbsolute): bool
    {
        if (is_dir($targetDirectoryAbsolute)) {
            return true;
        }

        return mkdir($targetDirectoryAbsolute, 0755, true) || is_dir($targetDirectoryAbsolute);
    }
}
