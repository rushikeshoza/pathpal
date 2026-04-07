<?php declare(strict_types=1);

// app/Repositories/EmailTemplateRepository.php

namespace App\Repositories;

use App\Models\EmailTemplate;

/**
 * Repository for {@see EmailTemplate} records.
 */
class EmailTemplateRepository extends BaseRepository
{
    /**
     * @param EmailTemplate $model
     */
    public function __construct(EmailTemplate $model)
    {
        $this->model = $model;
    }
}
