<?php declare(strict_types=1);

namespace Database\Seeders;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds IANA timezones derived from PHP's zone list. {@see name} is the canonical identifier for storage/API.
 */
class TimezoneSeeder extends Seeder
{
    private const INSERT_CHUNK = 150;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Single reference instant in UTC so offsets and abbreviations reflect DST rules for "now".
        $nowUtc = new DateTimeImmutable('now', new DateTimeZone('UTC'));

        $rows = [];
        foreach (DateTimeZone::listIdentifiers() as $identifier) {
            $rows[] = $this->buildRow($identifier, $nowUtc);
        }

        usort(
            $rows,
            static function (array $a, array $b): int {
                if ($a['offset_seconds'] === $b['offset_seconds']) {
                    return strcmp($a['name'], $b['name']);
                }

                return $a['offset_seconds'] <=> $b['offset_seconds'];
            }
        );

        DB::table('timezones')->delete();

        $now = now();
        foreach (array_chunk($rows, self::INSERT_CHUNK) as $chunk) {
            $payload = [];
            foreach ($chunk as $row) {
                unset($row['offset_seconds']);
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $payload[] = $row;
            }
            DB::table('timezones')->insert($payload);
        }
    }

    /**
     * Build one row. {@see $identifier} is the source of truth (IANA name stored in {@see name}).
     *
     * Offset: {@see DateTimeZone::getOffset()} returns seconds from UTC for the given instant (DST-aware).
     * Abbreviation: {@see DateTimeImmutable::format('T')} is timezone-type dependent; may be empty or numeric.
     */
    private function buildRow(string $identifier, DateTimeImmutable $nowUtc): array
    {
        $tz = new DateTimeZone($identifier);
        $offsetSeconds = $tz->getOffset($nowUtc);

        $local = $nowUtc->setTimezone($tz);
        $offset = $local->format('P');

        $abbreviationRaw = $local->format('T');
        $abbreviation = trim($abbreviationRaw);
        if ($abbreviation === '') {
            $abbreviation = null;
        }

        $label = $this->formatLabel($offset, $abbreviation, $identifier);

        return [
            'name' => $identifier,
            'abbreviation' => $abbreviation,
            'offset' => $offset,
            'label' => $label,
            'offset_seconds' => $offsetSeconds,
        ];
    }

    /**
     * "(GMT{offset}) {abbreviation} - {identifier}" with a fallback when abbreviation is missing.
     */
    private function formatLabel(string $offset, ?string $abbreviation, string $identifier): string
    {
        if ($abbreviation !== null && $abbreviation !== '') {
            return sprintf('(GMT%s) %s - %s', $offset, $abbreviation, $identifier);
        }

        return sprintf('(GMT%s) - %s', $offset, $identifier);
    }
}
