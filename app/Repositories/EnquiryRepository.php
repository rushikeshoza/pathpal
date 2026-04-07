<?php

namespace App\Repositories;

use App\Models\Enquiry;

/**
 * Class EnquiryRepository
 * Repository class for interacting with the `Enquiry` model.
 * @package App\Repositories
 */
class EnquiryRepository extends BaseRepository
{
    /**
     * Class EnquiryRepository
     * Repository class for interacting with the `Enquiry` model.
     * @package App\Repositories
     */
    public function __construct(Enquiry $model)
    {
        $this->model = $model;
    }
}
