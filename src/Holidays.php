<?php

declare(strict_types=1);

namespace App;

/** Pure functions: no network, so they are easy to test. */
final class Holidays
{
    /** Keeps only what the page needs and skips entries without a date or name. */
    public static function summarize(array $raw): array
    {
        $result = [];

        foreach ($raw as $item) {
            if (empty($item['date']) || empty($item['name'])) {
                continue;
            }

            $result[] = [
                'date' => $item['date'],
                'name' => $item['name'],
                'localName' => $item['localName'] ?? $item['name'],
            ];
        }

        return $result;
    }

    /** The first holiday on or after $today (YYYY-MM-DD), or null if there is none. */
    public static function next(array $holidays, string $today): ?array
    {
        $upcoming = array_filter($holidays, fn (array $h): bool => $h['date'] >= $today);
        usort($upcoming, fn (array $a, array $b): int => $a['date'] <=> $b['date']);

        return $upcoming[0] ?? null;
    }
}
