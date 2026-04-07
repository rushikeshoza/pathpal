<?php declare(strict_types=1);

namespace App\Services\Workplace;

use App\Contracts\WorkplaceServiceInterface;
use App\Repositories\WorkplaceRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class WorkplaceService
 *
 * Service class for managing workplaces.
 *
 * @package App\Services\Workplace
 */
class WorkplaceService implements WorkplaceServiceInterface
{
    /**
     * @var WorkplaceRepository The repository for interacting with workplace data.
     */
    protected WorkplaceRepository $workplaceRepository;

    /**
     * WorkplaceService constructor.
     *
     * @param WorkplaceRepository $workplaceRepository The repository for interacting with workplace data.
     */
    public function __construct(WorkplaceRepository $workplaceRepository)
    {
        $this->workplaceRepository = $workplaceRepository;
    }

    /**
     * Get all active workplaces.
     *
     * @return Collection
     */
    public function getAllActiveWorkplaces(): Collection
    {
        return $this->workplaceRepository->getAllActiveWorkplaces();
    }

    /**
     * Check if an employee email is valid for a workplace.
     *
     * @param int    $workplaceId
     * @param string $email
     * @return bool
     */
    public function isEmployeeEmailValid(int $workplaceId, string $email): bool
    {
        return $this->workplaceRepository->isEmployeeEmailValid($workplaceId, $email);
    }
}
