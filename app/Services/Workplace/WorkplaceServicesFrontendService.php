<?php

declare(strict_types=1);

namespace App\Services\Workplace;

use App\DTO\Workplace\WorkplaceServiceDTO;
use App\Models\User;
use App\Models\WorkplaceService;
use App\Enums\WorkplaceServiceTypeEnum;
use App\Enums\UserTypeEnum;
use App\Enums\UserStatusEnum;
use App\Repositories\WorkplaceServicesRepository;
use App\Support\HtmlContentSanitizer;
use Illuminate\Support\Collection;

/**
 * Class WorkplaceServicesFrontendService
 *
 * Handles fetching workplace-specific services for the "My Services" dropdown in the frontend.
 */
class WorkplaceServicesFrontendService
{
    /**
     * @param WorkplaceServicesRepository   $workplaceServicesRepository
     * @param WorkplaceServicesCsvLinkSupport $csvLinkSupport
     * @param HtmlContentSanitizer            $htmlContentSanitizer
     */
    public function __construct(
        private readonly WorkplaceServicesRepository $workplaceServicesRepository,
        private readonly WorkplaceServicesCsvLinkSupport $csvLinkSupport,
        private readonly HtmlContentSanitizer $htmlContentSanitizer
    ) {
    }

    /**
     * Get services data for the authenticated workplace user.
     *
     * @param  User  $user
     * @return Collection<int, WorkplaceServiceDTO>
     */
    public function getServicesForUser(User $user): Collection
    {
        if (!$this->isWorkplaceUser($user)) {
            return collect();
        }

        $services = $this->workplaceServicesRepository
            ->getByWorkplaceId((int) $user->workplace_id);

        return $services?->map(fn (WorkplaceService $service) => $this->mapToDTO($service)) ?? collect();
    }

    /**
     * Get a specific service by UUID for the user's workplace.
     *
     * @param  User  $user
     * @param  string  $uuid
     * @return WorkplaceServiceDTO|null
     */
    public function getServiceByUuid(User $user, string $uuid): ?WorkplaceServiceDTO
    {
        if (!$this->isWorkplaceUser($user)) {
            return null;
        }

        $service = $this->workplaceServicesRepository
            ->findActiveByUuidForWorkplace((int) $user->workplace_id, $uuid);

        return $service ? $this->mapToDTO($service) : null;
    }

    /**
     * Check if the user is a validated workplace user.
     *
     * @param  User  $user
     * @return bool
     */
    public function isWorkplaceUser(User $user): bool
    {
        return strtolower($user->account_type) === UserTypeEnum::WORKPLACE->value
            && $user->workplace_id !== null
            && $user->status === UserStatusEnum::ACTIVE->value;
    }

    /**
     * Map model to DTO and resolve links.
     *
     * @param  WorkplaceService  $service
     * @return WorkplaceServiceDTO
     */
    private function mapToDTO(WorkplaceService $service): WorkplaceServiceDTO
    {
        $payload = $service->toArray();

        if ($service->service_type === WorkplaceServiceTypeEnum::CSV->value && $service->csv_path) {
            $downloadName = $this->safeCsvDownloadName((string) $service->title);
            $payload['csv_path'] = $this->csvLinkSupport->buildPresignedUrl((string) $service->csv_path, $downloadName);
        }

        if ($service->service_type === WorkplaceServiceTypeEnum::CONTENT->value
            && isset($payload['content_body'])
            && is_string($payload['content_body'])
        ) {
            $payload['content_body'] = $this->htmlContentSanitizer->sanitize($payload['content_body']);
        }

        return WorkplaceServiceDTO::fromArray($payload);
    }

    /**
     * Sanitize title for CSV download name.
     *
     * @param  string  $title
     * @return string
     */
    private function safeCsvDownloadName(string $title): string
    {
        $safe = preg_replace('/[^\p{L}\p{N}\-_]+/u', '-', $title) ?: 'services';

        return sprintf('%s.csv', $safe);
    }
}
