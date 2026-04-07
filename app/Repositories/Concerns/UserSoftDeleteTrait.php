<?php declare(strict_types=1);

namespace App\Repositories\Concerns;

use App\Enums\UserStatusEnum;
use App\Models\User;
use App\Support\EmailDeletedAddressBuilder;
use Illuminate\Database\ConnectionInterface;

trait UserSoftDeleteTrait
{
    /**
     * Soft-delete the user after making their email reusable.
     *
     * - Sets status INACTIVE
     * - Prefixes email with `del+` (ensuring uniqueness across all users, including trashed)
     * - Soft-deletes the user
     *
     * @param User        $user
     * @return bool
     */
    protected function softDeleteWithEmailPrefix(User $user): bool
    {
        /** @var ConnectionInterface $connection */
        $connection = $user->getConnection();

        $deleted = false;
        $connection->transaction(function () use ($user, &$deleted): void {
            $user->status = UserStatusEnum::INACTIVE->value;

            $user->email = $this->deletedEmail($user->email);
            $user->save();

            $deleted = $user->trashed() ? true : (bool) $user->delete();
        });

        return $deleted;
    }

    /**
     * @param string $email
     * @return string
     */
    protected function deletedEmail(string $email): string
    {
        return EmailDeletedAddressBuilder::build($email, function (string $candidate): bool {
            return $this->userEmailExists($candidate);
        });
    }

    /**
     * @param string $email
     * @return bool
     */
    protected function userEmailExists(string $email): bool
    {
        return User::withTrashed()->where('email', $email)->exists();
    }
}

