<?php declare(strict_types=1);

// app/Contracts/IAdminUserBlockRepository.php

namespace App\Contracts;

use App\Models\UserBlock;
use Illuminate\Database\Eloquent\Builder;

interface IAdminUserBlockRepository
{
    /**
     * Base query for admin blocked-user listing.
     *
     * @return Builder<UserBlock>
     */
    public function getBlocksQuery(): Builder;

    /**
     * Find a block by UUID for admin view.
     *
     * @param string $uuid
     * @return UserBlock|null
     */
    public function findBlockByUuid(string $uuid): ?UserBlock;
}

