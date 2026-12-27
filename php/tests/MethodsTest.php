<?php

namespace Negahi\Jalali\Tests;

use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use InvalidArgumentException;
use Negahi\Jalali\InvalidDateException;
use Negahi\Jalali\Jalali;
use Negahi\Jalali\JalaliDate;
use Negahi\Jalali\JalaliDateTime;
use Negahi\Jalali\JalaliRule;
use Negahi\Jalali\Period;
use Negahi\Jalali\Settings;
use Negahi\Jalali\Weekday;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;

/** What the smaller methods return at the edges of a day, a week, a month, and a year. */
class MethodsTest extends TestCase
{
    protected function tearDown(): void
    {
        Jalali::setHolidays(null);
        parent::tearDown();
    }

    /** @param list<string> $weekend */
    private static function weekend(array $weekend): void
    {
        Jalali::configure(['weekend' => $weekend, 'timezone' => 'Asia/Tehran']);
    }

    public function test_starts_and_ends_of_a_date(): void
    {
        $date = self::d(1405, 8, 14);
        $this->assertSame(Weekday::Thursday, $date->weekday());
        foreach ([
            'startOfWeek' => '1405-08-09', 'endOfWeek' => '1405-08-15',
            'startOfMonth' => '1405-08-01', 'endOfMonth' => '1405-08-30',
            'startOfQuarter' => '1405-07-01', 'endOfQuarter' => '1405-09-30',
            'startOfYear' => '1405-01-01', 'endOfYear' => '1405-12-29',
        ] as $method => $expected) {
            $this->assertSame($expected, $date->$method()->toJalali(), $method);
            $this->assertSame($expected, $date->at(13, 5)->$method()->date->toJalali(), "$method of a moment");
            $this->assertSame(str_starts_with($method, 'start') ? '00:00:00.000000' : '23:59:59.999999', $date->at(13, 5)->$method()->format('H:i:s.u'), $method);
        }
        $this->assertSame('00:00:00.000000', $date->startOfDay()->format('H:i:s.u'));
        $this->assertSame('23:59:59.999999', $date->endOfDay()->format('H:i:s.u'));
        $this->assertSame('1403-12-30', self::d(1403, 1, 1)->endOfYear()->toJalali());
    }

    public function test_parts_of_a_moment_are_those_of_its_date(): void
    {
        foreach ([self::d(1403, 12, 30), self::d(1405, 1, 1), self::d(1405, 6, 31), self::d(1405, 7, 1), self::d(1300, 4, 9)] as $date) {
            $time = $date->at(23, 59, 59);
            foreach (['weekday', 'dayOfYear', 'weekOfYear', 'quarter', 'daysInMonth', 'isLeapYear', 'monthName', 'isWeekend', 'isWeekday', 'isHoliday', 'isWorkingDay'] as $method) {
                $this->assertSame($date->$method(), $time->$method(), $method);
            }
        }
        $this->assertSame([4, 30, true, 366], [self::d(1403, 12, 30)->quarter(), self::d(1403, 12, 30)->daysInMonth(), self::d(1403, 12, 30)->isLeapYear(), self::d(1403, 12, 30)->dayOfYear()]);
        $this->assertSame([1, 2, 2, 3, 4], array_map(static fn (int $month): int => self::d(1405, $month, 1)->quarter(), [3, 4, 6, 7, 10]));
        foreach (range(0, 6) as $day) {
            // Before 1970 too.
            $this->assertSame(Weekday::from($day), self::d(1348, 1, 2)->addDays($day)->weekday());
        }
    }

    public function test_another_part_of_a_date(): void
    {
        $this->assertSame('1405-10-01', self::d(1405, 10, 5)->withDay(0)->toJalali());
        $this->assertSame('1405-10-02', self::d(1405, 10, 5)->withDay(2)->toJalali());
        $this->assertSame('1405-10-30', self::d(1405, 10, 5)->withDay(31)->toJalali());
        $this->assertSame('1404-12-29', self::d(1403, 12, 30)->withYear(1404)->toJalali());
        $this->assertSame('1405-10-19', self::d(1405, 10, 5)->addWeeks(2)->toJalali());
        $this->assertSame('1405-09-28', self::d(1405, 10, 5)->addWeeks(-1)->toJalali());
        $this->assertSame('0001-01-31', self::d(2, 1, 31)->withYear(1)->toJalali());
        $this->assertSame('9378-06-31', self::d(9377, 6, 31)->addYears(1)->toJalali());

        $time = self::at('1405-10-05 14:30:45');
        $this->assertSame('1404-10-05 14:30:45', $time->withYear(1404)->toJalali());
        $this->assertSame('1405-02-05 14:30:45', $time->withMonth(2)->toJalali());
        $this->assertSame('1405-10-09 14:30:45', $time->withDay(9)->toJalali());
        $this->assertSame('1405-10-05 09:30:45', $time->withHour(9)->toJalali());
        $this->assertSame('1405-10-05 14:09:45', $time->withMinute(9)->toJalali());
        $this->assertSame('1405-10-05 14:30:09', $time->withSecond(9)->toJalali());
        $this->assertSame('1405-10-19 14:30:45', $time->addWeeks(2)->toJalali());
        $this->assertSame('1407-10-05 14:30:45', $time->addYears(2)->toJalali());
        $this->assertSame('1405-10-05 16:30:45', $time->addHours(2)->toJalali());
        $this->assertSame('1405-10-05 14:28:45', $time->addMinutes(-2)->toJalali());
        $this->assertSame($time, $time->withDay(5));
    }

    public function test_every_input_of_from(): void
    {
        $time = self::at('1405-10-05 00:30');
        $this->assertSame('1405-10-05', JalaliDate::from($time)->toJalali());
        $this->assertSame('1405-10-05', JalaliDate::from('۱۴۰۵/۱۰/۵')->toJalali());
        $this->assertSame('1405-10-05', JalaliDate::from(Carbon::parse('2026-12-25 21:00:00 UTC'))->toJalali());
        $this->assertSame($time->date, JalaliDate::from($time->date));
        // Another zone's moment is on the date that the package's zone shows.
        $this->assertSame('1405-10-04 21:00', $time->inTimezone('UTC')->format('Y-m-d H:i'));
        foreach ([$time, $time->toCarbon(), $time->timestamp(), '1405-10-05 00:30'] as $value) {
            $this->assertTrue(JalaliDateTime::from($value)->equals($time));
        }
        $this->assertSame('1405-10-05 00:00:00', JalaliDateTime::from($time->date)->toJalali());
        $local = JalaliDateTime::fromLocal(Carbon::parse('2026-12-26 10:00:00', 'Asia/Tokyo'));
        $this->assertSame(['1405-10-05 10:00:00', 'Asia/Tokyo', '1405-10-05 04:30:00'], [$local->toJalali(), $local->timezone()->getName(), $local->jsonSerialize()]);
    }

    /** @param callable(): mixed $make */
    #[DataProvider('messages')]
    public function test_messages_of_errors(callable $make, string $message): void
    {
        try {
            $make();
            $this->fail('No error.');
        } catch (InvalidArgumentException $e) {
            $this->assertSame($message, $e->getMessage());
        }
    }

    /** @return array<string, array{callable(): mixed, string}> */
    public static function messages(): array
    {
        $long = str_repeat('x', 100);
        $short = str_repeat('x', 57).'...';

        return [
            'of' => [fn () => self::d(1404, 12, 30), "1404-12-30 isn't a Jalali date."],
            'at' => [fn () => self::d(1405, 1, 1)->at(24), "24:00:00 isn't a time of day."],
            'parse' => [fn () => JalaliDate::parse('1404/12/30'), "\"1404/12/30\" isn't a Jalali date written as 1405-10-05. JalaliDate::fromGregorian() reads a Gregorian date."],
            'long text' => [fn () => JalaliDate::parse($long), "\"$short\" isn't a Jalali date written as 1405-10-05. JalaliDate::fromGregorian() reads a Gregorian date."],
            'gregorian' => [fn () => JalaliDate::fromGregorian('x2026-12-26'), "\"x2026-12-26\" isn't a Gregorian date written as 2026-12-26."],
            'datetime' => [fn () => JalaliDateTime::parse('1405-10-05 24:00'), "\"1405-10-05 24:00\" isn't a Jalali date and time written as 1405-10-05 14:30:00. JalaliDateTime::fromGregorian() reads a Gregorian one."],
            'layout' => [fn () => JalaliDate::parseFormat('d/m/Y', '1405/10/05'), "\"1405/10/05\" isn't a Jalali date written as \"d/m/Y\"."],
            'gregorian datetime' => [fn () => JalaliDateTime::fromGregorian('2026-02-30 10:00:00'), "\"2026-02-30 10:00:00\" isn't a Gregorian date and time written as 2026-12-26 10:00:00."],
            'time of day' => [fn () => self::at('1405-10-05')->withTimeString('noon'), "\"noon\" isn't a time of day written as 14:30:05."],
            'array' => [fn () => Jalali::toJalali(2026, 2, 30), "2026-02-30 isn't a Gregorian date."],
            'weekend' => [fn () => self::weekend(['someday']), "A day of the weekend must be a name such as \"friday\", not 'someday'."],
            'language' => [fn () => Jalali::registerLocale('xx', []), 'The language "xx" needs 12 texts in "months".'],
            'text of a language' => [fn () => Jalali::registerLocale('xx', ['ago' => null] + Jalali::messages('fa')), 'The language "xx" needs a text in "ago".'],
        ];
    }

    public function test_the_edges_of_relative_dates(): void
    {
        $this->travelToJalali('1405-10-05 12:00');
        foreach ([
            0 => 'امروز', 1 => 'فردا', -1 => 'دیروز', 2 => '2 روز بعد', 6 => '6 روز بعد', 7 => '1 هفته بعد', 13 => '1 هفته بعد', -14 => '2 هفته قبل',
            29 => '4 هفته بعد', 30 => '1 ماه بعد', -30 => '1 ماه قبل',
        ] as $days => $text) {
            $this->assertSame($text, JalaliDate::today()->addDays($days)->forHumans(), "$days days");
        }
        foreach ([2 => '2 ماه بعد', 11 => '11 ماه بعد', 12 => '1 سال بعد', 23 => '1 سال بعد', -24 => '2 سال قبل'] as $months => $text) {
            $this->assertSame($text, JalaliDate::today()->addMonths($months)->forHumans(), "$months months");
        }
        $this->assertSame('in 2 days', JalaliDate::today()->addDays(2)->forHumans('en'));
        $this->assertSame(1, self::d(1404, 10, 5)->age());
        $this->assertSame(0, self::d(1404, 10, 6)->age());
    }

    public function test_the_edges_of_relative_moments(): void
    {
        $this->travelToJalali('1405-10-05 12:00');
        $now = JalaliDateTime::now();
        foreach ([
            '1 ثانیه بعد' => $now->addSeconds(1), '59 ثانیه قبل' => $now->addSeconds(-59), '1 دقیقه بعد' => $now->addSeconds(60), '59 دقیقه بعد' => $now->addSeconds(3599),
            '1 ساعت قبل' => $now->addSeconds(-3600), '23 ساعت بعد' => $now->addSeconds(86399), '1 روز بعد' => $now->addDays(1), '6 روز بعد' => $now->addDays(7)->addSeconds(-1),
            '1 هفته بعد' => $now->addDays(7), '2 هفته قبل' => $now->addDays(-14), '4 هفته بعد' => $now->addDays(29), '1 ماه بعد' => $now->addMonths(1),
            '11 ماه بعد' => $now->addMonths(12)->addSeconds(-1), '1 سال بعد' => $now->addMonths(12), '2 سال قبل' => $now->addYears(-2),
        ] as $text => $time) {
            $this->assertSame($text, $time->forHumans());
        }
        // Esfand has 29 days, so four weeks are not yet a month.
        $esfand = self::at('1404-12-01 12:00');
        $this->assertSame(['4 هفته بعد', '1 ماه بعد'], [$esfand->addDays(28)->forHumans(null, $esfand), $esfand->addDays(29)->forHumans(null, $esfand)]);
    }

    public function test_fractions_of_a_second(): void
    {
        $time = self::at('1405-10-05 14:30:45.000001');
        foreach (['startOfMinute' => '14:30:00.000000', 'endOfMinute' => '14:30:59.999999', 'startOfHour' => '14:00:00.000000', 'endOfHour' => '14:59:59.999999'] as $method => $clock) {
            $this->assertSame($clock, $time->$method()->format('H:i:s.u'));
        }
        $this->assertSame('14:09:45.000001', $time->withMinute(9)->format('H:i:s.u'));
        $this->assertSame('09:00:00.000000', $time->withTime(9)->format('H:i:s.u'));
        $this->assertSame(1, $time->microsecond());

        $second = self::at('1405-10-05 14:30:45');
        [$near, $far] = [self::at('1405-10-05 14:30:46.000001'), self::at('1405-10-05 14:30:43.999998')];
        $this->assertSame([$near, $far], [$second->closest($far, $near), $second->farthest($near, $far)]);
        $this->assertSame([1, -1, 0, 0], [$second->diffInSeconds($near), $second->diffInSeconds($far), $time->diffInSeconds($second), $time->diffInSeconds(self::at('1405-10-05 14:30:46'))]);
        $this->assertSame($near, $second->closest($near, self::at('1405-10-05 14:30:46.000001')));

        foreach (['.5' => '500000', '.123456' => '123456', '.123456789' => '123456'] as $fraction => $read) {
            $this->assertSame($read, self::at("1405-10-05 14:30:45$fraction")->format('u'));
        }
    }

    #[TestWith(['+03:30', '1405-10-05 14:30:00'])]
    #[TestWith(['-03:30', '1405-10-05 21:30:00'])]
    #[TestWith(['Z', '1405-10-05 18:00:00'])]
    #[TestWith(['z', '1405-10-05 18:00:00'])]
    #[TestWith(['+14', '1405-10-05 04:00:00'])]
    #[TestWith(['+0059', '1405-10-05 17:01:00'])]
    #[TestWith(['-00:00:59', '1405-10-05 18:00:59'])]
    #[TestWith(['+15:00', null])]
    #[TestWith(['+03:60', null])]
    #[TestWith(['+03:00:60', null])]
    public function test_offsets_in_text(string $offset, ?string $expected): void
    {
        $this->assertSame($expected, JalaliDateTime::tryParse("1405-10-05T14:30:00$offset")?->toJalali());
        $this->assertSame($expected, JalaliDateTime::tryParseFormat('Y-m-d H:i:s P', "1405-10-05 14:30:00 $offset")?->toJalali());
        $this->assertSame($expected, JalaliDateTime::tryParse("5 دی 1405 14:30:00$offset")?->toJalali());
    }

    #[TestWith(['y/m/d', '49/1/2', '1449-01-02 00:00:00'])]
    #[TestWith(['y/m/d', '50/1/2', '1350-01-02 00:00:00'])]
    #[TestWith(['Y/m/d', '1699/1/2', '1699-01-02 00:00:00'])]
    #[TestWith(['Y/m/d', '1700/1/2', null])]
    #[TestWith(['o-n-j G:i:s', '1405-3-4 5:06:07', '1405-03-04 05:06:07'])]
    #[TestWith(['Y-m-d g:i a', '1405-03-04 1:06 pm', '1405-03-04 13:06:00'])]
    #[TestWith(['Y-m-d g:i a', '1405-03-04 12:06 am', '1405-03-04 00:06:00'])]
    #[TestWith(['Y-m-d g:i a', '1405-03-04 0:06 am', null])]
    #[TestWith(['Y-m-d h:i A', '1405-03-04 13:06 بعد از ظهر', null])]
    #[TestWith(['Y-m-d g:i', '1405-03-04 1:06', null])]
    #[TestWith(['U', '1798282805', '1405-10-05 14:30:05'])]
    #[TestWith(['U', '99999999999999999999', null])]
    #[TestWith(['U', '253500000001', null])]
    #[TestWith(['Y (F) [d]', '1405 (دی) [05]', '1405-10-05 00:00:00'])]
    #[TestWith(['Y (F) [d]', '1405 دی 05', null])]
    #[TestWith(['Y.m.d', '1405x10x05', null])]
    public function test_layouts_at_their_edges(string $layout, string $text, ?string $expected): void
    {
        $this->assertSame($expected, JalaliDateTime::tryParseFormat($layout, $text)?->toJalali());
    }

    public function test_the_other_zone_of_a_layout(): void
    {
        foreach (['Y-m-d H:i:s' => '1405-10-05 11:00:05', 'U' => '1798282805'] as $layout => $text) {
            $time = JalaliDateTime::parseFormat($layout, $text, 'UTC');
            $this->assertSame(['UTC', 1798282805], [$time->timezone()->getName(), $time->timestamp()]);
        }
        foreach (['v' => '250000', 'u' => '250000'] as $letter => $fraction) {
            $this->assertSame($fraction, JalaliDateTime::parseFormat("Y-m-d H:i:s.$letter", '1405-10-05 14:30:00.25')->format('u'));
        }
    }

    #[TestWith(['9', '09:00:00'])]
    #[TestWith(['9:5', '09:05:00'])]
    #[TestWith(['۱۴:۳۰:۰۵', '14:30:05'])]
    #[TestWith(['24', null])]
    #[TestWith(['x9', null])]
    #[TestWith(['9:60', null])]
    public function test_a_time_of_day_in_text(string $text, ?string $clock): void
    {
        if ($clock === null) {
            $this->expectException(InvalidDateException::class);
        }
        $this->assertSame($clock, self::at('1405-10-05 01:02:03')->withTimeString($text)->format('H:i:s'));
    }

    public function test_moments_outside_the_calendar(): void
    {
        foreach ([PHP_INT_MIN, -42600000001, 253500000001, PHP_INT_MAX] as $seconds) {
            try {
                JalaliDateTime::from($seconds);
                $this->fail("$seconds is a moment.");
            } catch (InvalidDateException $e) {
                $this->assertStringContainsString("$seconds is outside the calendar", $e->getMessage());
            }
        }
        $this->expectException(InvalidDateException::class);
        JalaliDateTime::fromGregorian('x2026-12-26 10:00:00');
    }

    public function test_weeks_months_and_years_around_today(): void
    {
        // The 5th is a Saturday, which starts a week.
        $this->travelToJalali('1405-10-05 12:00');
        $true = static fn (string $method, string ...$dates): bool => array_filter($dates, static fn (string $date): bool => ! JalaliDate::parse($date)->$method()) === [];
        $false = static fn (string $method, string ...$dates): bool => array_filter($dates, static fn (string $date): bool => JalaliDate::parse($date)->$method()) === [];
        foreach ([
            'isCurrentWeek' => [['1405-10-05', '1405-10-11'], ['1405-10-04', '1405-10-12']],
            'isNextWeek' => [['1405-10-12', '1405-10-18'], ['1405-10-11', '1405-10-19']],
            'isLastWeek' => [['1405-09-28', '1405-10-04'], ['1405-09-27', '1405-10-05']],
            'isCurrentMonth' => [['1405-10-01', '1405-10-30'], ['1404-10-05', '1405-09-30']],
            'isNextMonth' => [['1405-11-01', '1405-11-30'], ['1405-10-30', '1404-11-01']],
            'isLastMonth' => [['1405-09-01', '1405-09-30'], ['1405-10-01', '1404-09-01']],
            'isCurrentYear' => [['1405-01-01', '1405-12-29'], ['1404-12-29', '1406-01-01']],
            'isNextYear' => [['1406-01-01'], ['1405-12-29', '1407-01-01']],
            'isLastYear' => [['1404-01-01'], ['1405-01-01', '1403-12-30']],
            'isToday' => [['1405-10-05'], ['1405-10-04', '1405-10-06']],
            'isTomorrow' => [['1405-10-06'], ['1405-10-05', '1405-10-07']],
            'isYesterday' => [['1405-10-04'], ['1405-10-05', '1405-10-03']],
            'isPast' => [['1405-10-04'], ['1405-10-05', '1405-10-06']],
            'isFuture' => [['1405-10-06'], ['1405-10-05', '1405-10-04']],
        ] as $method => [$yes, $no]) {
            $this->assertTrue($true($method, ...$yes), "$method is false for ".implode(' or ', $yes));
            $this->assertTrue($false($method, ...$no), "$method is true for ".implode(' or ', $no));
        }
        $now = JalaliDateTime::now();
        $this->assertSame([true, false, false], [$now->addHours(-1)->isPast(), $now->isPast(), $now->isFuture()]);
        $this->assertSame([true, true, true], [$now->isToday(), $now->addDays(1)->isTomorrow(), $now->addDays(-1)->isYesterday()]);
    }

    public function test_the_edges_of_diff_and_order(): void
    {
        $date = self::d(1405, 6, 31);
        $this->assertSame([0, 1, 1, 0, -1], array_map(static fn (string $other): int => $date->diffInMonths(JalaliDate::parse($other)), ['1405-07-29', '1405-07-30', '1405-08-29', '1405-06-01', '1405-05-31']));
        $this->assertSame([2, -2], [$date->diffInWeeks($date->addDays(20)), $date->diffInWeeks($date->addDays(-20))]);
        $first = self::at('1405-10-05 10:00');
        $second = self::at('1405-10-05 13:30');
        $this->assertSame([3, -3, 210, 12600], [$first->diffInHours($second), $second->diffInHours($first), $first->diffInMinutes($second), $first->diffInSeconds($second)]);
        $this->assertSame([$first, $second], [$first->min($second), $first->max($second)]);
        $this->assertSame([$first, $second], [$second->min($first), $second->max($first)]);
        $middle = self::at('1405-10-05 11:00');
        $this->assertSame([$first, $second], [$middle->closest($second, $first), $middle->farthest($first, $second)]);
        $this->assertTrue($first->isBefore($second) && $second->isAfter($first) && ! $first->isAfter($first) && ! $first->isBefore($first));
        $this->assertTrue($middle->isBetween($second, $first) && $first->isBetween($first, $second) && ! $first->isBetween($middle, $second));
        $this->assertTrue($first->isSameDay($second) && ! $first->isSameDay($second->addHours(11)));
    }

    /** Working days counted one by one, with nothing of the package but its answers for a single day. */
    #[TestWith([['thursday', 'friday']])]
    #[TestWith([['friday']])]
    #[TestWith([['saturday', 'sunday']])]
    #[TestWith([[]])]
    public function test_working_days_are_those_of_each_day(array $weekend): void
    {
        self::weekend($weekend);
        Jalali::setHolidays(['1405-10-06' => 'سالگرد شرکت', '1405-01-13' => null]);
        $start = self::d(1404, 12, 20);
        $working = array_values(array_filter(range(1, 400), static fn (int $days): bool => $start->addDays($days)->isWorkingDay()));
        foreach ([1, 2, 5, 20, 100, 200] as $count) {
            $end = $start->addDays($working[$count - 1]);
            $this->assertSame($end->toJalali(), $start->addWorkingDays($count)->toJalali());
            $this->assertSame($count, (new Period($start->addDays(1), $end))->workingDays());
            $this->assertSame($count + ($start->isWorkingDay() ? 1 : 0), (new Period($start, $end))->workingDays());
        }
        $end = $start->addDays(401);
        $back = array_values(array_filter(range(1, 400), static fn (int $days): bool => $end->addDays(-$days)->isWorkingDay()));
        foreach ([1, 3, 50, 200] as $count) {
            $this->assertSame($end->addDays(-$back[$count - 1])->toJalali(), $end->addWorkingDays(-$count)->toJalali());
        }
        $this->assertSame($start->toJalali(), $start->addWorkingDays(0)->toJalali());
        $this->assertSame(0, (new Period($start, $start->addDays(-1)))->workingDays());
    }

    public function test_a_week_without_a_working_day_ends_the_search(): void
    {
        self::weekend(['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday']);
        $this->assertSame(366, self::d(1405, 1, 1)->diffInDays(self::d(1405, 1, 1)->addWorkingDays(1)));
        $this->assertSame(0, Period::year(1405)->workingDays());
    }

    public function test_a_search_for_a_working_day_outside_the_calendar_fails_at_once(): void
    {
        $start = hrtime(true);
        foreach ([PHP_INT_MAX, PHP_INT_MIN, 3000000] as $days) {
            try {
                self::d(1405, 10, 5)->addWorkingDays($days);
                $this->fail("$days working days is a date.");
            } catch (InvalidDateException) {
                $this->addToAssertionCount(1);
            }
        }
        $this->assertLessThan(1e9, hrtime(true) - $start);
    }

    public function test_letters_at_the_edges_of_the_clock(): void
    {
        $at = static fn (string $time): string => self::at("1405-10-05 $time")->format('G g h H i s a A');
        $this->assertSame('0 12 12 00 00 00 ق ظ قبل از ظهر', $at('00:00:00'));
        $this->assertSame('9 9 09 09 09 09 ق ظ قبل از ظهر', $at('09:09:09'));
        $this->assertSame('10 10 10 10 10 10 ق ظ قبل از ظهر', $at('10:10:10'));
        $this->assertSame('12 12 12 12 59 59 ب ظ بعد از ظهر', $at('12:59:59'));
        $this->assertSame('23 11 11 23 00 00 ب ظ بعد از ظهر', $at('23:00:00'));
        $this->assertSame('1405-10-10', self::d(1405, 10, 10)->toJalali());

        $suffixes = [];
        foreach ([1, 2, 3, 4, 10, 11, 12, 13, 20, 21, 22, 23, 24, 30, 31] as $day) {
            $suffixes[] = self::d(1405, 1, $day)->format('jS', 'en');
        }
        $this->assertSame('1st 2nd 3rd 4th 10th 11th 12th 13th 20th 21st 22nd 23rd 24th 30th 31st', implode(' ', $suffixes));
        // Tehran's clock was 3:25:44 ahead before it had a zone.
        $this->assertSame('+03:25:44 +032544 12344', self::d(1290, 1, 1)->at(12)->format('P O Z'));
        $this->assertSame('-03:30 -0330', self::at('1405-10-05 12:00')->inTimezone('America/St_Johns')->format('P O'));
    }

    public function test_many_layouts(): void
    {
        for ($i = 0; $i < 300; $i++) {
            $this->assertSame("$i 1405 $i", self::d(1405, 1, 1)->format("$i Y $i"));
            $this->assertSame('1405-01-01', JalaliDate::parseFormat("$i Y $i", "$i 1405 $i")->toJalali());
        }
    }

    public function test_numbers_in_words_at_each_step(): void
    {
        foreach ([
            1 => 'one', 19 => 'nineteen', 20 => 'twenty', 21 => 'twenty-one', 99 => 'ninety-nine', 100 => 'one hundred', 101 => 'one hundred one',
            999 => 'nine hundred ninety-nine', 1000 => 'one thousand', 1000001 => 'one million one', -5 => 'minus five',
        ] as $number => $words) {
            $this->assertSame($words, Jalali::numberToWords($number, 'en'));
        }
        $this->assertSame('صد', Jalali::numberToWords(100));
        $this->assertSame('بیست', Jalali::numberToWords(20));
        $days = static fn (string $locale): array => array_map(static fn (int $day): string => self::d(1405, 1, $day)->formatWord('jS', $locale), [1, 2, 3, 5, 8, 9, 12, 20, 21, 23, 30]);
        $this->assertSame(['first', 'second', 'third', 'fifth', 'eighth', 'ninth', 'twelfth', 'twentieth', 'twenty-first', 'twenty-third', 'thirtieth'], $days('en'));
        $this->assertSame(['یکم', 'دوم', 'سوم', 'پنجم', 'هشتم', 'نهم', 'دوازدهم', 'بیستم', 'بیست و یکم', 'بیست و سوم', "سی\u{200c}ام"], $days('fa'));
        $this->assertSame('٠١٢٣٤٥٦٧٨٩ ٠١٢٣٤٥٦٧٨٩', Jalali::toArabicDigits('0123456789 ۰۱۲۳۴۵۶۷۸۹'));
        $this->assertSame('۰۱۲۳۴۵۶۷۸۹ ۰۱۲۳۴۵۶۷۸۹', Jalali::toPersianDigits('0123456789 ٠١٢٣٤٥٦٧٨٩'));
        $this->assertSame(['۱۴۰۵', '۱.۵', ''], [Jalali::toPersianDigits(1405), Jalali::toPersianDigits(1.5), Jalali::toPersianDigits(null)]);
    }

    public function test_a_registered_language(): void
    {
        $messages = Jalali::messages('en');
        unset($messages['plural_units'], $messages['short_months']);
        $messages['months'] = array_combine(range(5, 16), $messages['months']);
        Jalali::registerLocale('en-XX', $messages);
        $this->travelToJalali('1405-10-05 12:00');
        $this->assertSame('Dey', self::d(1405, 10, 5)->format('M', 'en_XX'));
        $this->assertSame('Far Farvardin', self::d(1405, 1, 5)->format('M F', 'en-XX'));
        $this->assertSame(str_replace('days', 'day', JalaliDate::today()->addDays(3)->forHumans('en')), JalaliDate::today()->addDays(3)->forHumans('en_XX'));
        $this->assertSame('دی', self::d(1405, 10, 5)->monthName('zz'));

        $messages['months'][5] = 'Zfirst';
        Jalali::registerLocale('en_XX', $messages);
        $this->assertSame('1405-01-05', JalaliDate::parse('5 Zfirst 1405')->toJalali());
    }

    public function test_a_rule_does_not_change_the_one_it_comes_from(): void
    {
        $rule = JalaliRule::date();
        $other = $rule->message('No.')->layout('d/m/Y', 'Y.m.d');
        $passes = static fn (JalaliRule $rule, mixed $value): bool => validator(['d' => $value], ['d' => $rule])->passes();
        $this->assertSame([true, false], [$passes($rule, '1405/10/05'), $passes($other, '1405/10/05')]);
        $this->assertSame([true, true], [$passes($other, '05/10/1405'), $passes($other, '1405.10.05')]);
        $this->assertSame('No.', validator(['d' => 'x'], ['d' => $other])->errors()->first());
        $this->assertNotSame('No.', validator(['d' => 'x'], ['d' => $rule])->errors()->first());
    }

    public function test_the_language_of_a_message_with_digits(): void
    {
        $message = function (string $locale, JalaliRule|string $rule): string {
            app()->setLocale($locale);

            return validator(['d' => '1300-01-01'], ['d' => $rule])->errors()->first();
        };
        $this->travelToJalali('1405-10-05');
        foreach ([JalaliRule::maxAge(18), 'jalali_max_age:18'] as $rule) {
            $this->assertStringContainsString('۱۸', $message('fa', $rule));
            $this->assertStringContainsString('۱۸', $message('fa_IR', $rule));
            $this->assertStringContainsString('18', $message('en', $rule));
            $this->assertStringContainsString('18', $message('de', $rule));
        }
        $this->assertStringContainsString('۱۴۰۵/۱۰/۰۵', $message('fa', 'jalali_after:1405-10-05'));
        $this->assertStringContainsString('1405/10/05 14:30', $message('en', JalaliRule::after(self::at('1405-10-05 14:30'))));
    }

    public function test_directives_and_the_methods_behind_them(): void
    {
        $this->travelToJalali('1405-10-05 12:00');
        $time = self::at('1405-10-05 09:00');
        $data = ['time' => $time, 'carbon' => $time->toCarbon(), 'date' => $time->date, 'none' => null];
        foreach ([
            '@jdate($carbon)' => '5 دی 1405',
            "@jdate(\$carbon, 'Y/m/d H:i')" => '1405/10/05 09:00',
            "@jdate(\$date, 'j F', 'en')" => '5 Dey',
            '@jwords($date)' => 'شنبه پنجم دی یک هزار و چهارصد و پنج',
            '@jago($time)' => '3 ساعت قبل',
            "@jago(\$time, 'en')" => '3 hours ago',
            "@jdigits(jdate(\$time, 'Y/m/d'))" => '۱۴۰۵/۱۰/۰۵',
            '@jdigits(12)' => '۱۲',
            '[@jdate($none)@jwords($none)@jago($none)@jdigits($none)]' => '[]',
            "@jdate(\$date, '<\\b>')" => '&lt;b&gt;',
            'mail@jdate.ir' => 'mail@jdate.ir',
        ] as $view => $text) {
            $this->assertSame($text, trim(Blade::render($view, $data)), $view);
        }
        foreach (['jdate' => 'format', 'jwords' => 'formatWord', 'jago' => 'forHumans', 'jdigits' => 'toPersianDigits'] as $function => $method) {
            $this->assertSame($function($time), Jalali::$method($time));
        }
        $this->assertSame('', Jalali::format(''));
        $this->assertStringContainsString('\\'.Jalali::class.'::format(', Blade::compileString('@jdate($time)'));
    }

    /** Verta and morilog/jalali have functions of the same names, which the code of an application may call. */
    #[TestWith(['Morilog\Jalali\Jalalian', 'jdate'])]
    #[TestWith(['Hekmatinasser\Jalali\Jalali', 'jalali'])]
    #[TestWith(['Ariaieboy\Jalali\Jalali', 'jalali'])]
    public function test_functions_of_other_packages_stay(string $class, string $function): void
    {
        $code = 'namespace '.substr($class, 0, (int) strrpos($class, '\\')).' { class '.substr((string) strrchr($class, '\\'), 1).' {} } '
            .'namespace { require '.var_export(dirname(__DIR__).'/src/helpers.php', true).'; '
            .'echo implode(" ", array_filter(["jalali", "jdate", "jwords", "jago", "jdigits"], "function_exists")); }';
        $ours = array_diff(['jalali', 'jdate', 'jwords', 'jago', 'jdigits'], [$function]);
        $this->assertSame(implode(' ', $ours), shell_exec(escapeshellarg(PHP_BINARY).' -r '.escapeshellarg($code)));
    }

    /** Laravel Boost offers the skill in this directory to AI agents, when Composer's archive has it. */
    public function test_the_archive_has_the_skill(): void
    {
        $root = dirname(__DIR__, 2);
        $this->assertStringStartsWith("---\nname: laravel-jalali\ndescription: ", (string) file_get_contents("$root/resources/boost/skills/laravel-jalali/SKILL.md"));
        $this->assertStringContainsString("\n/resources -export-ignore\n", (string) file_get_contents("$root/.gitattributes"));
    }

    public function test_the_settings_are_read_once(): void
    {
        $reads = 0;
        Settings::use(static function () use (&$reads): array {
            $reads++;

            return ['weekend' => 'friday', 'timezone' => 'Asia/Tehran'];
        });
        $this->assertSame(0, $reads);
        $this->assertSame([true, false], [self::d(1405, 10, 11)->isWeekend(), self::d(1405, 10, 10)->isWeekend()]);
        JalaliDate::today()->startOfDay()->format('l');
        $this->assertSame(1, $reads);
    }

    public function test_the_time_zones_that_are_kept_have_a_limit(): void
    {
        for ($minute = 0; $minute < 1500; $minute++) {
            $timezone = sprintf('+%02d:%02d:%02d', $minute % 12, $minute % 60, intdiv($minute, 60));
            $this->assertSame($minute % 12, JalaliDateTime::from(0, $timezone)->hour);
        }
        $this->assertLessThanOrEqual(1000, count((new \ReflectionProperty(Settings::class, 'timezones'))->getValue()));
        $this->assertSame('Asia/Tehran', JalaliDateTime::from(0, 'aSIA/tehran')->timezone()->getName());
    }
}
