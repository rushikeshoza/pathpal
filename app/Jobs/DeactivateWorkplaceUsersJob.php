<?php declare(strict_types=1);

namespace App\Jobs;

use App\Repositories\WorkplaceRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class DeactivateWorkplaceUsersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    /**
     * @param int $workplaceId
     * @param int $deletedBy
     * @param string $deletedAt
     */
    public function __construct(
        public readonly int $workplaceId,
        public readonly int $deletedBy,
        public readonly string $deletedAt
    ) {
    }

    /**
     * Execute the job.
     *
     * @param WorkplaceRepository $workplaceRepository
     * @return void
     */
    public function handle(WorkplaceRepository $workplaceRepository): void
    {
        try {
            $result = $workplaceRepository->workplaceUserDelete($this->workplaceId);

            app('logging')->logInfo(
                sprintf(
                    'Workplace post-delete cleanup: workplace_id=%d deleted_by=%d '
                    . 'deleted_at=%s updated_users=%d soft_deleted_employees=%d',
                    $this->workplaceId,
                    $this->deletedBy,
                    $this->deletedAt,
                    (int) $result['updated_users'],
                    (int) $result['soft_deleted_employees']
                )
            );
        } catch (Throwable $th) {
            app('logging')->logErr($th);
            throw $th;
        }
    }
}

