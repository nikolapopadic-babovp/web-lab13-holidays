<?php

declare(strict_types=1);

namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

final class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [[
            'date' => '2027-03-01',
            'localName' => 'Dan nezavisnosti',
            'name' => 'Independence Day',
            'countryCode' => 'BA',
            'global' => false,
        ]];

        $this->assertSame(
            [['date' => '2027-03-01', 'name' => 'Independence Day', 'localName' => 'Dan nezavisnosti']],
            Holidays::summarize($raw)
        );
    }

    public function test_summarize_handles_missing_fields(): void
    {
        $raw = [
            ['name' => 'No date'],
            ['date' => '2027-05-01', 'name' => 'Labour Day'],
        ];

        $this->assertSame(
            [['date' => '2027-05-01', 'name' => 'Labour Day', 'localName' => 'Labour Day']],
            Holidays::summarize($raw)
        );
    }

    public function test_next_returns_the_closest_holiday_including_today(): void
    {
        $holidays = [
            ['date' => '2027-05-01', 'name' => 'Labour Day'],
            ['date' => '2027-01-01', 'name' => "New Year's Day"],
            ['date' => '2027-03-01', 'name' => 'Independence Day'],
        ];

        $this->assertSame('2027-03-01', Holidays::next($holidays, '2027-03-01')['date']);
    }

    public function test_next_returns_null_when_nothing_is_left(): void
    {
        $holidays = [['date' => '2027-01-01', 'name' => "New Year's Day"]];

        $this->assertNull(Holidays::next($holidays, '2027-12-31'));
        $this->assertNull(Holidays::next([], '2027-01-01'));
    }
}
