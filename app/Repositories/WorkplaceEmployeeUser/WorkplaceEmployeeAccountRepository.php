<?php

declare(strict_types=1);

// app/Repositories/WorkplaceEmployeeUser/WorkplaceEmployeeAccountRepository.php

namespace App\Repositories\WorkplaceEmployeeUser;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Workplace account user operations (users table).
 */
final class WorkplaceEmployeeAccountRepository
{
    private const ACCOUNT_TYPE = 'WORKPLACE';

    public function __construct(private readonly User $model)
    {
    }

    public function findMetaByUuid(string $userUuid): ?array
    {
        $row = $this->model->newQuery()
            ->select([
                'id',
                'uuid',
                'first_name',
                'last_name',
                'email',
                'status',
                'workplace_id',
            ])
            ->where('uuid', $userUuid)
            ->where('account_type', self::ACCOUNT_TYPE)
            ->whereNull('deleted_at')
            ->first();

        return $row ? $row->toArray() : null;
    }

    public function createEmployeeUser(array $payload): array
    {
        $payload['account_type'] = self::ACCOUNT_TYPE;

        /** @var User $user */
        $user = $this->model->newQuery()->create($payload);

        return [
            'id' => (int) $user->id,
            'uuid' => (string) $user->uuid,
        ];
    }

    public function activeUserExistsWithEmail(string $email): bool
    {
        return $this->model->newQuery()
            ->whereNull('deleted_at')
            ->whereRaw('LOWER(email) = LOWER(?)', [trim($email)])
            ->exists();
    }

    public function updateEmployeeUser(string $userUuid, array $payload): bool
    {
        return $this->model->newQuery()
            ->where('uuid', $userUuid)
            ->where('account_type', self::ACCOUNT_TYPE)
            ->whereNull('deleted_at')
            ->update($payload) > 0;
    }

    public function deleteEmployeeUser(string $userUuid): bool
    {
        /** @var User|null $user */
        $user = $this->model->newQuery()
            ->where('uuid', $userUuid)
            ->where('account_type', self::ACCOUNT_TYPE)
            ->whereNull('deleted_at')
            ->first();

        return $user ? (bool) $user->delete() : false;
    }

    public function updateStatus(string $userUuid, string $status): bool
    {
        return $this->model->newQuery()
            ->where('uuid', $userUuid)
            ->where('account_type', self::ACCOUNT_TYPE)
            ->update(['status' => $status]) > 0;
    }

    public function invalidateUserSessions(int $userId): int
    {
        if (config('session.driver') !== 'database') {
            return 0;
        }

        return (int) DB::table('sessions')->where('user_id', $userId)->delete();
    }

    public function revokeUserTokens(int $userId): int
    {
        if (!Schema::hasTable('personal_access_tokens')) {
            return 0;
        }

        return (int) DB::table('personal_access_tokens')->where('tokenable_type', User::class)
            ->where('tokenable_id', $userId)
            ->delete();
    }

    public function updateWorkplaceIdForWorkplaceAccountUser(int $userId, int $workplaceId): bool
    {
        return $this->model->newQuery()
            ->whereKey($userId)
            ->where('account_type', self::ACCOUNT_TYPE)
            ->whereNull('deleted_at')
            ->update(['workplace_id' => $workplaceId]) > 0;
    }

    public function findWorkplaceAccountUserIdByWorkplaceIdAndEmail(int $workplaceId, string $email): ?int
    {
        /** @var User|null $user */
        $user = $this->model->newQuery()
            ->select(['id'])
            ->where('account_type', self::ACCOUNT_TYPE)
            ->whereNull('deleted_at')
            ->where('workplace_id', $workplaceId)
            ->whereRaw('LOWER(TRIM(email)) = LOWER(TRIM(?))', [trim($email)])
            ->first();

        return $user?->id !== null ? (int) $user->id : null;
    }

    public function updateEmailForWorkplaceAccountUser(int $userId, string $email): bool
    {
        return $this->model->newQuery()
            ->whereKey($userId)
            ->where('account_type', self::ACCOUNT_TYPE)
            ->whereNull('deleted_at')
            ->update(['email' => $email]) > 0;
    }

    public function findActiveWorkplaceAccountUserById(int $userId): ?User
    {
        /** @var User|null $user */
        return $this->model->newQuery()
            ->whereKey($userId)
            ->where('account_type', self::ACCOUNT_TYPE)
            ->whereNull('deleted_at')
            ->first();
    }

    public function updateStatusForWorkplaceAccountUserById(int $userId, string $status): bool
    {
        return $this->model->newQuery()
            ->whereKey($userId)
            ->where('account_type', self::ACCOUNT_TYPE)
            ->whereNull('deleted_at')
            ->update(['status' => $status]) > 0;
    }
}

