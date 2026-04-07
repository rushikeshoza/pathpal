<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceEmployeeCsvImportCompletionNotifierService.php

namespace App\Services\Workplace;

use App\Contracts\AdminUserRepositoryContract;
use App\Contracts\WorkplaceEmployeeCsvImportCompletionNotifier;
use App\DTO\Notification\EmailDTO;
use App\DTO\Workplace\WorkplaceEmployeeCsvImportResultDTO;
use App\Services\EmailTemplateService;
use App\Services\Notification\EmailNotificationDispatchService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

/**
 * Sends admin email when workplace employee CSV import finishes, using {@see EmailTemplateSeeder} /
 * {@see EmailTemplateService} like workshop booking and forgot-password flows.
 */
class WorkplaceEmployeeCsvImportCompletionNotifierService implements WorkplaceEmployeeCsvImportCompletionNotifier
{
    private const EMAIL_TYPE = 'admin_workplace_employee_import_completed';

    public function __construct(
        private readonly AdminUserRepositoryContract $adminUserRepository,
        private readonly EmailTemplateService $emailTemplateService,
        private readonly EmailNotificationDispatchService $emailNotificationDispatchService,
    ) {
    }

    /**
     * @param WorkplaceEmployeeCsvImportResultDTO $report
     * @return void
     */
    public function notifyImportCompleted(WorkplaceEmployeeCsvImportResultDTO $report): void
    {
        if ($report->status !== 'completed') {
            return;
        }

        $to = $this->adminUserRepository->findEmailAddressById($report->adminUserId);
        if ($to === null || $to === '') {
            app('logging')->logInfo(
                msg: 'Workplace CSV import completed: skip email (admin email missing)',
                data: ['admin_user_id' => $report->adminUserId],
            );

            return;
        }

        $template = $this->emailTemplateService->findByEmailType(self::EMAIL_TYPE);
        if ($template === null) {
            app('logging')->logInfo(
                msg: 'Workplace CSV import completed: skip email (template missing)',
                data: ['email_type' => self::EMAIL_TYPE],
            );

            return;
        }

        $totalRecords = $this->resolveTotalRecords($report);
        $failedCount = count($report->invalidRows);
        $duplicateCount = count($report->skippedDuplicateEmails);
        $workplaceDisplay = $this->resolveWorkplaceDisplayName($report);
        $bodyPlaceholders = $this->buildBodyPlaceholders(
            $report,
            $totalRecords,
            $failedCount,
            $duplicateCount,
            $workplaceDisplay,
        );

        $bodyHtml = strtr($template->body, $bodyPlaceholders);
        $content = View::make('frontend.emails.front-email-body', [
            'content' => $bodyHtml,
        ])->render();

        $emailDTO = new EmailDTO(
            [$to],
            strtr((string) $template->subject, $this->buildSubjectPlaceholders($workplaceDisplay)),
            $content,
            null,
            null,
            ['attachments' => $this->buildAttachments($report)],
        );

        $this->emailNotificationDispatchService->send($emailDTO);
    }

    /**
     * @param WorkplaceEmployeeCsvImportResultDTO $report
     * @return string Trimmed workplace name with the first character uppercased (UTF-8 safe via {@see Str::ucfirst}).
     */
    private function resolveWorkplaceDisplayName(WorkplaceEmployeeCsvImportResultDTO $report): string
    {
        return Str::ucfirst(trim($report->workplaceName));
    }

    /**
     * @param string $workplaceDisplay Plain-text workplace name for the subject line
     * @return array<string, string>
     */
    private function buildSubjectPlaceholders(string $workplaceDisplay): array
    {
        return [
            '{{workplace_name}}' => $workplaceDisplay,
        ];
    }

    /**
     * @param WorkplaceEmployeeCsvImportResultDTO $report
     * @param int                                 $totalRecords
     * @param int                                 $failedCount
     * @param int                                 $duplicateCount
     * @param string                              $workplaceDisplay Same as subject; HTML-escaped for the body
     * @return array<string, string>
     */
    private function buildBodyPlaceholders(
        WorkplaceEmployeeCsvImportResultDTO $report,
        int $totalRecords,
        int $failedCount,
        int $duplicateCount,
        string $workplaceDisplay,
    ): array {
        $attachmentsNote = ($failedCount > 0 || $duplicateCount > 0)
            ? '<span style="font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 15px; '
            . 'line-height: 24px; color: #2f3239;">If there were any failed or duplicate records, '
            . 'CSV attachments are included for review.</span>'
            : '';

        return [
            '{{workplace_name}}' => htmlspecialchars($workplaceDisplay, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            '{{total_records}}' => (string) $totalRecords,
            '{{success_count}}' => (string) $report->importedCount,
            '{{failed_count}}' => (string) $failedCount,
            '{{attachments_note}}' => $attachmentsNote,
        ];
    }

    /**
     * @param WorkplaceEmployeeCsvImportResultDTO $report
     * @return int
     */
    private function resolveTotalRecords(WorkplaceEmployeeCsvImportResultDTO $report): int
    {
        if ($report->sourceDataRowCount > 0) {
            return $report->sourceDataRowCount;
        }

        return $report->importedCount + count($report->skippedDuplicateEmails) + count($report->invalidRows);
    }

    /**
     * @param WorkplaceEmployeeCsvImportResultDTO $report
     * @return list<array{data: string, name: string, mime: string}>
     */
    private function buildAttachments(WorkplaceEmployeeCsvImportResultDTO $report): array
    {
        $attachments = [];
        if ($report->invalidRows !== []) {
            $attachments[] = $this->csvAttachment(
                $this->buildInvalidRowsCsv($report->invalidRows),
                'import-failed-rows.csv',
            );
        }

        if ($report->skippedDuplicateEmails !== []) {
            $attachments[] = $this->csvAttachment(
                $this->buildDuplicateEmailsCsv($report->skippedDuplicateEmails),
                'import-duplicate-emails.csv',
            );
        }

        return $attachments;
    }

    /**
     * @param string $csvContent
     * @param string $filename
     * @return array{data: string, name: string, mime: string}
     */
    private function csvAttachment(string $csvContent, string $filename): array
    {
        return [
            'data' => $csvContent,
            'name' => $filename,
            'mime' => 'text/csv; charset=UTF-8',
        ];
    }

    /**
     * @param array<int, array{line:int, value:string, reason:string, detail?:string}> $invalidRows
     * @return string
     */
    private function buildInvalidRowsCsv(array $invalidRows): string
    {
        $handle = fopen('php://temp', 'r+');
        if ($handle === false) {
            return '';
        }

        fputcsv($handle, ['line', 'email_or_value', 'reason', 'detail']);
        foreach ($invalidRows as $row) {
            fputcsv($handle, [
                (string) ($row['line'] ?? 0),
                (string) ($row['value'] ?? ''),
                (string) ($row['reason'] ?? ''),
                (string) ($row['detail'] ?? ''),
            ]);
        }

        rewind($handle);
        $content = (string) stream_get_contents($handle);
        fclose($handle);

        return $content;
    }

    /**
     * @param array<int, string> $emails
     * @return string
     */
    private function buildDuplicateEmailsCsv(array $emails): string
    {
        $handle = fopen('php://temp', 'r+');
        if ($handle === false) {
            return '';
        }

        fputcsv($handle, ['email']);
        foreach ($emails as $email) {
            fputcsv($handle, [$email]);
        }

        rewind($handle);
        $content = (string) stream_get_contents($handle);
        fclose($handle);

        return $content;
    }
}
