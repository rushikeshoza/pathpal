<?php declare(strict_types=1);

// app/Support/Workplace/WorkplaceEmployeeCsvImportCsvIteration.php

namespace App\Support\Workplace;

/**
 * Line-by-line iteration over source CSVs and prepared chunk files.
 */
final class WorkplaceEmployeeCsvImportCsvIteration
{
    /**
     * @param WorkplaceEmployeeCsvImportCsvAccess $csvAccess Shared open / map / cell helpers.
     */
    public function __construct(private readonly WorkplaceEmployeeCsvImportCsvAccess $csvAccess)
    {
    }

    /**
     * @param string   $absolutePath
     * @param callable $onRow function(int $lineNumber, array<string,string> $cells): void
     * @return bool
     */
    public function eachDataRow(string $absolutePath, callable $onRow): bool
    {
        $map = $this->csvAccess->columnIndexMap($absolutePath);
        if ($map === null) {
            return false;
        }

        $file = $this->csvAccess->openForRead($absolutePath);
        if ($file === null) {
            return false;
        }

        $file->fgetcsv();
        $lineNumber = 2;

        while (! $file->eof()) {
            $row = $file->fgetcsv();
            if ($row === false) {
                break;
            }

            if (! $this->csvAccess->isCsvRowEmpty($row)) {
                $onRow($lineNumber, $this->csvAccess->extractRowCells($row, $map));
            }

            $lineNumber++;
        }

        return true;
    }

    /**
     * @param string   $absolutePath
     * @param callable $onRow function(int $sourceLine, array<string,string> $cells): void
     * @return bool
     */
    public function eachPreparedChunkRow(string $absolutePath, callable $onRow): bool
    {
        $map = $this->csvAccess->chunkColumnIndexMap($absolutePath);
        if ($map === null) {
            return false;
        }

        $file = $this->csvAccess->openForRead($absolutePath);
        if ($file === null) {
            return false;
        }

        $file->fgetcsv();
        while (! $file->eof()) {
            $row = $file->fgetcsv();
            if ($row === false) {
                break;
            }

            if ($this->csvAccess->isCsvRowEmpty($row)) {
                continue;
            }

            $sourceLine = (int) trim((string) ($row[$map['source_line']] ?? 0));
            $onRow($sourceLine, $this->csvAccess->extractRowCells($row, $map));
        }

        return true;
    }
}
