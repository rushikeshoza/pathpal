<?php declare(strict_types=1);

// app/Services/EmailTemplateService.php

namespace App\Services;

use App\Repositories\EmailTemplateRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Service for predefined system templates (email / in-app).
 */
class EmailTemplateService
{
    /**
     * @var EmailTemplateRepository The repository for email template data
     */
    protected $emailTemplateRepository;

    /**
     * EmailTemplateService constructor.
     *
     * @param EmailTemplateRepository $emailTemplateRepository The repository for email template data.
     */
    public function __construct(EmailTemplateRepository $emailTemplateRepository)
    {
        $this->emailTemplateRepository = $emailTemplateRepository;
    }


     /**
     * Get the query builder for email templates.
     *
     * @return Builder
     */
    public function getEmailQuery(): Builder
    {
        return $this->emailTemplateRepository->query(['*']);
    }

    /**
     * Admin listing: active (non-deleted) predefined templates, stable sort.
     */
    public function getPredefinedTemplatesListingQuery(): Builder
    {
        return $this->getEmailQuery()->orderBy('email_type');
    }

    /**
     * @param array<string, mixed> $emailData
     */
    public function updateEmail(string $emailUuid, array $emailData): bool
    {
        return $this->emailTemplateRepository->updateByUuid($emailUuid, $emailData);
    }

    /**
     * @return Model|null
     */
    public function findByEmailUuid(string $emailUuid): ?Model
    {
        return $this->emailTemplateRepository->findByUuid($emailUuid, ['*']);
    }

    /**
     * Find an email template by its type.
     *
     * @param string $emailType The type of the email template.
     *
     * @return Model|null The email template model or null if not found.
     */
    public function findByEmailType(string $emailType): ?Model
    {
        return $this->getEmailQuery()->where('email_type', $emailType)->first();
    }
}
