<?php declare(strict_types=1);

// app/DTO/Community/ReportUserDTO.php

namespace App\DTO\Community;

/**
 * Immutable data transfer object for a user report.
 *
 * @param int    $reporterUserId  The user submitting the report.
 * @param int    $reportedUserId  The user being reported.
 * @param string $message         The reason supplied by the reporter.
 */
final class ReportUserDTO
{
    /**
     * @param  int     $reporterUserId
     * @param  int     $reportedUserId
     * @param  string  $message
     */
    public function __construct(
        public readonly int $reporterUserId,
        public readonly int $reportedUserId,
        public readonly string $message,
    ) {
    }
}
