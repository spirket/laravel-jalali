# Iran's public holidays and working days in Laravel

Check Iran's official holidays, count working days, and change the list when you need to.

## Checking a day

Check whether a day is an official holiday, and read the name of the occasion:

```rust
jalali!(1405/10/16).is_holiday();     // => true
jalali!(1405/10/16).is_working_day(); // => false
jalali!(1405/10/16).holiday();        // Some("مبعث پیامبر اکرم (ص)")
```

```go
jalali.D(1405, 10, 16).IsHoliday()    // => true
jalali.D(1405, 10, 16).Holiday()      // => مبعث پیامبر اکرم (ص)
jalali.D(1405, 10, 16).IsWorkingDay() // => false
```

```php
JalaliDate::of(1405, 10, 16)->isHoliday();    // => true
JalaliDate::of(1405, 10, 16)->holiday();      // => مبعث پیامبر اکرم (ص)
JalaliDate::of(1405, 10, 16)->isWorkingDay(); // => false
```

A weekend isn't a holiday by itself. A working day is neither a weekend nor a holiday.

## Counting working days

Count the working days between two dates, or add working days to a date:

```rust
// 16 Dey is a holiday, and 17 and 18 Dey are the weekend.
jalali!(1405/10/15).add_working_days(1);  // => 1405-10-19
jalali!(1405/10/19).add_working_days(-1); // => 1405-10-15

Period::month(1405, 10).working_days(); // => 20
Period::month(1405, 10).holidays();     // the date and the name of each
```

```go
// 16 Dey is a holiday, and 17 and 18 Dey are the weekend.
jalali.D(1405, 10, 15).AddWorkingDays(1)  // => 1405-10-19
jalali.D(1405, 10, 19).AddWorkingDays(-1) // => 1405-10-15

jalali.MonthPeriod(1405, 10).WorkingDays() // => 20
jalali.MonthPeriod(1405, 10).Holidays()    // the date and the name of each
```

```php
// 16 Dey is a holiday, and 17 and 18 Dey are the weekend.
JalaliDate::of(1405, 10, 15)->addWorkingDays(1);  // => 1405-10-19
JalaliDate::of(1405, 10, 19)->addWorkingDays(-1); // => 1405-10-15

Period::month(1405, 10)->workingDays(); // => 20
Period::month(1405, 10)->holidays();    // the date and the name of each
```

Before you count working days in 1407 or later, check that the package [knows the holidays of that year](#years). Without them, the lunar holidays, such as Eid al-Fitr, count as working days, so a due date that you calculate can be a few days too early.

## Supported years

The package has the complete list of these years:

| Year | Holidays |
| --- | --- |
| 1403 | 27 |
| 1404 | 26 |
| 1405 | 26 |
| 1406 | 27 |

The list follows the official calendar of each year. It doesn't have the days off that the government announces during a year. For any other year, the package knows only the holidays on a fixed Jalali day, such as Nowruz, because the others follow the lunar calendar. To check whether the list of a year is complete, call `holidays_known(1407)` (Rust), `HolidaysKnown(1407)` (Go), `Jalali::holidaysKnown(1407)` (PHP).

## Changing the list

You may add a day off or remove a holiday without a new version of the package. The other days don't change.

To use a JSON file, set its path in `JALALI_HOLIDAYS`, such as `JALALI_HOLIDAYS=storage/holidays.json`. The application reads the file when it starts:

```json
{
  "1406-02-05": "سالگرد شرکت",
  "1406-01-14": null
}
```

To keep the days in your database, pass them to the package when the application starts and whenever they change:

```rust
use laravel_jalali::{jalali, set_holidays};

set_holidays([
    (jalali!(1406/2/5), "سالگرد شرکت"), // a day off to add
    (jalali!(1406/1/14), ""),           // a holiday to remove
]);
```

```go
err := jalali.SetHolidays(map[jalali.Date]string{
	jalali.D(1406, 2, 5):  "سالگرد شرکت", // a day off to add
	jalali.D(1406, 1, 14): "",            // a holiday to remove
})
```

```php
use Negahi\Jalali\Jalali;

Jalali::setHolidays([
    '1406-02-05' => 'سالگرد شرکت', // a day off to add
    '1406-01-14' => null,          // a holiday to remove
]);
```

- Each call replaces the earlier changes, and the changes of the file.
- The list belongs to the process. If you have several servers, make the call on each of them.
- **PHP:** make the call in the `boot` method of a service provider. You may also pass a closure, which runs once in each request and each queue job, when a date first needs the holidays. The closure may read the database, and a change applies without a restart.
- **Go and Rust:** [the function for the settings](../install/#settings-using) may return the holidays too. It runs for each operation, so pass a list of more than a few days with `SetHolidays` or `set_holidays` as above.

