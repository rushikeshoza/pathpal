<?php declare(strict_types=1);

// app/Support/Workplace/WorkplaceEmployeeCsvImportHeaderKit.php

namespace App\Support\Workplace;

/**
 * Header normalization and column index resolution for workplace employee CSV files.
 */
final class WorkplaceEmployeeCsvImportHeaderKit
{
    /**
     * @var array<string, array<int, string>>
     */
    private const HEADER_ALIASES = [
        'source_line' => ['source_line', 'line', 'lineno'],
        'email' => ['email', 'email_address'],
    ];

    /**
     * Headers written to internal chunk CSVs.
     *
     * @var list<string>
     */
    public const CHUNK_FILE_HEADER_CELLS = [
        'source_line',
        'email',
    ];

    /**
     * @param array<int, string|null> $firstRow
     * @return array<int, string>
     */
    public function normalizeHeaderRow(array $firstRow): array
    {
        $headers = [];
        foreach ($firstRow as $i => $cell) {
            $normalized = $this->normalizeHeaderCell($cell);
            if ($i === 0) {
                $normalized = $this->stripUtf8Bom($normalized);
            }

            $headers[$i] = $normalized;
        }

        return $headers;
    }

    /**
     * @param array<int, string> $headers
     * @param array<int, string> $canonicalKeys
     * @return array<string, int>|null
     */
    public function resolveColumnIndexesForKeys(array $headers, array $canonicalKeys): ?array
    {
        $indexes = [];
        foreach ($canonicalKeys as $key) {
            $idx = $this->findColumnIndexForKey($headers, $key);
            if ($idx === null) {
                return null;
            }

            $indexes[$key] = $idx;
        }

        return $indexes;
    }

    /**
     * @param array<int, string> $headers
     * @param string             $canonicalKey
     * @return int|null
     */
    private function findColumnIndexForKey(array $headers, string $canonicalKey): ?int
    {
        $aliases = self::HEADER_ALIASES[$canonicalKey] ?? [$canonicalKey];

        foreach ($headers as $index => $name) {
            if (in_array($name, $aliases, true)) {
                return (int) $index;
            }
        }

        return null;
    }

    /**
     * @param string|null $cell
     * @return string
     */
    private function normalizeHeaderCell(?string $cell): string
    {
        return mb_strtolower(trim((string) $cell));
    }

    /**
     * @param string $value
     * @return string
     */
    private function stripUtf8Bom(string $value): string
    {
        if (str_starts_with($value, "\xEF\xBB\xBF")) {
            return substr($value, 3);
        }

        return $value;
    }
}
