<?php

namespace App\Services;

/**
 * Class BaseLaravelCronLogService
 *
 * Service responsible for logging BaseLaravelCronLog to a file.
 */
class BaseLaravelCronLogService
{
    /**
     * Log 'BaseLaravelCronLog' to the base_laravel_cron_log.log file in storage/logs.
     *
     * @return void
     */
    public function logToFile(): void
    {
        $filePath = storage_path('logs/base_laravel_cron_log.log');
        $message = 'BaseLaravelCronLog' . PHP_EOL;
        try {
            file_put_contents($filePath, $message, FILE_APPEND);
            $msg = 'BaseLaravelCronLog written to storage/logs/base_laravel_cron_log.log';
            app('logging')->logInfo($msg);
        } catch (\Throwable $th) {
            app('logging')->logErr($th);
        }
    }
}
