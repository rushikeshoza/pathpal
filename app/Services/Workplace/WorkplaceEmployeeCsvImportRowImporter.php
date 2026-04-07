<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceEmployeeCsvImportRowImporter.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceEmployeeCsvImportParser;
use App\Contracts\WorkplaceEmployeeRepository;
use App\Contracts\WorkplaceEmployeeUserRepository;
use App\Exceptions\WorkplaceEmployeeCsvImportException;
use App\Support\Workplace\WorkplaceEmployeeUserCreationValidation;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * Imports rows from one prepared chunk file and merges outcomes into the shared report.
 */
final class WorkplaceEmployeeCsvImportRowImporter
{
    /**
     * @param WorkplaceEmployeeRepository             $workplaceEmployeeRepository Roster persistence.
     * @param WorkplaceEmployeeUserRepository         $workplaceEmployeeUserRepository User existence checks.
     * @param AdminWorkplaceEmployeeUserService       $adminWorkplaceEmployeeUserService Row creation.
     * @param WorkplaceEmployeeCsvImportParser        $csvParser Chunk iteration.
     * @param WorkplaceEmployeeCsvImportReportCache   $reportCache Report merge.
     */
    public function __construct(
        private readonly WorkplaceEmployeeRepository $workplaceEmployeeRepository,
        private readonly WorkplaceEmployeeUserRepository $workplaceEmployeeUserRepository,
        private readonly AdminWorkplaceEmployeeUserService $adminWorkplaceEmployeeUserService,
        private readonly WorkplaceEmployeeCsvImportParser $csvParser,
        private readonly WorkplaceEmployeeCsvImportReportCache $reportCache,
    ) {
    }

    /**
     * @param string $chunkRelativePath
     * @param int    $workplaceId
     * @param int    $adminUserId
     * @param string $workplaceName
     * @param string $reportUuid
     * @return void
     */
    public function applyImportChunkFile(
        string $chunkRelativePath,
        int $workplaceId,
        int $adminUserId,
        string $workplaceName,
        string $reportUuid,
    ): void {
        unset($adminUserId, $workplaceName);

        $disk = Storage::disk('local');
        $absolute = $disk->path($chunkRelativePath);
        if (! is_readable($absolute)) {
            throw new WorkplaceEmployeeCsvImportException('Chunk file not readable: ' . $chunkRelativePath);
        }

        $partial = $this->importRowsFromPreparedChunk($absolute, $workplaceId);
        $this->reportCache->mergeChunkOutcomeUnderLock($reportUuid, $partial);
    }

    /**
     * @param string $absoluteChunkPath
     * @param int    $workplaceId
     * @return array{imported:int, skipped:list<string>, invalid:list<array<string, mixed>>}
     */
    private function importRowsFromPreparedChunk(string $absoluteChunkPath, int $workplaceId): array
    {
        $chunk = [
            'rosterEmails' => $this->workplaceEmployeeRepository->existingActiveEmailLowercaseMap($workplaceId),
            'seenInFile' => [],
            'imported' => 0,
            'skippedDuplicates' => [],
            'invalidRows' => [],
        ];

        $parsed = $this->csvParser->eachPreparedChunkRow($absoluteChunkPath, function (int $line, array $cells) use (
            &$chunk,
            $workplaceId,
        ): void {
            $this->applyChunkDataRow($line, $cells, $workplaceId, $chunk);
        });

        if (! $parsed) {
            throw new WorkplaceEmployeeCsvImportException('Invalid prepared chunk CSV structure.');
        }

        return [
            'imported' => $chunk['imported'],
            'skipped' => array_values(array_unique($chunk['skippedDuplicates'])),
            'invalid' => $chunk['invalidRows'],
        ];
    }

    /**
     * @param int    $line
     * @param array<string, string> $cells
     * @param int    $workplaceId
     * @param array{
     *     rosterEmails: array<string, true>,
     *     seenInFile: array<string, true>,
     *     imported: int,
     *     skippedDuplicates: list<string>,
     *     invalidRows: list<array<string, mixed>>
     * } $chunk
     * @return void
     */
    private function applyChunkDataRow(int $line, array $cells, int $workplaceId, array &$chunk): void
    {
        $classified = $this->classifyChunkRow($line, $cells, $workplaceId, $chunk);
        $kind = $classified['kind'];
        if ($kind === 'empty') {
            return;
        }

        if ($kind === 'invalid') {
            $chunk['invalidRows'][] = [
                'line' => $classified['line'],
                'value' => $classified['value'],
                'reason' => 'validation_error',
                'detail' => $classified['detail'],
            ];

            return;
        }

        if ($kind === 'skip') {
            /** @var string $skipEmail */
            $skipEmail = $classified['email'];
            $chunk['skippedDuplicates'][] = $skipEmail;

            return;
        }

        $this->insertChunkRowOrSkipOnConflict(
            $classified['valid'],
            $classified['emailLower'],
            $workplaceId,
            $chunk,
        );
    }

    /**
     * @param int    $line
     * @param array<string, string> $cells
     * @param int    $workplaceId
     * @param array{
     *     rosterEmails: array<string, true>,
     *     seenInFile: array<string, true>,
     *     imported: int,
     *     skippedDuplicates: list<string>,
     *     invalidRows: list<array<string, mixed>>
     * } $chunk
     * @return array<string, mixed>
     */
    private function classifyChunkRow(int $line, array $cells, int $workplaceId, array $chunk): array
    {
        unset($workplaceId);

        $out = ['kind' => 'empty'];
        if (! $this->isRowCellsAllEmpty($cells)) {
            $validator = Validator::make($cells, [
                'email' => WorkplaceEmployeeUserCreationValidation::emailRulesForCsvRow(),
            ]);

            if ($validator->fails()) {
                $out = [
                    'kind' => 'invalid',
                    'line' => $line,
                    'value' => (string) ($cells['email'] ?? ''),
                    'detail' => $validator->errors()->first() ?: 'validation_error',
                ];
            } else {
                /** @var array{email:string} $valid */
                $valid = $validator->validated();
                $emailLower = mb_strtolower($valid['email']);
                if (isset($chunk['seenInFile'][$emailLower])) {
                    $out = ['kind' => 'skip', 'email' => $valid['email']];
                } elseif (isset($chunk['rosterEmails'][$emailLower])) {
                    $out = ['kind' => 'skip', 'email' => $valid['email']];
                } elseif ($this->workplaceEmployeeUserRepository->activeUserExistsWithEmail($valid['email'])) {
                    $out = ['kind' => 'skip', 'email' => $valid['email']];
                } else {
                    $out = [
                        'kind' => 'insert',
                        'valid' => $valid,
                        'emailLower' => $emailLower,
                    ];
                }
            }
        }

        return $out;
    }

    /**
     * @param array{email:string} $valid
     * @param string $emailLower
     * @param int    $workplaceId
     * @param array{
     *     rosterEmails: array<string, true>,
     *     seenInFile: array<string, true>,
     *     imported: int,
     *     skippedDuplicates: list<string>,
     *     invalidRows: list<array<string, mixed>>
     * } $chunk
     * @return void
     */
    private function insertChunkRowOrSkipOnConflict(
        array $valid,
        string $emailLower,
        int $workplaceId,
        array &$chunk,
    ): void {
        $chunk['seenInFile'][$emailLower] = true;

        try {
            DB::transaction(function () use ($valid, $workplaceId): void {
                $this->adminWorkplaceEmployeeUserService->create([
                    'email' => $valid['email'],
                    'workplace_id' => $workplaceId,
                ]);
            });
        } catch (QueryException $e) {
            unset($chunk['seenInFile'][$emailLower]);
            if ($this->isUniqueConstraintViolation($e)) {
                $chunk['skippedDuplicates'][] = $valid['email'];

                return;
            }

            throw $e;
        }

        $chunk['rosterEmails'][$emailLower] = true;
        $chunk['imported']++;
        $this->maybeLogImportProgress($workplaceId, $chunk['imported']);
    }

    /**
     * @param QueryException $e
     * @return bool
     */
    private function isUniqueConstraintViolation(QueryException $e): bool
    {
        return ($e->errorInfo[0] ?? '') === '23505';
    }

    /**
     * @param int $workplaceId
     * @param int $imported
     * @return void
     */
    private function maybeLogImportProgress(int $workplaceId, int $imported): void
    {
        if ($imported <= 0 || $imported % 500 !== 0) {
            return;
        }

        app('logging')->logInfo(
            msg: 'Workplace employee CSV import progress',
            data: [
                'workplace_id' => $workplaceId,
                'imported_rows' => $imported,
            ],
        );
    }

    /**
     * @param array<string, string> $cells
     * @return bool
     */
    private function isRowCellsAllEmpty(array $cells): bool
    {
        foreach ($cells as $value) {
            if (trim($value) !== '') {
                return false;
            }
        }

        return true;
    }
}
