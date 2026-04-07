<?php declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;

/**
 * Interface WorkplaceServiceInterface
 *
 * @package App\Contracts
 */
interface WorkplaceServiceInterface
{
    /**
     * Get all active workplaces.
     *
     * @return Collection
     */
    public function getAllActiveWorkplaces(): Collection;

    /**
     * Check if an employee email is valid for a workplace.
     *
     * @param int    $workplaceId
     * @param string $email
     * @return bool
     */
    public function isEmployeeEmailValid(int $workplaceId, string $email): bool;
}
