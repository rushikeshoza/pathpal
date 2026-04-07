<?php

declare(strict_types=1);

// app/Contracts/IProfileBioService.php

namespace App\Contracts;

use App\Models\User;
use App\DTO\Profile\ProfileBioDTO;

/**
 * Interface IProfileBioService
 */
interface IProfileBioService
{
    /**
     * @param  User           $user
     * @param  ProfileBioDTO  $dto
     * @return bool
     */
    public function updateBio(User $user, ProfileBioDTO $dto): bool;
}
