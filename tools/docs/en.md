## Install {#install}

> Add the package to an application in Laravel Go, Laravel Rust, or Laravel for PHP, and choose its time zone and language.

### Get the package {#get}

{{install}}

### Register it {#register}

An application lists its packages in one file: `bootstrap/app.go` in Laravel Go, and `src/app.rs` in Laravel Rust. Add the package there. Laravel for PHP finds it by itself:

{{register}}

### Settings {#settings}

These environment variables change its settings. None of them is required.

| Variable | Default | Sets |
| --- | --- | --- |
| `JALALI_TIMEZONE` | `Asia/Tehran` | The time zone that dates are shown and read in |
| `JALALI_LOCALE` | `fa` | The language of month names and phrases |
| `JALALI_DATE_FORMAT` | `Y-m-d` | How a date looks in JSON and as text |
| `JALALI_DATETIME_FORMAT` | `Y-m-d H:i:s` | How a date and time looks in JSON and as text |
| `JALALI_HOLIDAYS` | | A JSON file that [changes the holidays](../holidays/#change) |

<div class="note php">

In PHP, the time zone is the one of your application unless you set it, or `Asia/Tehran` when that is UTC. The settings are also in `config/jalali.php`, which `php artisan vendor:publish --tag=jalali-config` makes. The package reads them once, when a date first needs them.

</div>

### The weekend {#weekend}

The weekend is Thursday and Friday. Set other days in the same file that lists the package, or in `config/jalali.php` in PHP:

{{weekend}}

### Settings from a panel {#settings-using}

When an admin changes the settings in a panel, give the package a function that returns them. It is optional, and the settings above are the fallback:

{{settings-using}}

The package asks the function again and again, so a change applies without a restart of the server, Octane, or a queue worker:

- **PHP:** once in each request and each queue job, when a date first needs the settings. The function can read the database, which costs one query. A change applies to the next request or job. A command of yours that never ends calls `app()->forgetScopedInstances()` in its loop.
- **Go and Rust:** for each operation, such as formatting a date, so a change applies at once. The function reads what the application keeps in memory, as above, and can't use the package's dates itself.

A setting that is missing, `null`, or an empty text comes from the fallback. An empty list is used as it is, such as a weekend without days. When a setting can't be used, such as an unknown time zone, the error goes to the log and the whole answer is replaced by the fallback. Holidays that you [set in code](../holidays/#change) win over the ones from this function.

## Laravel Go {#go}

> Jalali (Shamsi, Persian) dates in a Golang application made with Laravel Go: install the package, then use it in a model, a form, and a query.

### Install it {#start}

{{install go}}

It needs Go 1.27 or newer and Laravel Go 0.5. List it in `bootstrap/app.go`, and it is ready:

{{register go}}

### Give a model a Jalali date {#model}

`jalali.Date` and `jalali.DateTime` are types for a model's fields. The database keeps ordinary Gregorian columns. [More about models](../models/)

{{model go}}

### Check a date in a form {#form}

[All the rules](../validation/#rules) read Persian and Latin digits.

{{form go}}

### Query a Jalali month {#month}

A month becomes a range of Gregorian dates, so the column's index is used. [More about queries](../queries/)

{{query go}}

### Convert and format {#convert}

{{to-jalali go}}

{{format go}}

The dates, their conversion, and their formatting also work in a Go program that isn't a Laravel application. [More about converting dates](../convert/)

Do you write Rust? See [Jalali dates in Rust](../rust/).

## Laravel Rust {#rust}

> Jalali (Shamsi, Persian) dates in a Rust application made with Laravel Rust: install the package, then use it in a model, a form, and a query.

### Install it {#start}

{{install rust}}

It needs Rust 1.99 or newer and Laravel Rust 0.5 to 0.7. List it in `src/app.rs`, and it is ready:

{{register rust}}

### Give a model a Jalali date {#model}

`JalaliDate` and `JalaliDateTime` are types for a model's fields. The database keeps ordinary Gregorian columns. [More about models](../models/)

{{model rust}}

### Check a date in a form {#form}

[All the rules](../validation/#rules) read Persian and Latin digits.

{{form rust}}

### Query a Jalali month {#month}

A month becomes a range of Gregorian dates, so the column's index is used. [More about queries](../queries/)

{{query rust}}

### Convert and format {#convert}

{{to-jalali rust}}

{{format rust}}

The dates, their conversion, and their formatting also work in a Rust program that isn't a Laravel application. There, add the package with one database feature, which Laravel needs to compile: `cargo add laravel-jalali --features database-sqlite`. [More about converting dates](../convert/)

Do you write Go? See [Jalali dates in Golang](../go/).

## Laravel PHP {#php}

> Jalali (Shamsi, Persian) dates in a Laravel application in PHP: install the package, then use it in a model, a form, a query, and a view.

### Install it {#start}

{{install php}}

It needs PHP 8.1 or newer, and Laravel 10, 11, 12, or 13. It adds no other package to your application, and Laravel finds it by itself. A request that shows no date doesn't load its calendar, languages, or holidays.

### Give a model a Jalali date {#model}

Name the type in the model's casts. It is the accessor and the mutator, and the database keeps ordinary Gregorian columns. [More about models](../models/)

{{model php}}

{{model-use php}}

### Check a date in a form {#form}

[All the rules](../validation/#rules) read Persian and Latin digits.

{{form php}}

### Query a Jalali month {#month}

A month becomes a range of Gregorian dates, so the column's index is used. [More about queries](../queries/)

{{query php}}

### Show it in Blade {#view}

{{view php}}

`@jdate`, `@jwords`, `@jago`, and `@jdigits` write the same as the functions of those names, and stay this package's when another one has a function named `jdate()`.

### Use it in Filament {#filament}

Filament's pickers work with Gregorian text, so tell each field how to read and write the model's Jalali date:

{{filament php}}

Filament's own picker shows a Gregorian calendar. For a Jalali one, install [ariaieboy/filament-jalali](https://github.com/ariaieboy/filament-jalali) and call `->jalali()` before these lines. A column in a table needs only a format:

{{filament-column php}}

### Convert and format {#convert}

{{to-jalali php}}

{{format php}}

The dates, their conversion, and their formatting also work in a PHP program that isn't a Laravel application. [More about converting dates](../convert/)

## Models {#models}

> Give a field a Jalali type. It is Shamsi in your code and Gregorian in the database.

### Fields {#fields}

There is no accessor or mutator to write. The field's type does both: it turns the column into a Jalali date when the model is read, and back when it is saved.

{{model}}

### Save and change {#save}

The database keeps ordinary Gregorian `DATE` and `TIMESTAMP` columns, so indexes, sorting, and the database's own date functions keep working.

{{model-use}}

<div class="note go">

Keep `CreatedAt` and `UpdatedAt` as `time.Time`. Laravel Go fills in only that type.

Keep the connection in UTC, as Laravel sets it. On PostgreSQL, a `timezone` in `DATABASE_URL` stores the wrong moment in a `timestamptz` column.

</div>

<div class="note php">

Compare a column with a date, not with Jalali text: `where('birthday', '>', JalaliDate::parse($text))`. Laravel casts the values that you save, but not those of `where`, `firstOrCreate`, `upsert`, or the `unique` rule, and Jalali text there would be read as a Gregorian year. As a string, `(string) $date` is Gregorian for the same reason. For text that people read, use `format()` or `toJalali()`.

</div>

### Dates that keep Laravel's type {#convert}

Convert a value where you show it:

{{convert}}

### JSON {#json}

A Jalali field is written as `"1405-10-05"` or `"1405-10-05 14:30:00"`, and read back from any form that parsing accepts. For fields with Laravel's own types:

{{json}}

## Validation {#validation}

> Refuse a day that doesn't exist, compare it with another field, or ask for a working day or an age.

### A form {#form}

{{form}}

Laravel checks a field's type before its rules, and says only that the field is invalid when the text isn't a date. In Go, `jrule.Field` says that it must be a valid Jalali date. In Rust, the `invalid` message does. In PHP, `JalaliRule::date()` does, and a rule that compares also accepts a date with a time, so add `date()` for a day alone. All messages come with Persian and Arabic translations.

### Rules {#rules}

| Rule | Requires |
| --- | --- |
| [[date() / Date / date()]] | A real Jalali date |
| [[datetime() / DateTime / dateTime()]] | A real Jalali date with a time |
| [[format(["d/m/Y"]) / Format("d/m/Y") / format('d/m/Y')]] | Text in one of the layouts |
| [[after(x) / After(x) / after(x)]] [[after_or_equal(x) / AfterOrEqual(x) / afterOrEqual(x)]] | A date after `x`, or from `x` |
| [[before(x) / Before(x) / before(x)]] [[before_or_equal(x) / BeforeOrEqual(x) / beforeOrEqual(x)]] | A date before `x`, or up to `x` |
| [[equal(x) / Equal(x) / equal(x)]] [[not_equal(x) / NotEqual(x) / notEqual(x)]] | The same date as `x`, or another |
| [[between(x, y) / Between(x, y) / between(x, y)]] | A date from `x` to `y` |
| [[after_today() / AfterToday / afterToday()]] [[today_or_after() / TodayOrAfter / todayOrAfter()]] | A date after today, or from today |
| [[before_today() / BeforeToday / beforeToday()]] [[today_or_before() / TodayOrBefore / todayOrBefore()]] | A date before today, or up to today |
| [[future() / Future / future()]] [[past() / Past / past()]] | A moment after or before now |
| [[working_day() / WorkingDay / workingDay()]] | A day that is neither in the weekend nor [a holiday](../holidays/) |
| [[min_age(18) / MinAge(18) / minAge(18)]] [[max_age(60) / MaxAge(60) / maxAge(60)]] | The birthday of someone of that age |

In PHP, each rule is a method of `JalaliRule`, and has a name for rules written as text: `jalali_after_or_equal:starts_on` for `JalaliRule::afterOrEqual('starts_on')`.

### What a rule compares with {#values}

`x` is another field ([["starts_on" / &f.StartsOn / 'starts_on']]), a date as text (`"1405/01/01"`), or a date. The rules read Persian and Arabic digits, and refuse a Gregorian date such as `2026-12-26`.

A date compares with a moment by its day. A field for a date and time that is sent as a date alone is its midnight, and is compared as that. In Go, use the `DateTime` rule on a `string` field, because a `jalali.DateTime` always has a time.

## Dates {#dates}

> Create, read, change, and compare dates, down to the last day of a leap year.

There are two types: a date, and a date with a time. Neither changes in place, so every method returns a new value.

### Create {#create}

{{create}}

### Read text {#parse}

{{parse}}

A weekday may be one word or two, as in پنجشنبه and پنج شنبه, and it isn't checked against the date. Text with a year from 1700 is refused, because it is a Gregorian date in the wrong field.

### Read the parts {#read}

{{read}}

### Change {#change}

{{change}}

### Compare {#compare}

A difference counts whole units, and is negative when the other date is earlier.

{{compare}}

### Now and today {#clock}

These follow the application's clock, so time travel in tests works.

{{clock}}

## Holidays {#holidays}

> Know Iran's official holidays, count working days, and change the list when a year's calendar does.

### Ask about a day {#ask}

{{holiday}}

A weekend isn't a holiday by itself. A working day is neither.

### Working days {#working-days}

{{working-days}}

### Which years {#years}

| Year | Holidays |
| --- | --- |
| 1403 | 27 |
| 1404 | 26 |
| 1405 | 26 |
| 1406 | 27 |

These are the days of each year's official calendar. Days off that the government announces during a year aren't in it. In any other year, only the holidays on a fixed Jalali day, such as Nowruz, are known, because the others follow the lunar calendar. [[holidays_known(1407) / HolidaysKnown(1407) / Jalali::holidaysKnown(1407)]] tells whether a year is complete.

### Change the list {#change}

Add a day off, or remove a holiday, without a new version of the package. Other days stay as they are.

Name a JSON file in `JALALI_HOLIDAYS`, such as `JALALI_HOLIDAYS=storage/holidays.json`. The application reads it when it starts:

```json
{
  "1406-02-05": "سالگرد شرکت",
  "1406-01-14": null
}
```

Or keep the days in your database, and pass them when the application starts and whenever they change:

{{set-holidays}}

Each call replaces the changes before it, and those of the file. The list belongs to the process, so when you run several servers, call it on each. In PHP, call it in the `boot` method of a service provider. It also takes a closure, which runs once in each request and queue job, when a date first asks for a holiday. It can read the database, and a change applies without a restart. In Go and Rust, [a function for the settings](../install/#settings-using) can return the holidays in the same way.

## Formatting {#formatting}

> Show a date in the layout, the digits, and the language that your readers expect.

### Show a date {#show}

{{format}}

### Layout letters {#letters}

A layout has the letters of PHP's `date`:

| Letters | Show |
| --- | --- |
| `Y` `y` | Year: 1405, 05. `Y` has four digits, as in 0999 |
| `m` `n` `F` `M` | Month: 01, 1, فروردین, فرو |
| `d` `j` `S` | Day: 05, 5, and its ordinal suffix |
| `l` `D` `w` `N` | Weekday: شنبه, ش, 0 to 6, 1 to 7 |
| `z` `W` `t` `L` | Day of the year from 1, week of the year, days in the month, 1 in a leap year |
| `Q` `q` | Season's name and number |
| `H` `G` `h` `g` `i` `s` | Hour, minute, and second |
| `A` `a` | قبل از ظهر, ق ظ |
| `v` `u` | Milliseconds and microseconds |
| `e` `T` `P` `O` `Z` | Time zone and its offset |
| `c` `r` `U` | ISO 8601, a full date with its offset, and Unix time |

A backslash keeps a letter as it is, and strftime's `%Y` and `%B` work too.

### Languages {#languages}

Persian, English, Dari, Arabic, Azerbaijani, Hazaragi, Kurdish, and Pashto are included. Dates use the package's language unless you name another, such as the request's:

{{request-language}}

[[register_locale / RegisterLocale / Jalali::registerLocale()]] adds a language of your own.

## Queries {#queries}

> Read one Jalali day, week, month, season, or year, and keep the use of the column's index.

A period is a Jalali day, week, month, quarter, or year. It becomes a range of Gregorian dates in the query, so the column's index is used.

### Records of a period {#period}

{{query}}

The type of the model's field says whether the column is a `DATE` or a `TIMESTAMP`. In PHP, its cast does: `JalaliDate::class` or `date` for a `DATE` column. For a query without a model, say it yourself: `within('shipped_on', date: true)`.

### A monthly report {#report}

Count a year's records by Jalali month, in one query:

{{count}}

For a sum or another report, take the months one by one:

{{months}}

## Views {#views}

> Print a Jalali date in a template, from any kind of value.

{{view}}

An empty date shows nothing.

<div class="note rust">

A view gets a `JalaliDateTime` as its text, so a `JALALI_DATETIME_FORMAT` without seconds or a year hides them from the filters too.

</div>

## Every method {#methods}

> The methods that the other pages don't show, with their names in Go, Rust, and PHP, and a real result.

The pages on [dates](../dates/), [formatting](../formatting/), [holidays](../holidays/), and [queries](../queries/) show the common methods with code. This page lists the others. A dash means that the language does it in another way, which the text says.

### Hours, minutes, and seconds {#time}

The examples start from `1405-10-05 14:30:45`.

| Go | Rust | PHP | |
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

### Starts and ends {#edges}

The examples start from `1405-10-05 14:30:45`, which is a Saturday.

| Go | Rust | PHP | |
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

### Differences and choices {#differences}

The examples compare `1405-10-05 14:30:45` with `1405-10-20 08:00:00`.

| Go | Rust | PHP | |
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

### Questions about today {#today}

These follow the application's clock, so they change with time travel in tests.

| Go | Rust | PHP | |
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

### Time zones and timestamps {#zones}

A date with a time is in the time zone of the settings unless you name another.

| Go | Rust | PHP | |
| --- | --- | --- | --- |
| `FromUnix` | `from_unix` | `JalaliDateTime::from` | From a Unix timestamp: `1798329600` is `1405-10-06 03:30:00` in Tehran |
| `AtIn` | `at_in` | — | A date at a time in a time zone that you name |
| `ParseIn` | `parse_in` | `JalaliDateTime::parse` | Read text in a time zone that you name. In PHP it is the second argument of `parse` |
| `ParseFormatIn` | `parse_format_in` | `JalaliDateTime::parseFormat` | The same for text with a layout. In PHP it is the third argument of `parseFormat` |
| `Location` | `time_zone` | `timezone` | The time zone of the value: `Asia/Tehran` |

### Periods {#periods}

A period runs from its start to just before its end, which is the form that a query needs.

| Go | Rust | PHP | |
| --- | --- | --- | --- |
| `DayPeriod` | `Period::day` | `Period::day` | One day: from `1405-10-05 00:00:00` until `1405-10-06 00:00:00` |
| `WeekPeriod` | `Period::week` | `Period::week` | The week of a date, from Saturday: from `1405-10-05 00:00:00` until `1405-10-12 00:00:00` |
| `QuarterPeriod` | `Period::quarter` | `Period::quarter` | A quarter of a year: winter 1405 has `89` days |
| `Start` | `start` | `start` | The first moment of the period |
| `Until` | `until` | `until` | The moment that the period ends before |
| `Contains` | `contains` | `contains` | Whether a date is in the period: Dey 1405 has 5 Dey, `true` |

### Words and digits {#words}

| Go | Rust | PHP | |
| --- | --- | --- | --- |
| `ToArabicDigits` | `to_arabic_digits` | `Jalali::toArabicDigits` | `1405/10/05` becomes `١٤٠٥/١٠/٠٥` |
| `FormatWordIn` | `format_word_in` | `formatWord` | A date in the words of another language: `five Dey one thousand four hundred five` in English. In PHP it is the second argument of `formatWord` |
| `DiffForHumansIn` | `diff_for_humans_in` | `forHumans` | The distance to another time in a language: `2 هفته قبل`, `2 weeks ago`. In PHP they are the arguments of `forHumans` |

## Tests {#testing}

> Fix the time in a test, and check the dates that your application shows.

{{testing}}

## Reliability {#reliability}

> What the package promises to a production system, and its answer at each edge of the calendar.

### Guarantees {#guarantees}

What a production system can count on:

- **No hidden state.** Dates never change in place, and a request's time zone and language are arguments. One request can't change the dates of another.
- **No silent surprises.** Creating or reading a day that isn't in the calendar is an error, never a neighbouring day. A Gregorian date in a Jalali field is refused.
- **Your data stays standard.** Columns are Gregorian `DATE` and `TIMESTAMP`, so reports, replicas, and other services read them without this package.
- **Checked in the open.** The tests run on SQLite, PostgreSQL, and MySQL, in Go, Rust, and PHP, for every push.

### The edges {#edges}

The edges of the calendar have one answer, the same in every language:

| | Result |
| --- | --- |
| A year after 1403/12/30 | 1404/12/29 |
| A month after 1405/06/31 | 1405/07/30 |
| Whole months from 30 Mehr to 1 Aban | 0 |
| Whole years from 1403/12/30 to 1404/12/29 | 1 |
| `1404/12/30` | An error: 1404 isn't a leap year |
| `2026-10-05` as a Jalali date | An error |
| A birthday on 30 Esfand, in a common year | 29 Esfand |
| 00:30 on a night when the clock skips an hour at midnight | 01:30 |
| A time that the clock shows twice | The first one |
| A day past 9378/10/10 | 9378/10/10 in Go and Rust, and an error in PHP |

## The calendar {#calendar}

> Convert any day, see which years are leap years, and learn how the package counts them.

### Convert a day {#convert}

{{board}}

### Leap years {#leap}

Leap years follow the 33-year cycle: 1399, 1403, then 1408, five years later. The dates are the same as ICU's Persian calendar from 1200 to 1501, which the tests check. After that, ICU makes 1503 a leap year and this package makes it 1502.

### Range {#range}

Dates run from 1-01-01 to 9378-10-10, which is 31 December 9999, the last day that a database holds. Arithmetic past either end stops there in Go and Rust, and throws an exception in PHP.

## Convert dates {#convert}

> Turn a Gregorian date into a Jalali one, or the other way round, in one line of Go, Rust, or PHP.

### Gregorian to Jalali {#to-jalali}

{{to-jalali}}

### Jalali to Gregorian {#to-gregorian}

{{to-gregorian}}

A day that isn't in the calendar, such as 1404/12/30, gives an error.

### Digits {#digits}

{{digits}}

Parsing reads all three kinds of digits, so text from a form needs no change before it.

### Leap years and month lengths {#leap}

{{leap}}

To convert a day by hand, use [the calendar](../calendar/).

## Move from morilog/jalali or Verta {#migrate}

> Replace morilog/jalali or hekmatinasser/verta in a Laravel application in PHP, one model at a time, with a table of each old call and its new one.

### Before you start {#start}

Your columns stay as they are, because all three packages keep Gregorian dates in the database. The old package can stay installed while you move, so there is no need to change everything at once. Use version 0.1.2 or newer: before it, the `jdate()` function of this package could take the place of morilog's.

{{install php}}

### Move one model at a time {#steps}

1. Choose a model, and [name its Jalali types](../models/) in its casts.
2. Its attribute isn't a Carbon any more. Call `toCarbon()` before Carbon's own methods, such as `diffForHumans()`. `verta($order->paid_at)` and `Jalalian::forge($order->paid_at)` still give the same date, so the views can wait. Replace `Jalalian::fromCarbon()` with `Jalalian::forge()`.
3. Change [the validation rules](#rules) of the model's forms.
4. After the last model, remove the old package with Composer.

While both are installed, `jdate()` is morilog's and `jalali()` is Verta's. These are always this package's:

{{migrate-view php}}

### From morilog/jalali {#morilog}

`$c` is a Carbon. A call without a class belongs to the object in the first row.

| morilog/jalali 3 | laravel-jalali |
| --- | --- |
| `jdate($c)`, `Jalalian::forge($c)`, `Jalalian::fromCarbon($c)` | `JalaliDateTime::from($c)` |
| `Jalalian::now()` | `JalaliDateTime::now()` |
| `new Jalalian(1405, 10, 5, 14, 30, 0)` | `JalaliDateTime::of(1405, 10, 5, 14, 30, 0)` |
| `Jalalian::fromFormat('Y/m/d', $text)` | `JalaliDateTime::parseFormat('Y/m/d', $text)` |
| `getYear()`, `getMonth()`, `getDay()` | `year`, `month`, `day` |
| `getMonthDays()`, `getDayOfYear()` | `daysInMonth()`, `dayOfYear()` |
| `getDayOfWeek()` | `weekday()->value` |
| `addMonths(3)`, `subDays(2)` | `addMonths(3)`, `addDays(-2)` |
| `getFirstDayOfWeek()`, `getFirstDayOfYear()` | `startOfWeek()`, `startOfYear()` |
| `lessThan($other)`, `greaterThan($other)`, `equalsTo($other)` | `isBefore($other)`, `isAfter($other)`, `equals($other)` |
| `toCarbon()`, `getTimestamp()` | `toCarbon()`, `timestamp()` |
| `CalendarUtils::toJalali(2026, 12, 26)` | `Jalali::toJalali(2026, 12, 26)` |
| `CalendarUtils::toGregorian(1405, 10, 5)` | `Jalali::toGregorian(1405, 10, 5)` |
| `CalendarUtils::checkDate(1405, 12, 30)` | `Jalali::isValidDate(1405, 12, 30)` |
| `CalendarUtils::strftime('%d %B %Y', $time)` | `JalaliDateTime::from($time)->format('%d %B %Y')` |
| `CalendarUtils::convertNumbers($text)` | `Jalali::toPersianDigits($text)` |
| `CalendarUtils::convertNumbers($text, true)` | `Jalali::toLatinDigits($text)` |

### From Verta {#verta}

| Verta 8 and 9 | laravel-jalali |
| --- | --- |
| `verta($c)`, `Verta::instance($c)` | `JalaliDateTime::from($c)` |
| `Verta::now()`, `Verta::tomorrow()` | `JalaliDateTime::now()`, `JalaliDate::tomorrow()` |
| `Verta::createJalali(1405, 10, 5, 14, 30, 0)` | `JalaliDateTime::of(1405, 10, 5, 14, 30, 0)` |
| `Verta::createJalaliDate(1405, 10, 5)` | `JalaliDate::of(1405, 10, 5)` |
| `Verta::parse($text)->toCarbon()` | `JalaliDateTime::parse($text)->toCarbon()` |
| `Verta::parseFormat('d/m/Y', $text)` | `JalaliDate::parseFormat('d/m/Y', $text)` |
| `formatDate()`, `formatDatetime()` | `format('Y-m-d')`, `format('Y-m-d H:i:s')` |
| `formatWord('l dS F')`, `formatGregorian('Y-m-d')` | `formatWord('l dS F')`, `formatGregorian('Y-m-d')` |
| `formatDifference()` | `forHumans()` |
| `dayOfWeek`, `dayOfYear`, `daysInMonth` | `weekday()->value`, `dayOfYear()`, `daysInMonth()` |
| `addMonth()`, `subDays(2)` | `addMonths(1)`, `addDays(-2)` |
| `startMonth()`, `endYear()` | `startOfMonth()`, `endOfYear()` |
| `month(1)`, `setTimeString('12:20')` | `withMonth(1)`, `withTimeString('12:20')` |
| `gt($other)`, `eq($other)`, `between($a, $b)` | `isAfter($other)`, `equals($other)`, `isBetween($a, $b)` |
| `diffDays($other)`, `diffMonths($other)` | `diffInDays($other)`, `diffInMonths($other)` |
| `Verta::isValidDate(1405, 12, 30)` | `Jalali::isValidDate(1405, 12, 30)` |
| `Verta::enToFaNumbers($text)`, `Verta::faToEnNumbers($text)` | `Jalali::toPersianDigits($text)`, `Jalali::toLatinDigits($text)` |

### Verta's validation rules {#rules}

| Verta | laravel-jalali |
| --- | --- |
| `jdate`, `jdate:Y/m/d` | `jalali_format:Y/m/d` |
| `jdatetime` | `jalali_format:Y/m/d H:i:s` |
| `jdate_equal`, `jdate_not_equal` | `jalali_equal`, `jalali_not_equal` |
| `jdate_after`, `jdate_after_equal` | `jalali_after`, `jalali_after_or_equal` |
| `jdate_before`, `jdate_before_equal` | `jalali_before`, `jalali_before_or_equal` |

The comparing rules also accept a time and the name of another field. Put `jalali_date` beside them to accept only a date.

### What answers differently {#differences}

|  | Before | Now |
| --- | --- | --- |
| Time zone | The Carbon's own | `Asia/Tehran`, or [the one you set](../install/#settings) |
| `addDays(1)` | Verta changes the object | Returns a new one: `$date = $date->addDays(1)` |
| `(string) $date` | Jalali text | Gregorian text for the database. `{{ $date }}` and `toJalali()` are Jalali |
| 30 Esfand 1403 and a year | Verta: 1 Farvardin 1405 | 29 Esfand 1404 |
| The start and end of a month | morilog keeps the time of day | 00:00:00 and 23:59:59 |
| An earlier date in `diffInDays()` | Verta: a positive number | A negative one |
| The letters `a` and `S` | morilog: ب.ظ and ام | ب ظ and م |
| A date in JSON | An object | `"1405-10-05 14:30:00"` |

## AI agents {#ai}

> Teach a coding agent, such as Claude Code, Cursor, or Codex, to use the package without guessing.

### Add the skill {#skill}

The package has a skill, which tells an agent its rules and its code. Add it to your application with:

```text
npx skills add spirket/laravel-jalali
```

In Laravel PHP with [Laravel Boost](https://laravel.com/docs/boost), `php artisan boost:install` lists it among the skills of your packages, where you choose it. Without Node, ask your agent to do it:

```text
Download https://raw.githubusercontent.com/spirket/laravel-jalali/main/.agents/skills/laravel-jalali/SKILL.md into .agents/skills/laravel-jalali/SKILL.md, list `laravel-jalali` under the Skills section of AGENTS.md if it isn't already there, and use it for every Jalali date in this application.
```

The skill has the rules of the package and its code in every language, which the tests run.

### Give it the whole guide {#llms}

- [llms.txt](https://spirket.github.io/laravel-jalali/llms.txt) lists the pages, each with a Markdown copy.
- [llms-full.txt](https://spirket.github.io/laravel-jalali/llms-full.txt) has the whole guide in one file, for an assistant without access to your project.

Every page also has a "Copy as Markdown" button on a wide screen.

### Change the package with an agent {#contribute}

The repository's [AGENTS.md](https://github.com/spirket/laravel-jalali/blob/main/AGENTS.md) explains its layout, checks, and rules. The [contribution guide](https://github.com/spirket/laravel-jalali/blob/main/CONTRIBUTING.md) says how a change gets in.

## Common questions {#questions}

> Short answers about names, databases, time zones, and Laravel for PHP.

### Is Jalali the same as Shamsi? {#names}

Yes. Jalali, Shamsi, Solar Hijri, and the Persian or Iranian calendar are names of one calendar, the official one of Iran. The year starts at Nowruz, in March.

### Does it work with Laravel for PHP? {#php}

Yes, with Laravel 10 to 13 on PHP 8.1 or newer: see [Jalali dates in Laravel for PHP](../php/). The three packages give the same answers, so an application can move from one language to another and keep its layouts and its database.

### I already use morilog/jalali or Verta {#other}

Both can stay installed while you [move one model at a time](../migrate/). The columns don't change.

### What does the database store? {#database}

An ordinary Gregorian `DATE` or `TIMESTAMP`. An application that already has such columns needs no migration: change the field's type in the model.

### Which databases are supported? {#databases}

SQLite, PostgreSQL, and MySQL. The tests run on all three.

### Can I use it without a model? {#alone}

Yes. The functions that [convert](../convert/), parse, and format a date need no database and no request.

### Why is my date one day off? {#time-zone}

A moment has a different date in another time zone: 22:00 UTC is already the next day in Tehran. The package shows moments in `Asia/Tehran` unless [the settings](../install/#settings) name another zone. A `DATE` column has no time zone, and never moves.

### Does it know Iran's public holidays? {#holidays}

Yes, those of 1403 to 1406, and you can [add or remove a day](../holidays/#change) without a new version of the package.
