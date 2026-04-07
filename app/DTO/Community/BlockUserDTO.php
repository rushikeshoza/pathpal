<?php declare(strict_types=1);

// app/DTO/Community/BlockUserDTO.php

namespace App\DTO\Community;

/**
 * Immutable data transfer object for a block action.
 *
 * @param int $blockerId  The user initiating the block.
 * @param int $blockedId  The user being blocked.
 */
final class BlockUserDTO
{
    /**
     * @param  int  $blockerId
     * @param  int  $blockedId
     */
    public function __construct(
        public readonly int $blockerId,
        public readonly int $blockedId,
    ) {
    }
}
