<?php declare(strict_types=1);

// app/Support/Workplace/WorkplaceEmployeeCsvImportChunkSplitPipeline.php

namespace App\Support\Workplace;

/**
 * Internal loop that writes source CSV data rows into sequential chunk files.
 */
final class WorkplaceEmployeeCsvImportChunkSplitPipeline
{
    /**
     * @param WorkplaceEmployeeCsvImportCsvAccess $csvAccess Path + cell helpers.
     */
    public function __construct(private readonly WorkplaceEmployeeCsvImportCsvAccess $csvAccess)
    {
    }

    /**
     * @param string             $sourceAbsolutePath
     * @param string             $targetDirectoryAbsolute
     * @param string             $storageAppRootAbsolute
     * @param int                $maxDataRowsPerChunk
     * @param array<string, int> $map
     * @return array{paths: list<string>, data_row_count: int}|false
     */
    public function streamRowsIntoChunkFiles(
        string $sourceAbsolutePath,
        string $targetDirectoryAbsolute,
        string $storageAppRootAbsolute,
        int $maxDataRowsPerChunk,
        array $map,
    ): array|false {
        $file = $this->csvAccess->openForRead($sourceAbsolutePath);
        if ($file === null) {
            return false;
        }

        $file->fgetcsv();
        $state = [
            'lineNumber' => 2,
            'partIndex' => 0,
            'countInPart' => 0,
            'dataRowCount' => 0,
            'out' => null,
            'relativePaths' => [],
        ];

        while (! $file->eof()) {
            $row = $file->fgetcsv();
            if ($row === false) {
                break;
            }

            if ($this->csvAccess->isCsvRowEmpty($row)) {
                $state['lineNumber']++;

                continue;
            }

            /** @var array<int, string|null> $dataRow */
            $dataRow = $row;

            $opened = $this->ensureChunkHandleForRow(
                $state,
                $targetDirectoryAbsolute,
                $storageAppRootAbsolute,
                $maxDataRowsPerChunk,
            );
            if ($opened === false) {
                $this->closeChunkHandle($state['out']);

                return false;
            }

            $this->writeMappedRowToOpenChunk($state, $dataRow, $map);
            $state['lineNumber']++;
        }

        $this->closeChunkHandle($state['out']);

        return [
            'paths' => $state['relativePaths'],
            'data_row_count' => $state['dataRowCount'],
        ];
    }

    /**
     * @param array<string, mixed> $state
     * @param string               $targetDirectoryAbsolute
     * @param string               $storageAppRootAbsolute
     * @param int                  $maxDataRowsPerChunk
     * @return bool
     */
    private function ensureChunkHandleForRow(
        array &$state,
        string $targetDirectoryAbsolute,
        string $storageAppRootAbsolute,
        int $maxDataRowsPerChunk,
    ): bool {
        $needsNew = $state['out'] === null || $state['countInPart'] >= $maxDataRowsPerChunk;
        if (! $needsNew) {
            return true;
        }

        $this->closeChunkHandle($state['out']);
        $state['out'] = null;

        return $this->openNextChunkFile($state, $targetDirectoryAbsolute, $storageAppRootAbsolute);
    }

    /**
     * @param array<string, mixed> $state
     * @param string               $targetDirectoryAbsolute
     * @param string               $storageAppRootAbsolute
     * @return bool
     */
    private function openNextChunkFile(
        array &$state,
        string $targetDirectoryAbsolute,
        string $storageAppRootAbsolute,
    ): bool {
        $absoluteChunk = $targetDirectoryAbsolute . '/part_' . sprintf('%03d', $state['partIndex']) . '.csv';
        $handle = fopen($absoluteChunk, 'wb');
        if ($handle === false) {
            return false;
        }

        $state['out'] = $handle;
        fputcsv($handle, WorkplaceEmployeeCsvImportHeaderKit::CHUNK_FILE_HEADER_CELLS);
        $state['relativePaths'][] = $this->csvAccess->absolutePathToStorageRelative(
            $storageAppRootAbsolute,
            $absoluteChunk,
        );
        $state['partIndex']++;
        $state['countInPart'] = 0;

        return true;
    }

    /**
     * @param array<string, mixed>    $state
     * @param array<int, string|null> $row
     * @param array<string, int>      $map
     * @return void
     */
    private function writeMappedRowToOpenChunk(array &$state, array $row, array $map): void
    {
        /** @var resource $out */
        $out = $state['out'];
        $lineNumber = (int) $state['lineNumber'];
        $cells = $this->csvAccess->extractRowCells($row, $map);
        fputcsv($out, [
            (string) $lineNumber,
            $cells['email'],
        ]);
        $state['countInPart']++;
        $state['dataRowCount']++;
    }

    /**
     * @param mixed $out
     * @return void
     */
    private function closeChunkHandle(mixed $out): void
    {
        if (is_resource($out)) {
            fclose($out);
        }
    }
}
