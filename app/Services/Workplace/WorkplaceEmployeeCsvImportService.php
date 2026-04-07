<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceEmployeeCsvImportService.php

namespace App\Services\Workplace;

use App\Contracts\WorkplaceEmployeeCsvImportParser;
use App\Contracts\WorkplaceEmployeeCsvImportService as WorkplaceEmployeeCsvImportServiceContract;
use App\DTO\Workplace\WorkplaceEmployeeCsvImportResultDTO;
use App\Jobs\PrepareWorkplaceEmployeeCsvImportJob;
use App\Repositories\WorkplaceRepository;
use App\Support\Workplace\WorkplaceEmployeeCsvImportConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Facade over CSV import collaborators: upload hand-off, reporting, batch prep, and chunk row import.
 */
class WorkplaceEmployeeCsvImportService implements WorkplaceEmployeeCsvImportServiceContract
{
    /**
     * @param WorkplaceRepository                         $workplaceRepository Workplace lookup.
     * @param WorkplaceEmployeeCsvImportParser            $csvParser           Header validation.
     * @param WorkplaceEmployeeCsvImportReportCache       $reportCache         Cache-backed reports.
     * @param WorkplaceEmployeeCsvImportRowImporter       $rowImporter         Per-chunk row processing.
     * @param WorkplaceEmployeeCsvImportBatchOrchestrator $batchOrchestrator   Split + batch dispatch.
     * @param WorkplaceEmployeeCsvImportBatchOutcomeHandler $batchOutcomeHandler Finalize / fail reports.
     */
    public function __construct(
        private readonly WorkplaceRepository $workplaceRepository,
        private readonly WorkplaceEmployeeCsvImportParser $csvParser,
        private readonly WorkplaceEmployeeCsvImportReportCache $reportCache,
        private readonly WorkplaceEmployeeCsvImportRowImporter $rowImporter,
        private readonly WorkplaceEmployeeCsvImportBatchOrchestrator $batchOrchestrator,
        private readonly WorkplaceEmployeeCsvImportBatchOutcomeHandler $batchOutcomeHandler,
    ) {
    }

    /**
     * @param string $workplaceUuid
     * @return array{workplace: array{id:int, uuid:string, name:string}}|null
     */
    public function resolveImportPageContext(string $workplaceUuid): ?array
    {
        $meta = $this->workplaceRepository->getActiveWorkplaceMetaByUuid($workplaceUuid);

        return $meta !== null ? ['workplace' => $meta] : null;
    }

    /**
     * @param UploadedFile $file
     * @param string       $workplaceUuid
     * @param int          $adminUserId
     * @return array{
     *     success: true,
     *     report_uuid: string
     * }|array{
     *     success: false,
     *     error: 'workplace_not_found'|'upload_failed'
     * }
     */
    public function startQueuedImportFromUpload(UploadedFile $file, string $workplaceUuid, int $adminUserId): array
    {
        $meta = $this->workplaceRepository->getActiveWorkplaceMetaByUuid($workplaceUuid);
        if ($meta === null) {
            return ['success' => false, 'error' => 'workplace_not_found'];
        }

        $storedRelative = $this->persistUploadToDisk($file);
        if ($storedRelative === null) {
            return ['success' => false, 'error' => 'upload_failed'];
        }

        $reportUuid = (string) Str::uuid();
        $this->reportCache->putPendingReport($reportUuid, $adminUserId, $meta);

        PrepareWorkplaceEmployeeCsvImportJob::dispatch(
            $storedRelative,
            (int) $meta['id'],
            $adminUserId,
            (string) $meta['name'],
            $reportUuid,
        );

        return ['success' => true, 'report_uuid' => $reportUuid];
    }

    /**
     * @param string $sourceRelativePath
     * @param int    $workplaceId
     * @param int    $adminUserId
     * @param string $workplaceName
     * @param string $reportUuid
     * @return void
     */
    public function prepareStoredCsvAndDispatchChunkBatch(
        string $sourceRelativePath,
        int $workplaceId,
        int $adminUserId,
        string $workplaceName,
        string $reportUuid,
    ): void {
        $this->batchOrchestrator->prepareStoredCsvAndDispatchChunkBatch(
            $sourceRelativePath,
            $workplaceId,
            $adminUserId,
            $workplaceName,
            $reportUuid,
        );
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
        $this->rowImporter->applyImportChunkFile(
            $chunkRelativePath,
            $workplaceId,
            $adminUserId,
            $workplaceName,
            $reportUuid,
        );
    }

    /**
     * @param string $reportUuid
     * @param int    $adminUserId
     * @param int    $workplaceId
     * @param string $workplaceName
     * @param string $sessionRelativeDir
     * @return void
     */
    public function finalizeBatchedCsvImport(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        string $sessionRelativeDir,
    ): void {
        $this->batchOutcomeHandler->finalizeBatchedCsvImport(
            $reportUuid,
            $adminUserId,
            $workplaceId,
            $workplaceName,
            $sessionRelativeDir,
        );
    }

    /**
     * @param string    $reportUuid
     * @param int       $adminUserId
     * @param int       $workplaceId
     * @param string    $workplaceName
     * @param Throwable $e
     * @param string    $sessionRelativeDir
     * @return void
     */
    public function failBatchedCsvImport(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        Throwable $e,
        string $sessionRelativeDir,
    ): void {
        $this->batchOutcomeHandler->failBatchedCsvImport(
            $reportUuid,
            $adminUserId,
            $workplaceId,
            $workplaceName,
            $e,
            $sessionRelativeDir,
        );
    }

    /**
     * @param string    $reportUuid
     * @param int       $adminUserId
     * @param int       $workplaceId
     * @param string    $workplaceName
     * @param Throwable $throwable
     * @return void
     */
    public function recordImportJobPermanentFailure(
        string $reportUuid,
        int $adminUserId,
        int $workplaceId,
        string $workplaceName,
        Throwable $throwable,
    ): void {
        $this->batchOutcomeHandler->recordImportJobPermanentFailure(
            $reportUuid,
            $adminUserId,
            $workplaceId,
            $workplaceName,
            $throwable,
        );
    }

    /**
     * @param string $reportUuid
     * @return WorkplaceEmployeeCsvImportResultDTO|null
     */
    public function getReport(string $reportUuid): ?WorkplaceEmployeeCsvImportResultDTO
    {
        return $this->reportCache->getReport($reportUuid);
    }

    /**
     * @param string $workplaceUuid
     * @return StreamedResponse|RedirectResponse
     */
    public function sampleCsvResponse(string $workplaceUuid): StreamedResponse|RedirectResponse
    {
        $meta = $this->workplaceRepository->getActiveWorkplaceMetaByUuid($workplaceUuid);
        if ($meta === null) {
            return $this->redirectWorkplaceMissing();
        }

        return $this->streamSampleCsvBody();
    }

    /**
     * @param string $absolutePath
     * @return bool
     */
    public function csvFileHasValidImportStructure(string $absolutePath): bool
    {
        return $this->csvParser->hasRequiredColumnHeaders($absolutePath);
    }

    /**
     * @param UploadedFile $file
     * @return string|null Relative path on default disk.
     */
    private function persistUploadToDisk(UploadedFile $file): ?string
    {
        $directory = WorkplaceEmployeeCsvImportConfig::STORAGE_DIRECTORY;
        $name = Str::uuid()->toString() . '.csv';
        $stored = $file->storeAs($directory, $name, ['disk' => 'local']);

        return $stored !== false ? $stored : null;
    }

    /**
     * @return RedirectResponse
     */
    private function redirectWorkplaceMissing(): RedirectResponse
    {
        return redirect()
            ->route('admin.workplaces.index')
            ->with('error', trans('workplace.messages.workplace_not_found'));
    }

    /**
     * @return StreamedResponse
     */
    private function streamSampleCsvBody(): StreamedResponse
    {
        $body = "email\n"
            . "jane.doe@example.com\n"
            . "john.smith@example.com\n";

        return response()->streamDownload(
            static function () use ($body): void {
                echo $body;
            },
            WorkplaceEmployeeCsvImportConfig::SAMPLE_FILENAME,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ],
        );
    }
}
