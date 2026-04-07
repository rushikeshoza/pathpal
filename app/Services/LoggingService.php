<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Psr\Log\LogLevel;
use Throwable;

/**
 * Class LoggingService
 *
 * A service responsible for structured log writing across various levels.
 *
 * @package App\Services
 */
class LoggingService
{
    /**
     * @param bool $allowAllLog Whether to allow logging (fetched from config)
     * @param string $timezone Custom timezone or identifier to prepend to each log
     */
    public function __construct(
        protected bool $allowAllLog = true,
        protected string $timezone = 'Timezone:UTC'
    ) {
        $this->allowAllLog = config('logging.log_enabled', true);
    }

    /**
     * Logs an info-level message to a daily file.
     *
     * @param string $filePath Relative path under storage where the log will be saved
     * @param string|array $message The log content
     * @return void
     */
    public function infoLog(string|bool $filePath = false, string|array $message = ''): void
    {
        $this->writeLog(LogLevel::INFO, $filePath, $message, str_repeat('-', 75));
    }

    /**
     * Logs an error-level message to a daily file.
     *
     * @param string $filePath Relative path under storage where the log will be saved
     * @param string|array $message The log content
     * @param bool|throwable $throwable if message is throwable object
     * @return void
     */
    public function errorLog(
        string|bool $filePath = false,
        string|array $message = '',
        bool|Throwable $throwable = false
    ): void {

        $message = $throwable ? [
            'message' => $throwable->getMessage(),
            'line#' => $throwable->getLine(),
            'path' => $throwable->getFile(),
        ] : $message;

        $this->writeLog(LogLevel::ERROR, $filePath, $message, str_repeat('=', 75));
    }

    /**
     * Logs a warning-level message to a daily file.
     *
     * @param string $filePath Relative path under storage where the log will be saved
     * @param string|array $message The log content
     * @return void
     */
    public function warningLog(string|bool $filePath = false, string|array $message = ''): void
    {
        $this->writeLog(LogLevel::WARNING, $filePath, $message, str_repeat('<', 75));
    }

    /**
     * Core log writer method that formats and writes logs based on level and formatting.
     *
     * @param string $level Log level (LogLevel::INFO, LogLevel::ERROR, etc.)
     * @param string $filePath Relative path under storage where the log will be saved
     * @param string|array $message Log content (string or array)
     * @param string $separator Visual separator line used to format message blocks
     * @return void
     */
    protected function writeLog(string $level, string|bool $filePath, string|array $message, string $separator): void
    {
        if (!$this->allowAllLog) {
            return;
        }

        $formattedMessage = implode("\n", [
            $this->timezone,
            $separator,
            is_array($message) ? print_r($this->clean($message), true) : (string) $message,
            $separator,
            ''
        ]);

        Log::build([
            'driver' => 'daily',
            'path'   =>  storage_path($filePath ? $filePath : 'logs/custom/admin.log'),
        ])->log($level, $formattedMessage);
    }

    /**
     * Method to log informative logs
     *
     * @param string $msg Action's description
     * @param string|bool $uuid The uuid of the transaction
     * @param string|bool $data The data saved in the transaction
     *
     * @return void
     */
    public function logInfo(string $msg, string|bool $uuid = false, array|bool $data = false): void
    {
        $message = ['message' => $msg];
        if ($uuid) {
            $message['uuid'] = $uuid;
        }

        if ($data) {
            $message['data'] = $data;
        }
        $this->infoLog(message: $message);
    }

    /**
     * Method to log errors
     *
     * @param Throwable $th Throwable object
     *
     * @return void
     */
    public function logErr(Throwable $th): void
    {
        $this->errorLog(throwable: $th);
    }

    /**
     * Method to clean sensitive data
     *
     * @param array $data Incoming data to log
     *
     * @return array
     */
    protected function clean(array $data): array
    {
        $keys = config('logging.redacted_keys', []);

        foreach ($data as $key => $value) {
            $normalized = strtolower(str_replace(['-', ' '], '_', $key));

            if (in_array($normalized, $keys, true)) {
                $data[$key] = '********';
            }

            if (is_array($value)) {
                $data[$key] = $this->clean($value);
            }
        }

        return $data;
    }
}
