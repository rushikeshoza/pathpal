<?php declare(strict_types=1);

// app/Contracts/IAdminUserBlockService.php

namespace App\Contracts;

use App\Models\UserBlock;
use Illuminate\Database\Eloquent\Builder;

interface IAdminUserBlockService
{
    /**
     * Query for blocked users listing (admin).
     *
     * @return Builder<UserBlock>
     */
    public function getBlocksQuery(): Builder;

    /**
     * Get a single block by UUID (admin).
     *
     * @param string $uuid
     * @return UserBlock|null
     */
    public function findBlockByUuid(string $uuid): ?UserBlock;
}

