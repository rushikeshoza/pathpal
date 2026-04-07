<?php

declare(strict_types=1);

// app/Contracts/AdminUserRepositoryContract.php

namespace App\Contracts;

/**
 * Read-only admin user lookups for notifications and system use.
 */
interface AdminUserRepositoryContract
{
    /**
     * @param int $id
     * @return string|null
     */
    public function findEmailAddressById(int $id): ?string;
}
