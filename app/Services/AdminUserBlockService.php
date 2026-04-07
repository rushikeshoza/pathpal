<?php declare(strict_types=1);

// app/Services/AdminUserBlockService.php

namespace App\Services;

use App\Contracts\IAdminUserBlockRepository;
use App\Contracts\IAdminUserBlockService;
use App\Models\UserBlock;
use Illuminate\Database\Eloquent\Builder;

final class AdminUserBlockService implements IAdminUserBlockService
{
    public function __construct(private readonly IAdminUserBlockRepository $repository)
    {
    }

    /**
     * @return Builder<UserBlock>
     */
    public function getBlocksQuery(): Builder
    {
        return $this->repository->getBlocksQuery();
    }

    public function findBlockByUuid(string $uuid): ?UserBlock
    {
        return $this->repository->findBlockByUuid($uuid);
    }
}

