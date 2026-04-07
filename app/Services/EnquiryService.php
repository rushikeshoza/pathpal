<?php

namespace App\Services;

use App\Repositories\EnquiryRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class EnquiryService
 * Service class for managing enquiries.
 * @package App\Services
 */
class EnquiryService
{
    /**
     * @var EnquiryRepository The repository for interacting with enquiry data.
     */
    protected $enquiryRepository;

    /**
     * EnquiryService constructor.
     * @param EnquiryRepository $enquiryRepository The repository for interacting with enquiry data.
     */
    public function __construct(EnquiryRepository $enquiryRepository)
    {
        $this->enquiryRepository = $enquiryRepository;
    }

    /**
     * Get the query builder for enquiry.
     * @return Builder
     */
    public function getEnquiriesQuery(): Builder
    {
        return $this->enquiryRepository->query();
    }

    /**
     * Delete an admin user by UUID.
     * @param string $enquiryUuid The UUID of the enquiry to be deleted.
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteEnquiry(string $enquiryUuid): bool
    {
        return $this->enquiryRepository->deleteByUuid($enquiryUuid);
    }

    /**
     * Find an enquiry by their UUID.
     * @param string $enquiryUuid The UUID of the enquiry.
     * @return Model|null The enquiry model or null if not found.
     */
    public function findByEnquiryUuid(string $enquiryUuid): ?Model
    {
        return $this->enquiryRepository->findByUuid($enquiryUuid);
    }

    /**
     * Update an existing enquiry.
     * @param string $enquiryUuid The UUID of the enquiry.
     * @param array $enquiryRequest The request object of enquiry.
     * @return boolean true if the update is successful; false otherwise.
     */
    public function updateEnquiry(string $enquiryUuid, array $enquiryRequest): bool
    {
        return $this->enquiryRepository->updateByUuid($enquiryUuid, $enquiryRequest);
    }
}
