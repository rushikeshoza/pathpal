<?php declare(strict_types=1);

// app/DTO/Workplace/WorkplaceEmployeeCsvImportResultDTO.php

namespace App\DTO\Workplace;

/**
 * Outcome of a workplace employee CSV import run (used for cache + UI).
 */
final readonly class WorkplaceEmployeeCsvImportResultDTO
{
    /**
     * @param string               $status                  pending|processing|completed|failed
     * @param int                  $adminUserId
     * @param int                  $workplaceId
     * @param string               $workplaceName
     * @param int                  $importedCount
     * @param array<int, string>   $skippedDuplicateEmails
     * @param array<int, array{line:int, value:string, reason:string, detail?:string}> $invalidRows
     * @param string|null          $failureMessage
     * @param int                  $chunksTotal             Queued chunk jobs (0 if not chunked yet).
     * @param int                  $chunksDone              Chunk jobs finished (merged into this report).
     * @param int                  $sourceDataRowCount      Non-empty data rows counted during split (0 if unknown).
     */
    public function __construct(
        public string $status,
        public int $adminUserId,
        public int $workplaceId,
        public string $workplaceName,
        public int $importedCount,
        public array $skippedDuplicateEmails,
        public array $invalidRows,
        public ?string $failureMessage,
        public int $chunksTotal = 0,
        public int $chunksDone = 0,
        public int $sourceDataRowCount = 0,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toCacheArray(): array
    {
        return [
            'status' => $this->status,
            'admin_user_id' => $this->adminUserId,
            'workplace_id' => $this->workplaceId,
            'workplace_name' => $this->workplaceName,
            'imported_count' => $this->importedCount,
            'skipped_duplicate_emails' => $this->skippedDuplicateEmails,
            'invalid_rows' => $this->invalidRows,
            'failure_message' => $this->failureMessage,
            'chunks_total' => $this->chunksTotal,
            'chunks_done' => $this->chunksDone,
            'source_data_row_count' => $this->sourceDataRowCount,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toApiArray(): array
    {
        return [
            'status' => $this->status,
            'imported_count' => $this->importedCount,
            'skipped_duplicate_emails' => $this->skippedDuplicateEmails,
            'invalid_rows' => $this->invalidRows,
            'failure_message' => $this->failureMessage,
            'workplace_name' => $this->workplaceName,
            'chunks_total' => $this->chunksTotal,
            'chunks_done' => $this->chunksDone,
            'source_data_row_count' => $this->sourceDataRowCount,
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return self|null
     */
    public static function fromCacheArray(array $data): ?self
    {
        if (! isset($data['status'], $data['admin_user_id'], $data['workplace_id'], $data['workplace_name'])) {
            return null;
        }

        $invalid = [];
        if (is_array($data['invalid_rows'] ?? null)) {
            foreach ($data['invalid_rows'] as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $entry = [
                    'line' => (int) ($row['line'] ?? 0),
                    'value' => (string) ($row['value'] ?? ''),
                    'reason' => (string) ($row['reason'] ?? 'invalid_email'),
                ];
                if (isset($row['detail']) && (string) $row['detail'] !== '') {
                    $entry['detail'] = (string) $row['detail'];
                }

                $invalid[] = $entry;
            }
        }

        return new self(
            (string) $data['status'],
            (int) $data['admin_user_id'],
            (int) $data['workplace_id'],
            (string) $data['workplace_name'],
            (int) ($data['imported_count'] ?? 0),
            is_array($data['skipped_duplicate_emails'] ?? null)
                ? array_values(array_map('strval', $data['skipped_duplicate_emails']))
                : [],
            $invalid,
            isset($data['failure_message']) ? (string) $data['failure_message'] : null,
            (int) ($data['chunks_total'] ?? 0),
            (int) ($data['chunks_done'] ?? 0),
            (int) ($data['source_data_row_count'] ?? 0),
        );
    }
}
