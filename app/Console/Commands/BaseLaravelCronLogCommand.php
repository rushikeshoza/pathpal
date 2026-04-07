<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BaseLaravelCronLogService;

/**
 * Class BaseLaravelCronLogCommand
 *
 * Artisan command to log BaseLaravelCronLogCommand to a file.
 */
class BaseLaravelCronLogCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'base:laravel-cron-log';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Logs BaseLaravelCronLog to a file.';

    /**
     * The BaseLaravelCronLogService instance.
     *
     * @var BaseLaravelCronLogService
     */
    protected BaseLaravelCronLogService $baseLaravelCronLogService;

    /**
     * Create a new command instance.
     *
     * @param BaseLaravelCronLogService $baseLaravelCronLogService The service responsible for
     * logging BaseLaravelCronLog.
     */
    public function __construct(BaseLaravelCronLogService $baseLaravelCronLogService)
    {
        $this->baseLaravelCronLogService = $baseLaravelCronLogService;
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int Exit code
     */
    public function handle(): int
    {
        try {
            $this->baseLaravelCronLogService->logToFile();
            $msg = 'BaseLaravelCronLog written to storage/logs/base_laravel_cron_log.log';
            app('logging')->logInfo($msg);
            return self::SUCCESS;
        } catch (\Throwable $th) {
            app('logging')->logErr($th);
            return self::FAILURE;
        }
    }
}
