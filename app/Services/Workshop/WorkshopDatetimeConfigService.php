<?php declare(strict_types=1);

namespace App\Services\Workshop;

use Carbon\Carbon;

/**
 * Resolves workshop-related datetime formats and UTC timestamps from config.
 */
class WorkshopDatetimeConfigService
{
    private const UTC_TIMEZONE_CONFIG = 'app.defaults.utc_timezone';

    private const DB_DATETIME_FORMAT_CONFIG = 'app.defaults.db_datetime_format';

    private ?string $cachedDbDatetimeFormat = null;

    private ?string $cachedLocalDatetimeFormat = null;

    /**
     * Get DB datetime format with a config fallback.
     *
     * @return string
     */
    public function getDbDatetimeFormat(): string
    {
        if ($this->cachedDbDatetimeFormat === null) {
            $configured = (string) config(self::DB_DATETIME_FORMAT_CONFIG, '');
            $fallback = (string) config('workshop.datetime.db_format_fallback', 'Y-m-d H:i:s');

            $this->cachedDbDatetimeFormat = $configured !== '' ? $configured : $fallback;
        }

        return $this->cachedDbDatetimeFormat;
    }

    /**
     * Get local datetime format for workshop form fields.
     *
     * @return string
     */
    public function getLocalDatetimeFormat(): string
    {
        if ($this->cachedLocalDatetimeFormat === null) {
            $this->cachedLocalDatetimeFormat = (string) config('workshop.datetime.local_format', 'Y-m-d H:i');
        }

        return $this->cachedLocalDatetimeFormat;
    }

    /**
     * Current UTC timestamp formatted for database storage.
     *
     * @return string
     */
    public function currentUtcTimestamp(): string
    {
        $utcTimezone = (string) config(self::UTC_TIMEZONE_CONFIG, 'UTC');
        $dbDatetimeFormat = $this->getDbDatetimeFormat();

        return Carbon::now($utcTimezone)->format($dbDatetimeFormat);
    }
}
