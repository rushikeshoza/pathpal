<?php

declare(strict_types=1);
// app/Contracts/IProfileService.php

namespace App\Contracts;

use App\DTO\Profile\AccountInfoDTO;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface IProfileService
 */
interface IProfileService
{
    /**
     * @param  User  $user
     * @return AccountInfoDTO
     */
    public function getAccountInfo(User $user): AccountInfoDTO;

    /**
     * @param  User  $user
     * @param  bool  $isAnonymous
     * @return bool
     */
    public function toggleAnonymity(User $user, bool $isAnonymous): bool;

    /**
     * @param  User    $user
     * @param  string  $newEmail
     * @return bool
     */
    public function initiateEmailUpdate(User $user, string $newEmail): bool;

    /**
     * @param  User    $user
     * @param  string  $mobileNumber
     * @param  string  $countryCode
     * @return bool
     */
    public function updatePhone(User $user, string $mobileNumber, string $countryCode): bool;

    /**
     * @param  User  $user
     * @return LengthAwarePaginator
     */
    public function getBlockedUsers(User $user): LengthAwarePaginator;

    /**
     * @param  User  $user
     * @param  int   $blockedUserId
     * @return bool
     */
    public function unblockUser(User $user, int $blockedUserId): bool;

    /**
     * Apply pending email from the user record after token verification.
     *
     * @param  User $user
     * @return bool
     */
    public function completeEmailUpdate(User $user): bool;
}
