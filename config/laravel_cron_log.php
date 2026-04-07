<?php

return [
    // Schedule string, e.g. 'everyTenSeconds', 'at:14:00', 'daily', 'monthly', 'twiceDaily:1,13'
    'schedule' => env('BASE_LARAVEL_CRON_LOG_SCHEDULE', 'everyTenSeconds'),
];
