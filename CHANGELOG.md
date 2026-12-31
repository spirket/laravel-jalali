# Changelog

## 1.0.0

The first stable version. From now on, only a new major version can break your code. Your code needs no change.

- **Go:** a language with a country, such as `Locale("fa-AF")`, wrote the month names of Iran. Now it writes those of Afghanistan, as in Rust and PHP.

## 0.3.2

Your code needs no change.

### Fixed in Go and Rust

- A program with both a holidays file, in `JALALI_HOLIDAYS`, and `jalali.SettingsUsing` or `settings_using` crashed with a stack overflow at its first date. If you left one of them out for this reason, you can use both now.
- With `SettingsUsing` or `settings_using`, each operation compared the whole list of holidays that the function returned, even to format a date. Now only the operations on holidays and working days read the list. For a long list, `SetHolidays` or `set_holidays` is still the fastest.
- `Within` and `within` left out the rows of 9999-12-31, which many applications store for "no end", when the period ended on that day.

### Fixed in Go

- The layout `U` read a Unix time after the year 9999, such as one in milliseconds, as 9378-10-10. Now it is an error, as in Rust and PHP.
- A day that isn't in the calendar, in the holidays of `SettingsUsing`, leaves only the holidays to the configuration. Before, it left all the settings to it.

### Fixed in PHP

- `forHumans()`, `@jago`, `diffInMonths()`, and `diffInYears()` threw an exception for 9999-12-31 on most days of the month, from the 11th on. `isBirthday()` did too.
- A model whose column holds `9999-12-31 23:59:59` in UTC couldn't be read with a time zone ahead of UTC, such as Asia/Tehran. It is now 9378-10-10 there, as in Go.
- `Period::within()` threw an exception for a period that ends on the last day of the calendar.
- Each spelling of a time zone, such as `asia/tehran`, no longer takes its own memory. Before, text from visitors that named one zone in many letter cases filled the memory of Octane and queue workers.

## 0.3.1

### Changed in Rust

- The crate accepts Laravel Rust 0.5, 0.6, and 0.7. It accepted only 0.5, so an application on a newer one, or with `laravel-payamak`, couldn't use it.

## 0.3.0

### Added

- `jalali.SettingsUsing` in Go, `settings_using` in Rust, and `Jalali::settingsUsing` in PHP ask the application for the settings, so a change in an admin panel applies without a restart. The configuration is the fallback. PHP asks once in a request or a queue job, and Go and Rust ask for each operation.

### Changed in PHP

- The closure of `Jalali::setHolidays` runs once in each request and queue job that needs the holidays. Before, its first answer stayed for the life of the process, so Octane and queue workers didn't see a change.

## 0.2.0

The package moved to `spirket/laravel-jalali`. Rust has no change: its crate is still `laravel-jalali`.

- In Go, the module is `github.com/spirket/laravel-jalali`. Replace `github.com/m-negahi/laravel-jalali` in your imports, then run `go get github.com/spirket/laravel-jalali && go mod tidy`.
- In PHP, the package is `spirket/laravel-jalali`: run `composer remove m-negahi/laravel-jalali`, then `composer require spirket/laravel-jalali`. The namespace is still `Negahi\Jalali`, so your code stays as it is.

## 0.1.2

Go and Rust have no change in behaviour, only more tests.

### Added in PHP

- `@jdate`, `@jwords`, `@jago`, and `@jdigits` in Blade, and `Jalali::format`, `Jalali::formatWord`, and `Jalali::forHumans`. They write nothing for null, and no other package can take their place.
- A skill for AI agents, which `php artisan boost:install` of Laravel Boost offers.
- Guides for moving from morilog/jalali or Verta, and for Filament's forms.

### Fixed in PHP

- `jdate()` stays morilog's when morilog/jalali is installed, and `jalali()` stays the one of Verta or ariaieboy/jalali. Before, the package that Composer loaded first decided, so installing this one could break `jdate($date)->format()`.
- `addWorkingDays` with a number that leaves the calendar fails at once, not after a search of many seconds. Counting working days is also about twice as fast.

## 0.1.1

Go and Rust gave the same answer in a comparison of 720,000 random results, apart from times on 31 December 9999. They are also faster: a date with its month's name reads about 40 times as fast, and dates format up to 6 times as fast.

### Added

- A package for Laravel in PHP, versions 10 to 13: `composer require m-negahi/laravel-jalali`. It has the same features, names, and answers as the Go and Rust packages.

### Fixed in both

- The calendar ends on 9378-10-10, which is 31 December 9999, a common date for "no end". Go couldn't save it after it was read, and Rust changed it to another day.
- `Period.Months` and `CountByMonth` never ended in the calendar's last year in Rust, and `AddDays` didn't in Go for a huge number.
- `M` read a month's short name as another month when two languages share it. The default language now decides, and otherwise it is an error.
- `ParseDate` reads پنجشنبه and پنج شنبه, ابان without its sign, and دی ماه, and skips the marks that set the text's direction.
- `S` reads the English `1st`, `2nd`, and `3rd`, and `Y` writes four digits, so that a year before 1000 reads back.
- JSON and forms read the default format first. With `Y-d-m`, the day and the month changed places.
- `CountByMonth` counts the models of a distinct query, not their different dates.
- `MinAge` refuses a birthday in the future.
- Moving a time to its own date, such as `AddDays(0)`, returns the same moment in an hour that the clock repeats.
- `StartOfHour` stays in the hour when the clock moved to the middle of it.
- `WithTimeString` refuses signs and three digits.
- A column with a date before 21 March 622 is an error.

### Fixed in Go

- `Within` and `CountByMonth` with a joined table whose column has the same name as the model's.
- `CountByMonth` on a union, which counted other years.
- `AddHours`, `AddMinutes`, `AddSeconds`, `Closest`, and `Farthest` over more than 292 years.
- `WithHour`, `WithMinute`, and `WithSecond` keep the fraction of a second.
- Rules read text in the default format, compare a `DateTime` by its day in the default time zone, and skip a zero date in a struct that is validated without a request.
- Days that a time zone skipped, such as 30 December 2011 in Samoa.

### Fixed in Rust

- `form.validate()` without a request refused valid dates.
- A rule refused the default of a query field that wasn't sent.
- Rules compared a `JalaliDateTime` that was sent as a date alone by its day, although it is stored as midnight.

## 0.1.0

The first release, for Laravel Go 0.5 and Laravel Rust 0.5.

The documentation is at https://spirket.github.io/laravel-jalali/, in English and Persian.
