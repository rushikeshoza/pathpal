<?php declare(strict_types=1);

// app/Repositories/AdminUserBlockRepository.php

namespace App\Repositories;

use App\Contracts\IAdminUserBlockRepository;
use App\Models\UserBlock;
use Illuminate\Database\Eloquent\Builder;

final class AdminUserBlockRepository extends BaseRepository implements IAdminUserBlockRepository
{
    public function __construct(UserBlock $model)
    {
        parent::__construct($model);
    }

    /**
     * @return Builder<UserBlock>
     */
    public function getBlocksQuery(): Builder
    {
        /** @var Builder<UserBlock> */
        return $this->query(['user_blocks.*'], ['blocker', 'blockedUser']);
    }

    public function findBlockByUuid(string $uuid): ?UserBlock
    {
        /** @var UserBlock|null */
        return $this->query(['user_blocks.*'], ['blocker', 'blockedUser'])
            ->where('uuid', $uuid)
            ->first();
    }
}

