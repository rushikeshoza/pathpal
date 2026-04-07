<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule The application's scheduler instance.
     *
     * @return void
     */
    protected function schedule(Schedule $schedule): void
    {
        $scheduleConfig = config('laravel_cron_log.schedule', 'everyTenSeconds');

        if (str_starts_with($scheduleConfig, 'at:')) {
            $time = substr($scheduleConfig, 3);
            $schedule->command('base:laravel-cron-log')->dailyAt($time);
            return;
        }

        if (str_starts_with($scheduleConfig, 'twiceDaily:')) {
            $times = explode(',', substr($scheduleConfig, 11));
            if (count($times) === 2) {
                $schedule->command('base:laravel-cron-log')->twiceDaily((int)$times[0], (int)$times[1]);
            } else {
                $schedule->command('base:laravel-cron-log')->everyTenSeconds();
            }
            return;
        }

        match ($scheduleConfig) {
            'daily' => $schedule->command('base:laravel-cron-log')->daily(),
            'monthly' => $schedule->command('base:laravel-cron-log')->monthly(),
            'everyTenSeconds' => $schedule->command('base:laravel-cron-log')->everyTenSeconds(),
            default => $schedule->command('base:laravel-cron-log')->everyTenSeconds(),
        };
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require_once base_path('routes/console.php');
    }
}
