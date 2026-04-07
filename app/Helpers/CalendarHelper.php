<?php declare(strict_types=1);
// app/Helpers/CalendarHelper.php

namespace App\Helpers;

use Carbon\Carbon;

/**
 * Class CalendarHelper
 *
 * Provides utility methods to generate calendar event links.
 */
class CalendarHelper
{
    private const FORMAT_UTC = 'Ymd\THis\Z';

    private const FORMAT_LOCAL = 'Ymd\THis';

    private const FORMAT_OUTLOOK = 'Y-m-d\TH:i:s\Z';

    /**
     * Generate Google Calendar Template URL.
     *
     * @param  string  $title
     * @param  string  $description
     * @param  Carbon  $start
     * @param  Carbon  $end
     * @return string
     */
    public static function google(string $title, string $description, Carbon $start, Carbon $end): string
    {
        $params = [
            'action' => 'TEMPLATE',
            'text' => $title,
            'details' => $description,
            'dates' => $start->copy()->utc()->format(self::FORMAT_UTC) . '/' .
                       $end->copy()->utc()->format(self::FORMAT_UTC),
        ];

        return 'https://www.google.com/calendar/render?' . http_build_query($params);
    }

    /**
     * Generate Outlook Web Calendar URL.
     *
     * @param  string  $title
     * @param  string  $description
     * @param  Carbon  $start
     * @param  Carbon  $end
     * @return string
     */
    public static function outlook(string $title, string $description, Carbon $start, Carbon $end): string
    {
        $params = [
            'path' => '/calendar/action/compose',
            'rru' => 'addevent',
            'subject' => $title,
            'body' => $description,
            'startdt' => $start->copy()->utc()->format(self::FORMAT_OUTLOOK),
            'enddt' => $end->copy()->utc()->format(self::FORMAT_OUTLOOK),
        ];

        return 'https://outlook.live.com/calendar/0/deeplink/compose?' . http_build_query($params);
    }

    /**
     * Generate ICS file content.
     *
     * @param  string  $title
     * @param  string  $description
     * @param  Carbon  $start
     * @param  Carbon  $end
     * @param  string|null $timezone
     * @return string
     */
    public static function ics(
        string  $title,
        string  $description,
        Carbon  $start,
        Carbon  $end,
        ?string $timezone = null
    ): string
    {
        $timezone = $timezone ?? 'UTC';
        if (!in_array($timezone, timezone_identifiers_list())) {
            $timezone = 'UTC';
        }

        $startLocal = $start->copy()->timezone($timezone);
        $endLocal = $end->copy()->timezone($timezone);

        $dtStart = ($timezone === 'UTC')
            ? "DTSTART:" . $startLocal->format(self::FORMAT_UTC)
            : "DTSTART;TZID=$timezone:" . $startLocal->format(self::FORMAT_LOCAL);

        $dtEnd = ($timezone === 'UTC')
            ? "DTEND:" . $endLocal->format(self::FORMAT_UTC)
            : "DTEND;TZID=$timezone:" . $endLocal->format(self::FORMAT_LOCAL);

        $ics = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//MyPathPal//Workshop//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
        ];

        if ($timezone !== 'UTC') {
            $ics = array_merge($ics, self::getVTimezone($timezone));
        }

        $ics = array_merge($ics, self::getVEvent($title, $description, $dtStart, $dtEnd));
        $ics[] = 'END:VCALENDAR';

        return implode("\r\n", $ics);
    }

    /**
     * Get VTIMEZONE component for ICS.
     *
     * @param  string  $timezone
     * @return array<string>
     */
    private static function getVTimezone(string $timezone): array
    {
        return [
            "BEGIN:VTIMEZONE",
            "TZID:$timezone",
            "X-LIC-LOCATION:$timezone",
            "BEGIN:STANDARD",
            "DTSTART:19700101T000000",
            "TZOFFSETFROM:+0000",
            "TZOFFSETTO:+0000",
            "END:STANDARD",
            "END:VTIMEZONE",
        ];
    }

    /**
     * Get VEVENT component for ICS.
     *
     * @param  string  $title
     * @param  string  $description
     * @param  string  $dtStart
     * @param  string  $dtEnd
     * @return array<string>
     */
    private static function getVEvent(string $title, string $description, string $dtStart, string $dtEnd): array
    {
        return [
            'BEGIN:VEVENT',
            'UID:' . uniqid() . '@mypathpal.com',
            'DTSTAMP:' . Carbon::now()->utc()->format(self::FORMAT_UTC),
            $dtStart,
            $dtEnd,
            'SUMMARY:' . self::escapeIcs($title),
            'DESCRIPTION:' . self::escapeIcs($description),
            'SEQUENCE:0',
            'STATUS:CONFIRMED',
            'TRANSP:OPAQUE',
            'END:VEVENT',
        ];
    }

    /**
     * Escape special characters for ICS.
     *
     * @param  string  $text
     * @return string
     */
    private static function escapeIcs(string $text): string
    {
        return str_replace(
            ['\\', ',', ';', "\n", "\r"],
            ['\\\\', '\,', '\;', '\n', ''],
            $text
        );
    }
}
