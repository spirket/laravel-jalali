## Installation {#install}

> Add the package to an application in Laravel for PHP, Laravel Go, or Laravel Rust, and choose its time zone and language.

### Installing the package {#get}

Install the package in your application:

{{install}}

### Registering the package {#register}

In Go and Rust, add the package to the list of your application, in `bootstrap/app.go` or `src/app.rs`. In PHP, Laravel discovers the package, and nothing else is needed:

{{register}}

### Configuration {#settings}

The package works without any configuration. To change a default, set its variable in `.env`:

| Variable | Default | Description |
| --- | --- | --- |
| `JALALI_TIMEZONE` | `Asia/Tehran` | The time zone that dates are shown and read in |
| `JALALI_LOCALE` | `fa` | The language of month names and phrases |
| `JALALI_DATE_FORMAT` | `Y-m-d` | How a date looks in JSON and as text |
| `JALALI_DATETIME_FORMAT` | `Y-m-d H:i:s` | How a date and time looks in JSON and as text |
| `JALALI_HOLIDAYS` | | A JSON file that [changes the holidays](../holidays/#change) |

<div class="note php">

In PHP, the default time zone is the time zone of your application, or `Asia/Tehran` if that is UTC. To publish the configuration file `config/jalali.php`, run `php artisan vendor:publish --tag=jalali-config`. The package reads the settings once, when a date first needs them.

</div>

### The weekend {#weekend}

The default weekend is Thursday and Friday. To change it, set the days where you register the package, or in `config/jalali.php` in PHP:

{{weekend}}

### Settings from your database {#settings-using}

To let an admin change the settings in a panel, give the package a function that returns them. The settings above are then the fallback:

{{settings-using}}

A change applies without a restart of the server, Octane, or a queue worker:

- **PHP:** the package calls the function once in each request and each queue job, when a date first needs the settings. The function may read the database, which costs one query. A change applies to the next request or job. In a command that never ends, call `app()->forgetScopedInstances()` in the loop.
- **Go and Rust:** the package calls the function for each operation, such as formatting a date, so a change applies at once. The function must read the settings from memory, as in the example, and must not use the package's dates.

- A setting that is missing, `null`, or an empty string comes from the fallback. An empty list is a value, such as a weekend without days.
- If a setting is invalid, such as an unknown time zone, the error goes to the log and the package uses the fallback for all the settings.
- Holidays that you [set in code](../holidays/#change) take priority over the holidays from this function.

## Laravel Go {#go}

> Jalali (Shamsi, Persian) dates in a Golang application made with Laravel Go: install the package, then use it in a model, a form, and a query.

### Installation {#start}

{{install go}}

The package requires Go 1.27 or newer and Laravel Go 0.5. Register it in `bootstrap/app.go`:

{{register go}}

### Adding a Jalali date to a model {#model}

`jalali.Date` and `jalali.DateTime` are types for a model's fields. The database keeps ordinary Gregorian columns. [More about models](../models/)

{{model go}}

### Validating a date {#form}

The validation rules read Persian and Latin digits. See [all the rules](../validation/#rules).

{{form go}}

### Querying a Jalali month {#month}

A Jalali month becomes a range of Gregorian dates in the query, so the database can use the index of the column. [More about queries](../queries/)

{{query go}}

### Converting and formatting {#convert}

Convert a value of Go to a Jalali date:

{{to-jalali go}}

Then format the date for your readers:

{{format go}}

The dates, their conversion, and their formatting also work in a Go program that isn't a Laravel application. [More about converting dates](../convert/)

Do you write Rust? See [Jalali dates in Rust](../rust/).

## Laravel Rust {#rust}

> Jalali (Shamsi, Persian) dates in a Rust application made with Laravel Rust: install the package, then use it in a model, a form, and a query.

### Installation {#start}

{{install rust}}

The package requires Rust 1.99 or newer and Laravel Rust 0.5 to 0.7. Register it in `src/app.rs`:

{{register rust}}

### Adding a Jalali date to a model {#model}

`JalaliDate` and `JalaliDateTime` are types for a model's fields. The database keeps ordinary Gregorian columns. [More about models](../models/)

{{model rust}}

### Validating a date {#form}

The validation rules read Persian and Latin digits. See [all the rules](../validation/#rules).

{{form rust}}

### Querying a Jalali month {#month}

A Jalali month becomes a range of Gregorian dates in the query, so the database can use the index of the column. [More about queries](../queries/)

{{query rust}}

### Converting and formatting {#convert}

Convert a value of Rust to a Jalali date:

{{to-jalali rust}}

Then format the date for your readers:

{{format rust}}

The dates, their conversion, and their formatting also work in a Rust program that isn't a Laravel application. There, add the package with one database feature, which Laravel needs to compile: `cargo add laravel-jalali --features database-sqlite`. [More about converting dates](../convert/)

Do you write Go? See [Jalali dates in Golang](../go/).

## Laravel PHP {#php}

> Jalali (Shamsi, Persian) dates in a Laravel application in PHP: install the package, then use it in a model, a form, a query, and a view.

### Installation {#start}

{{install php}}

The package requires PHP 8.1 or newer and Laravel 10, 11, 12, or 13. It has no other dependency, and Laravel discovers it. A request that shows no date doesn't load the calendar, the languages, or the holidays.

### Adding a Jalali date to a model {#model}

Add the type to the casts of the model. You don't need an accessor or a mutator, and the database keeps ordinary Gregorian columns. [More about models](../models/)

{{model php}}

The attribute is then a Jalali date when you read it and when you set it:

{{model-use php}}

### Validating a date {#form}

The validation rules read Persian and Latin digits. See [all the rules](../validation/#rules).

{{form php}}

### Querying a Jalali month {#month}

A Jalali month becomes a range of Gregorian dates in the query, so the database can use the index of the column. [More about queries](../queries/)

{{query php}}

### Showing a date in Blade {#view}

Use the package's directives and functions in your views:

{{view php}}

The directives `@jdate`, `@jwords`, `@jago`, and `@jdigits` have the same output as the functions of those names. If another package also has a function named `jdate()`, the directives still belong to this package.

### Using Filament {#filament}

Filament's date pickers work with Gregorian text. Tell each field how to read and write the Jalali date of the model:

{{filament php}}

Filament's own picker shows a Gregorian calendar. For a Jalali one, install [ariaieboy/filament-jalali](https://github.com/ariaieboy/filament-jalali) and call `->jalali()` before these lines. A column in a table needs only a format:

{{filament-column php}}

### Converting and formatting {#convert}

Convert a Carbon to a Jalali date:

{{to-jalali php}}

Then format the date for your readers:

{{format php}}

The dates, their conversion, and their formatting also work in a PHP program that isn't a Laravel application. [More about converting dates](../convert/)

## Models {#models}

> Use Jalali dates in your models, and keep Gregorian dates in the database.

### Defining fields {#fields}

Give a field a Jalali type. The type converts the column to a Jalali date when the model is read, and back to a Gregorian date when it is saved, so you don't need an accessor or a mutator:

{{model}}

### Saving and changing dates {#save}

Set the field to a Jalali date and save the model. The database keeps ordinary Gregorian `DATE` and `TIMESTAMP` columns, so indexes, sorting, and the date functions of the database keep working:

{{model-use}}

<div class="note go">

Keep `CreatedAt` and `UpdatedAt` as `time.Time`, because Laravel Go fills in only that type.

Keep the connection in UTC, as Laravel sets it. On PostgreSQL, a `timezone` in `DATABASE_URL` stores the wrong moment in a `timestamptz` column.

</div>

<div class="note php">

Compare a column with a date, not with Jalali text: `where('birthday', '>', JalaliDate::parse($text))`. Laravel casts the values that you save, but not those of `where`, `firstOrCreate`, `upsert`, or the `unique` rule, and Jalali text there would be read as a Gregorian year. As a string, `(string) $date` is Gregorian for the same reason. For text that people read, use `format()` or `toJalali()`.

</div>

### Converting fields of other types {#convert}

If a field keeps Laravel's own date type, convert the value where you show it:

{{convert}}

### JSON {#json}

In JSON, a Jalali field is `"1405-10-05"` or `"1405-10-05 14:30:00"`. The package reads every form that [parsing](../dates/#parse) accepts. To get Jalali dates from fields that keep Laravel's own types, convert the whole value:

{{json}}

## Validation {#validation}

> Validate Jalali dates from a form, compare them with other fields, and check for a working day or an age.

### Validating a form {#form}

Add the rules of the package to the fields of your form:

{{form}}

Every message has a Persian and an Arabic translation. If the text isn't a date, the message must say so:

- **Go:** Laravel checks the type of a field before its rules, and its message says only that the field is invalid. Use `jrule.Field` to say that it must be a valid Jalali date.
- **Rust:** set the `invalid` message for the same purpose.
- **PHP:** use `JalaliRule::date()`. A rule that compares also accepts a date with a time, so add `date()` to accept only a day.

### Available rules {#rules}

| Rule | The value must be |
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

### Values to compare with {#values}

In the rules above, `x` may be another field ([["starts_on" / &f.StartsOn / 'starts_on']]), a date as text (`"1405/01/01"`), or a date. The rules read Persian and Arabic digits, and refuse a Gregorian date such as `2026-12-26`.

A date is compared with a moment by its day. If a field for a date and time receives only a date, its time is midnight. In Go, use the `DateTime` rule on a `string` field, because a `jalali.DateTime` always has a time.

## Dates {#dates}

> Create, read, change, and compare dates, down to the last day of a leap year.

The package has two types: a date, and a date with a time. Neither changes in place, so every method returns a new value.

### Creating dates {#create}

Create a date from its year, month, and day. A day that isn't in the calendar is an error:

{{create}}

### Parsing text {#parse}

Parse text that a person typed, in the common layouts or in a layout that you name:

{{parse}}

A weekday may be one word or two, as in پنجشنبه and پنج شنبه, and the package doesn't check it against the date. Text with a year of 1700 or later is an error, because it is a Gregorian date in the wrong field.

### Reading the parts of a date {#read}

Read the year, the month, the weekday, and other facts of a date:

{{read}}

### Changing dates {#change}

Add or subtract time, or go to the start or the end of a period:

{{change}}

### Comparing dates {#compare}

Compare two dates, or get the difference between them. A difference counts whole units, and is negative if the other date is earlier:

{{compare}}

### Getting the current date {#clock}

These methods follow the clock of your application, so you can fix the time in [a test](../testing/):

{{clock}}

## Holidays {#holidays}

> Check Iran's official holidays, count working days, and change the list when you need to.

### Checking a day {#ask}

Check whether a day is an official holiday, and read the name of the occasion:

{{holiday}}

A weekend isn't a holiday by itself. A working day is neither a weekend nor a holiday.

### Counting working days {#working-days}

Count the working days between two dates, or add working days to a date:

{{working-days}}

Before you count working days in 1407 or later, check that the package [knows the holidays of that year](#years). Without them, the lunar holidays, such as Eid al-Fitr, count as working days, so a due date that you calculate can be a few days too early.

### Supported years {#years}

The package has the complete list of these years:

| Year | Holidays |
| --- | --- |
| 1403 | 27 |
| 1404 | 26 |
| 1405 | 26 |
| 1406 | 27 |

The list follows the official calendar of each year. It doesn't have the days off that the government announces during a year. For any other year, the package knows only the holidays on a fixed Jalali day, such as Nowruz, because the others follow the lunar calendar. To check whether the list of a year is complete, call [[holidays_known(1407) / HolidaysKnown(1407) / Jalali::holidaysKnown(1407)]].

### Changing the list {#change}

You may add a day off or remove a holiday without a new version of the package. The other days don't change.

To use a JSON file, set its path in `JALALI_HOLIDAYS`, such as `JALALI_HOLIDAYS=storage/holidays.json`. The application reads the file when it starts:

```json
{
  "1406-02-05": "سالگرد شرکت",
  "1406-01-14": null
}
```

To keep the days in your database, pass them to the package when the application starts and whenever they change:

{{set-holidays}}

- Each call replaces the earlier changes, and the changes of the file.
- The list belongs to the process. If you have several servers, make the call on each of them.
- **PHP:** make the call in the `boot` method of a service provider. You may also pass a closure, which runs once in each request and each queue job, when a date first needs the holidays. The closure may read the database, and a change applies without a restart.
- **Go and Rust:** [the function for the settings](../install/#settings-using) may return the holidays too. It runs for each operation, so pass a list of more than a few days with `SetHolidays` or `set_holidays` as above.

## Formatting {#formatting}

> Show a date in the layout, the digits, and the language that your readers expect.

### Formatting a date {#show}

Format a date with a layout, in words, or as the time that has passed:

{{format}}

### Layout letters {#letters}

A layout uses the same letters as PHP's `date` function:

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

A backslash before a letter keeps the letter as it is. The letters of strftime, such as `%Y` and `%B`, also work.

### Languages {#languages}

The package has Persian, English, Dari, Arabic, Azerbaijani, Hazaragi, Kurdish, and Pashto. A date uses the language in the [configuration](../install/#settings), unless you name another one, such as the language of the request:

{{request-language}}

To add another language, call [[register_locale / RegisterLocale / Jalali::registerLocale()]].

## Queries {#queries}

> Read the records of one Jalali day, week, month, quarter, or year, and use the index of the column.

A period is a Jalali day, week, month, quarter, or year. In the query, it becomes a range of Gregorian dates, so the database can use the index of the column.

### Filtering by a period {#period}

Create a period and use it as a condition of the query:

{{query}}

The type of the field in the model tells the package whether the column is a `DATE` or a `TIMESTAMP`. In PHP, the cast does this: `JalaliDate::class` or `date` for a `DATE` column. In a query without a model, tell the package yourself: `within('shipped_on', date: true)`.

### Building a monthly report {#report}

Count the records of a year by Jalali month, in one query:

{{count}}

For a sum or another report, go through the months one by one:

{{months}}

## Views {#views}

> Show a Jalali date in a template, from any type of date.

Use the filters or the functions of the package in your templates:

{{view}}

An empty date has no output.

<div class="note rust">

A view receives a `JalaliDateTime` as text. If your `JALALI_DATETIME_FORMAT` has no seconds or no year, the filters can't show them either.

</div>

## Every method {#methods}

> The methods that the other pages don't show, with their names in Go, Rust, and PHP, and a real result.

The pages on [dates](../dates/), [formatting](../formatting/), [holidays](../holidays/), and [queries](../queries/) show the common methods with code. This page lists the others. A dash means that the language does it in another way, which the text says.

### Hours, minutes, and seconds {#time}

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

### Starts and ends {#edges}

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

### Differences and choices {#differences}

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

### Questions about today {#today}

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

### Time zones and timestamps {#zones}

A date with a time is in the time zone of the settings unless you name another.

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `FromUnix` | `from_unix` | `JalaliDateTime::from` | From a Unix timestamp: `1798329600` is `1405-10-06 03:30:00` in Tehran |
| `AtIn` | `at_in` | — | A date at a time in a time zone that you name |
| `ParseIn` | `parse_in` | `JalaliDateTime::parse` | Read text in a time zone that you name. In PHP it is the second argument of `parse` |
| `ParseFormatIn` | `parse_format_in` | `JalaliDateTime::parseFormat` | The same for text with a layout. In PHP it is the third argument of `parseFormat` |
| `Location` | `time_zone` | `timezone` | The time zone of the value: `Asia/Tehran` |

### Periods {#periods}

A period runs from its start to just before its end, which is the form that a query needs.

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `DayPeriod` | `Period::day` | `Period::day` | One day: from `1405-10-05 00:00:00` until `1405-10-06 00:00:00` |
| `WeekPeriod` | `Period::week` | `Period::week` | The week of a date, from Saturday: from `1405-10-05 00:00:00` until `1405-10-12 00:00:00` |
| `QuarterPeriod` | `Period::quarter` | `Period::quarter` | A quarter of a year: winter 1405 has `89` days |
| `Start` | `start` | `start` | The first moment of the period |
| `Until` | `until` | `until` | The moment that the period ends before |
| `Contains` | `contains` | `contains` | Whether a date is in the period: Dey 1405 has 5 Dey, `true` |

### Words and digits {#words}

| Go | Rust | PHP | Result |
| --- | --- | --- | --- |
| `ToArabicDigits` | `to_arabic_digits` | `Jalali::toArabicDigits` | `1405/10/05` becomes `١٤٠٥/١٠/٠٥` |
| `FormatWordIn` | `format_word_in` | `formatWord` | A date in the words of another language: `five Dey one thousand four hundred five` in English. In PHP it is the second argument of `formatWord` |
| `DiffForHumansIn` | `diff_for_humans_in` | `forHumans` | The distance to another time in a language: `2 هفته قبل`, `2 weeks ago`. In PHP they are the arguments of `forHumans` |

## Testing {#testing}

> Fix the time in a test, and check the dates that your application shows.

The package follows the clock of your application, so Laravel's own time helpers also change the Jalali date:

{{testing}}

## Reliability {#reliability}

> What the package guarantees, and its result at each edge of the calendar.

### Guarantees {#guarantees}

- **No shared state:** dates never change in place, and the time zone and the language of a request are arguments. One request can't change the dates of another.
- **No silent corrections:** creating or reading a day that isn't in the calendar is an error, never a neighbouring day. A Gregorian date in a Jalali field is refused.
- **Standard data:** columns are Gregorian `DATE` and `TIMESTAMP`, so reports, replicas, and other services read them without this package.
- **Public tests:** the tests run on SQLite, PostgreSQL, and MySQL, in Go, Rust, and PHP, for every push.

### Edge cases {#edges}

Each edge of the calendar has one result, and it is the same in every language:

| Case | Result |
| --- | --- |
| One year after 1403/12/30 | 1404/12/29 |
| One month after 1405/06/31 | 1405/07/30 |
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

### Converting a day {#convert}

Choose a day to see it in both calendars, or type a date to convert it:

{{board}}

### Leap years {#leap}

Leap years follow the 33-year cycle: 1399, 1403, then 1408, five years later. The dates are the same as ICU's Persian calendar from 1200 to 1501, which the tests check. After that, ICU makes 1503 a leap year and this package makes it 1502.

### Supported range {#range}

Dates run from 1-01-01 to 9378-10-10, which is 31 December 9999, the last day that a database can store. Arithmetic past either end stops there in Go and Rust, and throws an exception in PHP.

You can store 31 December 9999 for a record without an end, such as a subscription that never expires. A period that ends on that day includes those records. If the column holds the last seconds of that day in UTC, the year in Tehran has already changed, and the package still shows 9378-10-10.

## Convert dates {#convert}

> Convert a Gregorian date to a Jalali date, or a Jalali date to a Gregorian one, in one line of code.

### Converting Gregorian to Jalali {#to-jalali}

Convert a date type of the language, or the numbers of a Gregorian date:

{{to-jalali}}

### Converting Jalali to Gregorian {#to-gregorian}

Convert a Jalali date back to a date type of the language, or to numbers:

{{to-gregorian}}

A day that isn't in the calendar, such as 1404/12/30, is an error.

### Converting digits {#digits}

Convert the digits of a text between Latin, Persian, and Arabic:

{{digits}}

Parsing reads all three kinds of digits, so you don't need to convert text from a form first.

### Checking leap years and month lengths {#leap}

Check whether a year is a leap year, whether a date exists, and how many days a month has:

{{leap}}

To convert one day without code, use [the calendar](../calendar/).

## Migrating from morilog/jalali or Verta {#migrate}

> Replace morilog/jalali or hekmatinasser/verta in a Laravel application in PHP, one model at a time, with a table of each old call and its replacement.

### Before you start {#start}

Your columns don't change, because all three packages keep Gregorian dates in the database. The old package can stay installed while you migrate, so you don't need to change everything at once. Use version 0.1.2 or newer. In older versions, the `jdate()` function of this package could replace the one of morilog.

{{install php}}

### Migrating one model at a time {#steps}

1. Choose a model, and add [the Jalali types](../models/) to its casts.
2. The attribute is no longer a Carbon. Call `toCarbon()` before Carbon's own methods, such as `diffForHumans()`. `verta($order->paid_at)` and `Jalalian::forge($order->paid_at)` still give the same date, so you can change the views later. Replace `Jalalian::fromCarbon()` with `Jalalian::forge()`.
3. Replace [the validation rules](#rules) in the forms of the model.
4. After the last model, remove the old package with Composer.

While both packages are installed, `jdate()` belongs to morilog and `jalali()` belongs to Verta. These always belong to this package:

{{migrate-view php}}

### Replacing morilog/jalali calls {#morilog}

In this table, `$c` is a Carbon. A call without a class is a method of the object in the first row.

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

### Replacing Verta calls {#verta}

This table has the calls of Verta 8 and 9, with the same names for the values:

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

### Replacing Verta rules {#rules}

Replace the names of the rules where they are written as text:

| Verta | laravel-jalali |
| --- | --- |
| `jdate`, `jdate:Y/m/d` | `jalali_format:Y/m/d` |
| `jdatetime` | `jalali_format:Y/m/d H:i:s` |
| `jdate_equal`, `jdate_not_equal` | `jalali_equal`, `jalali_not_equal` |
| `jdate_after`, `jdate_after_equal` | `jalali_after`, `jalali_after_or_equal` |
| `jdate_before`, `jdate_before_equal` | `jalali_before`, `jalali_before_or_equal` |

The rules that compare also accept a time and the name of another field. To accept only a date, add `jalali_date`.

### Different results {#differences}

These calls exist in both packages, but have another result here:

| Case | Before | Now |
| --- | --- | --- |
| Time zone | The Carbon's own | `Asia/Tehran`, or [the one you set](../install/#settings) |
| `addDays(1)` | Verta changes the object | Returns a new one: `$date = $date->addDays(1)` |
| `(string) $date` | Jalali text | Gregorian text for the database. `{{ $date }}` and `toJalali()` are Jalali |
| One year after 30 Esfand 1403 | Verta: 1 Farvardin 1405 | 29 Esfand 1404 |
| The start and end of a month | morilog keeps the time of day | 00:00:00 and 23:59:59 |
| An earlier date in `diffInDays()` | Verta: a positive number | A negative one |
| The letters `a` and `S` | morilog: ب.ظ and ام | ب ظ and م |
| A date in JSON | An object | `"1405-10-05 14:30:00"` |

## Upgrading {#upgrade}

> Check how Laravel Jalali releases affect holiday rules and date handling before upgrading your application.

The [changelog](https://github.com/spirket/laravel-jalali/blob/main/CHANGELOG.md) has every change. These versions need a change in your application:

### Upgrading to 0.3 {#to-three}

In PHP, the closure that you give to `Jalali::setHolidays` now runs once in each request and each queue job that needs the holidays. In older versions, it ran once in the life of the process. If the closure reads the database, it now costs one query in each request that needs the holidays. You may cache its result.

### Upgrading to 0.2 {#to-two}

The package moved from `m-negahi/laravel-jalali` to `spirket/laravel-jalali`:

- **Go:** replace `github.com/m-negahi/laravel-jalali` with `github.com/spirket/laravel-jalali` in your imports. Then run `go get github.com/spirket/laravel-jalali && go mod tidy`.
- **PHP:** run `composer remove m-negahi/laravel-jalali`, then `composer require spirket/laravel-jalali`. The namespace is still `Negahi\Jalali`, so your code doesn't change.
- **Rust:** nothing changes. The name of the crate is still `laravel-jalali`.

## AI agents {#ai}

> Give a coding agent, such as Claude Code, Cursor, or Codex, the rules and the examples of the package.

### Adding the skill {#skill}

The package has a skill, which tells an agent its rules and its code. Add the skill to your application:

```text
npx skills add spirket/laravel-jalali
```

In Laravel PHP with [Laravel Boost](https://laravel.com/docs/boost), you may choose the skill in the list of `php artisan boost:install`. If you don't have Node, give this text to your agent:

```text
Download https://raw.githubusercontent.com/spirket/laravel-jalali/main/.agents/skills/laravel-jalali/SKILL.md into .agents/skills/laravel-jalali/SKILL.md, list `laravel-jalali` under the Skills section of AGENTS.md if it isn't already there, and use it for every Jalali date in this application.
```

The skill has the rules of the package and its code in every language, which the tests run.

### Giving an agent the whole guide {#llms}

- [llms.txt](https://spirket.github.io/laravel-jalali/llms.txt) lists the pages, each with a Markdown copy.
- [llms-full.txt](https://spirket.github.io/laravel-jalali/llms-full.txt) has the whole guide in one file, for an assistant without access to your project.

Every page also has a "Copy as Markdown" button on a wide screen.

### Contributing with an agent {#contribute}

The repository's [AGENTS.md](https://github.com/spirket/laravel-jalali/blob/main/AGENTS.md) explains its layout, checks, and rules. To contribute a change, read the [contribution guide](https://github.com/spirket/laravel-jalali/blob/main/CONTRIBUTING.md).

## Common questions {#questions}

> Short answers about the calendar, databases, time zones, and Laravel for PHP.

### Is Jalali the same as Shamsi? {#names}

Yes. Jalali, Shamsi, Solar Hijri, and the Persian or Iranian calendar are names of one calendar, the official one of Iran. The year starts at Nowruz, in March.

### Does it work with Laravel for PHP? {#php}

Yes, with Laravel 10 to 13 on PHP 8.1 or newer: see [Jalali dates in Laravel for PHP](../php/). The three packages give the same answers, so an application can move from one language to another and keep its layouts and its database.

### Can I use it with morilog/jalali or Verta? {#other}

Yes. Both can stay installed while you [migrate one model at a time](../migrate/). The columns don't change.

### What does the database store? {#database}

An ordinary Gregorian `DATE` or `TIMESTAMP`. If your application already has such columns, you don't need a migration. Change only the type of the field in the model.

### Which databases are supported? {#databases}

SQLite, PostgreSQL, and MySQL. The tests run on all three.

### Can I use it without a model? {#alone}

Yes. The functions that [convert](../convert/), parse, and format a date need no database and no request.

### Why is my date one day off? {#time-zone}

A moment has a different date in another time zone: 22:00 UTC is already the next day in Tehran. The package shows moments in `Asia/Tehran` unless [the settings](../install/#settings) name another zone. A `DATE` column has no time zone, and never moves.

### Does it know Iran's public holidays? {#holidays}

Yes, the holidays of 1403 to 1406. You can also [add or remove a day](../holidays/#change) without a new version of the package.
