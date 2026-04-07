<?php declare(strict_types=1);

// app/Support/Workplace/WorkplaceEmployeeCsvImportConfig.php

namespace App\Support\Workplace;

/**
 * Configuration constants for workplace employee CSV import (admin).
 */
final class WorkplaceEmployeeCsvImportConfig
{
    public const MAX_FILE_BYTES = 5_242_880;

    public const MAX_FILE_KILOBYTES = 5_120;

    /**
     * Canonical CSV column keys (after header normalization).
     */
    public const REQUIRED_COLUMN_KEYS = ['email'];

    public const STORAGE_DIRECTORY = 'workplace-employee-csv-imports';

    public const CACHE_KEY_PREFIX = 'workplace_employee_csv_import_report:';

    public const CACHE_TTL_SECONDS = 86_400;

    public const SAMPLE_FILENAME = 'workplace-employees-sample.csv';

    /** Max data rows per queued chunk job (excluding header). */
    public const CHUNK_DATA_ROWS = 300;

    /** Subfolder under {@see self::STORAGE_DIRECTORY} for split chunk files (per report UUID). */
    public const IMPORT_SESSION_FOLDER = 'sessions';

    /**
     * Relative directory on the local disk for one import run's chunk CSV files.
     *
     * @param string $reportUuid
     * @return string
     */
    public static function importSessionRelativePath(string $reportUuid): string
    {
        return self::STORAGE_DIRECTORY . '/' . self::IMPORT_SESSION_FOLDER . '/' . $reportUuid;
    }

    /**
     * Cache lock key for merging chunk outcomes into the import report.
     *
     * @param string $reportUuid
     * @return string
     */
    public static function mergeLockKey(string $reportUuid): string
    {
        return self::CACHE_KEY_PREFIX . 'merge:' . $reportUuid;
    }
}
