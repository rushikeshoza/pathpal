<?php

declare(strict_types=1);

// app/Repositories/WorkplaceEmployee/WorkplaceEmployeeRosterWriteRepository.php

namespace App\Repositories\WorkplaceEmployee;

use App\Models\WorkplaceEmployee;
use App\Support\EmailDeletedAddressBuilder;
use Illuminate\Support\Str;

/**
 * Write operations for workplace employee rosters.
 */
final class WorkplaceEmployeeRosterWriteRepository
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
    public function createActiveIfMissing(int $workplaceId, string $email): void
    {
        $this->model->newQuery()->firstOrCreate(
            [
                'workplace_id' => $workplaceId,
                'email' => $email,
            ],
            [
                'uuid' => (string) Str::uuid(),
            ],
        );
    }

    /**
     * @param int $workplaceId
     * @param string $email
     */
    public function createActiveIfMissingAndReturnUuid(int $workplaceId, string $email): string
    {
        /** @var WorkplaceEmployee $row */
        $row = $this->model->newQuery()->firstOrCreate(
            [
                'workplace_id' => $workplaceId,
                'email' => $email,
            ],
            [
                'uuid' => (string) Str::uuid(),
            ],
        );

        return (string) $row->uuid;
    }

    /**
     * @param int $rosterId
     * @param string $email
     */
    public function updateActiveRosterEmail(int $rosterId, string $email): bool
    {
        return $this->model->newQuery()
            ->whereKey($rosterId)
            ->whereNull('deleted_at')
            ->update(['email' => $email]) > 0;
    }

    /**
     * @param int $rosterId
     */
    public function softDeleteActiveRosterById(int $rosterId): bool
    {
        /** @var WorkplaceEmployee|null $row */
        $row = $this->model->newQuery()
            ->select(['id', 'workplace_id', 'email'])
            ->whereKey($rosterId)
            ->whereNull('deleted_at')
            ->first();

        if ($row === null) {
            return false;
        }

        $deletedEmail = $this->deletedRosterEmail(
            (int) $row->workplace_id,
            (string) $row->email,
            (int) $row->id,
        );

        return $this->model->newQuery()
            ->whereKey((int) $row->id)
            ->whereNull('deleted_at')
            ->update([
                'email' => $deletedEmail,
                'deleted_at' => now(),
            ]) > 0;
    }

    /**
     * @param int $workplaceId
     * @param string $email
     */
    public function deactivateActiveByWorkplaceIdAndEmail(int $workplaceId, string $email): void
    {
        $rows = $this->model->newQuery()
            ->select(['id', 'email'])
            ->where('workplace_id', $workplaceId)
            ->whereRaw(self::SQL_EMAIL_EQUALS_CI, [$email])
            ->whereNull('deleted_at')
            ->get();

        foreach ($rows as $row) {
            $deletedEmail = $this->deletedRosterEmail(
                $workplaceId,
                (string) $row->email,
                (int) $row->id,
            );

            $this->model->newQuery()
                ->whereKey((int) $row->id)
                ->whereNull('deleted_at')
                ->update([
                    'email' => $deletedEmail,
                    'deleted_at' => now(),
                ]);
        }
    }

    /**
     * @param int $workplaceId
     * @param string $email
     * @param int $userId
     */
    public function linkActiveRosterEmailToUser(int $workplaceId, string $email, int $userId): void
    {
        $this->model->newQuery()
            ->where('workplace_id', $workplaceId)
            ->whereNull('deleted_at')
            ->whereRaw(self::SQL_EMAIL_EQUALS_CI, [$email])
            ->update(['user_id' => $userId]);
    }

    /**
     * @param int $rosterId
     * @param int $newWorkplaceId
     */
    public function updateActiveRosterWorkplaceId(int $rosterId, int $newWorkplaceId): bool
    {
        return $this->model->newQuery()
            ->whereKey($rosterId)
            ->whereNull('deleted_at')
            ->update(['workplace_id' => $newWorkplaceId]) > 0;
    }

    private function deletedRosterEmail(int $workplaceId, string $email, int $excludeRosterId): string
    {
        return EmailDeletedAddressBuilder::build($email, function (string $candidate) use (
            $workplaceId,
            $excludeRosterId,
        ): bool {
            return $this->activeRosterEmailExists($workplaceId, $candidate, $excludeRosterId);
        });
    }

    private function activeRosterEmailExists(int $workplaceId, string $email, int $excludeRosterId): bool
    {
        return $this->model->newQuery()
            ->where('workplace_id', $workplaceId)
            ->where('id', '!=', $excludeRosterId)
            ->whereNull('deleted_at')
            ->whereRaw(self::SQL_EMAIL_EQUALS_CI, [$email])
            ->exists();
    }
}

