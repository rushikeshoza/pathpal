<?php

declare(strict_types=1);

// app/Repositories/WorkplaceEmployee/WorkplaceEmployeeRosterQueryRepository.php

namespace App\Repositories\WorkplaceEmployee;

use App\Models\WorkplaceEmployee;
use Illuminate\Database\Eloquent\Builder;

/**
 * Read-only queries for workplace employee rosters.
 */
final class WorkplaceEmployeeRosterQueryRepository
{
    private const SQL_EMAIL_EQUALS_CI = 'LOWER(email) = LOWER(?)';

    /**
     * @param WorkplaceEmployee $model
     */
    public function __construct(private readonly WorkplaceEmployee $model)
    {
    }

    /**
     * @param int $workplaceId
     * @param string $email
     */
    public function isEmployeeEmailValid(int $workplaceId, string $email): bool
    {
        return $this->model->newQuery()
            ->where('workplace_id', $workplaceId)
            ->whereRaw(self::SQL_EMAIL_EQUALS_CI, [$email])
            ->exists();
    }

    /**
     * @param int $workplaceId
     * @return Builder
     */
    public function getAdminListingQueryForWorkplace(int $workplaceId): Builder
    {
        $table = $this->model->getTable();

        return $this->model->newQuery()
            ->where($table . '.workplace_id', $workplaceId)
            ->with([
                'workplace' => static function ($query): void {
                    $query->select([
                        'id',
                        'name',
                        'subscription_plan',
                        'subscription_start',
                        'subscription_end',
                    ]);
                },
                'user' => static function ($query): void {
                    $query->select(['id', 'first_name', 'last_name', 'email']);
                },
                'userByEmail' => static function ($query): void {
                    $query->select(['id', 'first_name', 'last_name', 'email'])
                        ->whereNull('users.deleted_at');
                },
            ])
            ->withExists([
                'userByEmail' => static function (Builder $query): void {
                    $query->whereNull('users.deleted_at');
                },
            ])
            ->orderByDesc($table . '.created_at');
    }

    /**
     * @param int $workplaceId
     */
    public function countActiveForWorkplace(int $workplaceId): int
    {
        return (int) $this->model->newQuery()
            ->where('workplace_id', $workplaceId)
            ->count();
    }

    /**
     * @return array<string, true>
     */
    public function existingActiveEmailLowercaseMap(int $workplaceId): array
    {
        $emails = $this->model->newQuery()
            ->where('workplace_id', $workplaceId)
            ->whereNull('deleted_at')
            ->pluck('email');

        $map = [];
        foreach ($emails as $email) {
            $key = mb_strtolower(trim((string) $email));
            if ($key !== '') {
                $map[$key] = true;
            }
        }

        return $map;
    }

    /**
     * @return array{id:int, workplace_id:int, email:string, user_id:int|null}|null
     */
    public function findActiveRosterPayloadByUuid(string $rosterUuid): ?array
    {
        /** @var WorkplaceEmployee|null $row */
        $row = $this->model->newQuery()
            ->select(['id', 'workplace_id', 'email', 'user_id'])
            ->where('uuid', $rosterUuid)
            ->whereNull('deleted_at')
            ->first();

        if ($row === null) {
            return null;
        }

        return [
            'id' => (int) $row->id,
            'workplace_id' => (int) $row->workplace_id,
            'email' => (string) $row->email,
            'user_id' => $row->user_id !== null ? (int) $row->user_id : null,
        ];
    }

    /**
     * @param int $workplaceId
     * @param string $email
     * @param int $excludeRosterId
     */
    public function existsConflictingActiveRosterOnWorkplace(
        int $workplaceId,
        string $email,
        int $excludeRosterId,
    ): bool {
        return $this->model->newQuery()
            ->where('workplace_id', $workplaceId)
            ->where('id', '!=', $excludeRosterId)
            ->whereNull('deleted_at')
            ->whereRaw(self::SQL_EMAIL_EQUALS_CI, [$email])
            ->exists();
    }
}

