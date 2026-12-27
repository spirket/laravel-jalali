# Every method of Laravel Jalali in PHP, Golang, and Rust

The methods that the other pages don't show, with their names in Go, Rust, and PHP, and a real result.

The pages on [dates](../dates/), [formatting](../formatting/), [holidays](../holidays/), and [queries](../queries/) show the common methods with code. This page lists the others. A dash means that the language does it in another way, which the text says.

## Hours, minutes, and seconds

The examples start from `1405-10-05 14:30:45`.

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `AddHours` | `add_hours` | `addHours` | Add 3 hours: `1405-10-05 17:30:45` |
| `AddMinutes` | `add_minutes` | `addMinutes` | Add 45 minutes: `1405-10-05 15:15:45` |
| `AddSeconds` | `add_seconds` | `addSeconds` | Add 30 seconds: `1405-10-05 14:31:15` |
| `AddWeeks` | `add_weeks` | `addWeeks` | Add 2 weeks: `1405-10-19 14:30:45`. A date has it too |
| `WithTime` | `with_time` | `withTime` | Set the time to 9:00:00: `1405-10-05 09:00:00` |
| `WithTimeString` | `with_time_string` | `withTimeString` | Set the time from the text `09:15`: `1405-10-05 09:15:00` |
| `WithHour` | — | `withHour` | Set only the hour to 9: `1405-10-05 09:30:45` |
| `WithMinute` | — | `withMinute` | Set only the minute to 0: `1405-10-05 14:00:45` |
| `WithSecond` | — | `withSecond` | Set only the second to 0: `1405-10-05 14:30:00` |
| `WithDate` | `with_date` | `withDate` | Keep the time on another day, 1 Farvardin 1406: `1406-01-01 14:30:45` |
| `WithYear` | `with_year` | `withYear` | Set the year to 1406: `1406-10-05 14:30:45` |
| `WithMonth` | `with_month` | `withMonth` | Set the month to 12: `1405-12-05 14:30:45`. A day that the month doesn't have becomes its last day: 31 Shahrivar becomes `1405-12-29` |
| `Hour` | `hour` | `$time->hour` | The hour: `14` |
| `Minute` | `minute` | `$time->minute` | The minute: `30` |
| `Second` | `second` | `$time->second` | The second: `45` |

## Starts and ends

The examples start from `1405-10-05 14:30:45`, which is a Saturday.

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `StartOfMinute` | `start_of_minute` | `startOfMinute` | `1405-10-05 14:30:00` |
| `EndOfMinute` | `end_of_minute` | `endOfMinute` | `1405-10-05 14:30:59` |
| `StartOfHour` | `start_of_hour` | `startOfHour` | `1405-10-05 14:00:00` |
| `EndOfHour` | `end_of_hour` | `endOfHour` | `1405-10-05 14:59:59` |
| `StartOfDay` | `start_of_day` | `startOfDay` | `1405-10-05 00:00:00` |
| `EndOfDay` | `end_of_day` | `endOfDay` | `1405-10-05 23:59:59` |
| `StartOfWeek` | `start_of_week` | `startOfWeek` | The Saturday of the week: `1405-10-05` |
| `EndOfWeek` | `end_of_week` | `endOfWeek` | The Friday of the week: `1405-10-11` |
| `StartOfMonth` | `start_of_month` | `startOfMonth` | `1405-10-01` |
| `EndOfQuarter` | `end_of_quarter` | `endOfQuarter` | The last day of the winter: `1405-12-29` |
| `StartOfYear` | `start_of_year` | `startOfYear` | `1405-01-01` |
| `DaysInYear` | `days_in_year` | `Jalali::daysInYear` | `366` for 1403, which is a leap year, and `365` for 1405 |

## Differences and choices

The examples compare `1405-10-05 14:30:45` with `1405-10-20 08:00:00`.

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `DiffInHours` | `diff_in_hours` | `diffInHours` | Whole hours to the other time: `353` |
| `DiffInMinutes` | `diff_in_minutes` | `diffInMinutes` | `21209` |
| `DiffInSeconds` | `diff_in_seconds` | `diffInSeconds` | `1272555` |
| `DiffInYears` | `diff_in_years` | `diffInYears` | Whole years: from 14 Khordad 1380 to 5 Dey 1405 is `25` |
| `Min` | `Ord::min` | `min` | The earlier of the two: `1405-10-05 14:30:45` |
| `Max` | `Ord::max` | `max` | The later of the two: `1405-10-20 08:00:00` |
| `Closest` | `closest` | `closest` | The nearer of two other times |
| `Farthest` | `farthest` | `farthest` | The farther of two other times |
| `IsSameDay` | `is_same_day` | `isSameDay` | Whether two times are on one day |
| `IsSameMonth` | `is_same_month` | `isSameMonth` | Whether two dates are in one month of one year |
| `IsSameAs` | `is_same_as` | `isSameAs` | Whether two times format to the same text. With `Y/m`, the two above are the same: `true` |

## Questions about today

These follow the application's clock, so they change with time travel in tests.

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `Tomorrow` | `tomorrow` | `tomorrow` | The date of tomorrow |
| `Yesterday` | `yesterday` | `yesterday` | The date of yesterday |
| `IsTomorrow` | `is_tomorrow` | `isTomorrow` | Whether the date is tomorrow |
| `IsYesterday` | `is_yesterday` | `isYesterday` | Whether the date is yesterday |
| `IsFuture` | `is_future` | `isFuture` | Whether it is after now |
| `IsCurrentMonth` | `is_current_month` | `isCurrentMonth` | Whether it is in this month |
| `IsCurrentYear` | `is_current_year` | `isCurrentYear` | Whether it is in this year |
| `IsLastWeek` | `is_last_week` | `isLastWeek` | Whether it is in the week before this one |
| `IsLastMonth` | `is_last_month` | `isLastMonth` | Whether it is in the month before this one |
| `IsLastYear` | `is_last_year` | `isLastYear` | Whether it is in the year before this one |
| `IsNextWeek` | `is_next_week` | `isNextWeek` | Whether it is in the week after this one |
| `IsNextYear` | `is_next_year` | `isNextYear` | Whether it is in the year after this one |
| `IsWeekend` | `is_weekend` | `isWeekend` | Whether the day is in the weekend of the settings: `true` for Friday 4 Dey 1405 |
| `IsWeekday` | `is_weekday` | `isWeekday` | The opposite of the one above: `true` for Saturday 5 Dey 1405 |
| `IsValidTime` | `is_valid_time` | `Jalali::isValidTime` | Whether an hour, a minute, and a second make a time: `false` for 24:00:00 |

## Time zones and timestamps

A date with a time is in the time zone of the settings unless you name another.

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `FromUnix` | `from_unix` | `JalaliDateTime::from` | From a Unix timestamp: `1798329600` is `1405-10-06 03:30:00` in Tehran |
| `AtIn` | `at_in` | — | A date at a time in a time zone that you name |
| `ParseIn` | `parse_in` | `JalaliDateTime::parse` | Read text in a time zone that you name. In PHP it is the second argument of `parse` |
| `ParseFormatIn` | `parse_format_in` | `JalaliDateTime::parseFormat` | The same for text with a layout. In PHP it is the third argument of `parseFormat` |
| `Location` | `time_zone` | `timezone` | The time zone of the value: `Asia/Tehran` |

## Periods

A period runs from its start to just before its end, which is the form that a query needs.

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `DayPeriod` | `Period::day` | `Period::day` | One day: from `1405-10-05 00:00:00` until `1405-10-06 00:00:00` |
| `WeekPeriod` | `Period::week` | `Period::week` | The week of a date, from Saturday: from `1405-10-05 00:00:00` until `1405-10-12 00:00:00` |
| `QuarterPeriod` | `Period::quarter` | `Period::quarter` | A quarter of a year: winter 1405 has `89` days |
| `Start` | `start` | `start` | The first moment of the period |
| `Until` | `until` | `until` | The moment that the period ends before |
| `Contains` | `contains` | `contains` | Whether a date is in the period: Dey 1405 has 5 Dey, `true` |

## Words and digits

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `ToArabicDigits` | `to_arabic_digits` | `Jalali::toArabicDigits` | `1405/10/05` becomes `١٤٠٥/١٠/٠٥` |
| `FormatWordIn` | `format_word_in` | `formatWord` | A date in the words of another language: `five Dey one thousand four hundred five` in English. In PHP it is the second argument of `formatWord` |
| `DiffForHumansIn` | `diff_for_humans_in` | `forHumans` | The distance to another time in a language: `2 هفته قبل`, `2 weeks ago`. In PHP they are the arguments of `forHumans` |

