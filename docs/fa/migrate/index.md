# مهاجرت از morilog/jalali و Verta به Laravel Jalali

پکیج morilog/jalali یا hekmatinasser/verta را در برنامهٔ لاراول PHP مدل به مدل جایگزین کنید. جدول‌ها معادل هر دستور قدیمی را نشان می‌دهند.

## پیش از شروع

ستون‌های پایگاه داده تغییری نمی‌کنند، چون هر سه پکیج تاریخ را میلادی ذخیره می‌کنند. پکیج قبلی می‌تواند تا پایان کار نصب بماند، پس لازم نیست همه‌چیز را یک‌باره عوض کنید. نسخهٔ 0.1.2 یا جدیدتر را نصب کنید. پیش از آن، تابع `jdate()` این پکیج ممکن بود جای تابع morilog را بگیرد.

```sh
composer require m-negahi/laravel-jalali
```

## مدل به مدل

1. یک مدل را انتخاب کنید و [نوع‌های شمسی](../models/) را در casts آن بنویسید.
2. این فیلد دیگر Carbon نیست. پیش از متدهای خود Carbon، مثل `diffForHumans()`، تابع `toCarbon()` را صدا بزنید. `verta($order->paid_at)` و `Jalalian::forge($order->paid_at)` همان تاریخ را می‌دهند، پس صفحه‌ها می‌توانند بعداً تغییر کنند. به جای `Jalalian::fromCarbon()` از `Jalalian::forge()` استفاده کنید.
3. [قانون‌های اعتبارسنجی](#rules) فرم‌های آن مدل را عوض کنید.
4. بعد از آخرین مدل، پکیج قبلی را با Composer حذف کنید.

تا وقتی هر دو نصب هستند، `jdate()` تابع morilog و `jalali()` تابع Verta است. این‌ها همیشه برای همین پکیج‌اند:

```php
@jdate($order->created_at, 'Y/m/d')     <!-- 1405/10/05 -->
@jago($order->created_at)               <!-- 3 دقیقه قبل -->

{{ Negahi\Jalali\Jalali::format($order->created_at, 'j F Y') }}     <!-- 5 دی 1405 -->
```

## از morilog/jalali

`$c` یک Carbon است. دستوری که نام کلاس ندارد، روی شیء ردیف اول صدا زده می‌شود.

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

## از Verta

| Verta 8 و 9 | laravel-jalali |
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

## قانون‌های اعتبارسنجی Verta

| Verta | laravel-jalali |
| --- | --- |
| `jdate`, `jdate:Y/m/d` | `jalali_format:Y/m/d` |
| `jdatetime` | `jalali_format:Y/m/d H:i:s` |
| `jdate_equal`, `jdate_not_equal` | `jalali_equal`, `jalali_not_equal` |
| `jdate_after`, `jdate_after_equal` | `jalali_after`, `jalali_after_or_equal` |
| `jdate_before`, `jdate_before_equal` | `jalali_before`, `jalali_before_or_equal` |

قانون‌های مقایسه، ساعت و نام یک فیلد دیگر را هم می‌پذیرند. اگر فقط تاریخ می‌خواهید، `jalali_date` را کنارشان بگذارید.

## چه چیزی جواب دیگری می‌دهد

|  | قبلاً | حالا |
| --- | --- | --- |
| منطقهٔ زمانی | منطقهٔ خود Carbon | `Asia/Tehran` یا [منطقه‌ای که تنظیم کنید](../install/#settings) |
| `addDays(1)` | Verta خود شیء را تغییر می‌دهد | شیء جدید برمی‌گرداند: `$date = $date->addDays(1)` |
| `(string) $date` | متن شمسی | متن میلادی برای پایگاه داده. `{{ $date }}` و `toJalali()` شمسی هستند |
| یک سال بعد از 30 اسفند 1403 | Verta: اول فروردین 1405 | 29 اسفند 1404 |
| شروع و پایان ماه | morilog ساعت را نگه می‌دارد | 00:00:00 و 23:59:59 |
| تاریخ قبلی در `diffInDays()` | Verta: عدد مثبت | عدد منفی |
| حرف‌های `a` و `S` | morilog: ب.ظ و ام | ب ظ و م |
| تاریخ در JSON | یک شیء | `"1405-10-05 14:30:00"` |

