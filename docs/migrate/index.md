# Migrate from morilog/jalali or Verta to Laravel Jalali

Replace morilog/jalali or hekmatinasser/verta in a Laravel application in PHP, one model at a time, with a table of each old call and its replacement.

## Before you start

Your columns don't change, because all three packages keep Gregorian dates in the database. The old package can stay installed while you migrate, so you don't need to change everything at once. Use version 0.1.2 or newer. In older versions, the `jdate()` function of this package could replace the one of morilog.

```sh
composer require spirket/laravel-jalali
```

## Migrating one model at a time

1. Choose a model, and add [the Jalali types](../models/) to its casts.
2. The attribute is no longer a Carbon. Call `toCarbon()` before Carbon's own methods, such as `diffForHumans()`. `verta($order->paid_at)` and `Jalalian::forge($order->paid_at)` still give the same date, so you can change the views later. Replace `Jalalian::fromCarbon()` with `Jalalian::forge()`.
3. Replace [the validation rules](#rules) in the forms of the model.
4. After the last model, remove the old package with Composer.

While both packages are installed, `jdate()` belongs to morilog and `jalali()` belongs to Verta. These always belong to this package:

```php
@jdate($order->created_at, 'Y/m/d')     <!-- 1405/10/05 -->
@jago($order->created_at)               <!-- 3 دقیقه قبل -->

{{ Negahi\Jalali\Jalali::format($order->created_at, 'j F Y') }}     <!-- 5 دی 1405 -->
```

## Replacing morilog/jalali calls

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

## Replacing Verta calls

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

## Replacing Verta rules

Replace the names of the rules where they are written as text:

| Verta | laravel-jalali |
| --- | --- |
| `jdate`, `jdate:Y/m/d` | `jalali_format:Y/m/d` |
| `jdatetime` | `jalali_format:Y/m/d H:i:s` |
| `jdate_equal`, `jdate_not_equal` | `jalali_equal`, `jalali_not_equal` |
| `jdate_after`, `jdate_after_equal` | `jalali_after`, `jalali_after_or_equal` |
| `jdate_before`, `jdate_before_equal` | `jalali_before`, `jalali_before_or_equal` |

The rules that compare also accept a time and the name of another field. To accept only a date, add `jalali_date`.

## Different results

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

