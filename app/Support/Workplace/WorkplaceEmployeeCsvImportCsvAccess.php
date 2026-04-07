<?php declare(strict_types=1);

// app/Support/Workplace/WorkplaceEmployeeCsvImportCsvAccess.php

namespace App\Support\Workplace;

use SplFileObject;

/**
 * Opens CSV files, resolves column maps, and exposes row/cell helpers.
 */
final class WorkplaceEmployeeCsvImportCsvAccess
{
    /**
     * @param WorkplaceEmployeeCsvImportHeaderKit $headerKit Header parsing helpers.
     */
    public function __construct(private readonly WorkplaceEmployeeCsvImportHeaderKit $headerKit)
    {
    }

    /**
     * Map canonical keys to zero-based column indexes, or null if headers are invalid.
     *
     * @param string $absolutePath
     * @return array<string, int>|null
     */
    public function columnIndexMap(string $absolutePath): ?array
    {
        $file = $this->openForRead($absolutePath);
        if ($file === null) {
            return null;
        }

        $firstRow = $file->fgetcsv();
        if ($firstRow === false || $firstRow === [null] || $firstRow === []) {
            return null;
        }

        $headers = $this->headerKit->normalizeHeaderRow($firstRow);

        return $this->resolveColumnIndexes($headers);
    }

    /**
     * Column map for prepared chunk files (includes source_line).
     *
     * @param string $absolutePath
     * @return array<string, int>|null
     */
    public function chunkColumnIndexMap(string $absolutePath): ?array
    {
        $file = $this->openForRead($absolutePath);
        if ($file === null) {
            return null;
        }

        $firstRow = $file->fgetcsv();
        if ($firstRow === false || $firstRow === [null] || $firstRow === []) {
            return null;
        }

        $headers = $this->headerKit->normalizeHeaderRow($firstRow);

        return $this->headerKit->resolveColumnIndexesForKeys(
            $headers,
            WorkplaceEmployeeCsvImportHeaderKit::CHUNK_FILE_HEADER_CELLS,
        );
    }

    /**
     * @param string $absolutePath
     * @return SplFileObject|null
     */
    public function openForRead(string $absolutePath): ?SplFileObject
    {
        if (! is_readable($absolutePath)) {
            return null;
        }

        $file = new SplFileObject($absolutePath, 'r');
        $file->setFlags(SplFileObject::READ_CSV | SplFileObject::DROP_NEW_LINE);

        return $file;
    }

    /**
     * @param string $storageAppRootAbsolute
     * @param string $absoluteFilePath
     * @return string
     */
    public function absolutePathToStorageRelative(string $storageAppRootAbsolute, string $absoluteFilePath): string
    {
        $root = rtrim(str_replace('\\', '/', $storageAppRootAbsolute), '/');
        $path = str_replace('\\', '/', $absoluteFilePath);

        if (str_starts_with($path, $root . '/')) {
            return substr($path, strlen($root) + 1);
        }

        return ltrim($path, '/');
    }

    /**
     * @param array<int, string|null>|false $row
     * @return bool
     */
    public function isCsvRowEmpty(array|false $row): bool
    {
        if ($row === false || $row === []) {
            return true;
        }

        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array<int, string|null> $row
     * @param array<string, int>      $map
     * @return array{email:string}
     */
    public function extractRowCells(array $row, array $map): array
    {
        return [
            'email' => trim((string) ($row[$map['email']] ?? '')),
        ];
    }

    /**
     * @param array<int, string> $headers
     * @return array<string, int>|null
     */
    private function resolveColumnIndexes(array $headers): ?array
    {
        return $this->headerKit->resolveColumnIndexesForKeys(
            $headers,
            WorkplaceEmployeeCsvImportConfig::REQUIRED_COLUMN_KEYS,
        );
    }
}
