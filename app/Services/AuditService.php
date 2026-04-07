<?php

namespace App\Services;

use App\Repositories\AuditRepository;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class AuditService
 * Service class for managing Listig operations of Audit
 * @package App\Repositories
 */
class AuditService
{
    /**
     * @var AuditRepository Repository for interacting with the Audits.
     */
    protected $auditRepository;

    /**
     * AuditService constructor.
     * @param AuditRepository $auditRepository
     * The repository for interacting with Audits data.
     */
    public function __construct(AuditRepository $auditRepository)
    {
        $this->auditRepository = $auditRepository;
    }

    /**
     * Get the query builder for Audits.
     * @return Builder
     */
    public function getAuditsQuery(): Builder
    {
        return $this->auditRepository->query();
    }
}
