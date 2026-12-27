# کار با تاریخ شمسی در PHP، Golang و Rust

تاریخ را بسازید، بخوانید، تغییر دهید و مقایسه کنید، تا آخرین روز سال کبیسه.

پکیج دو نوع دارد: تاریخ، و تاریخ همراه با ساعت. مقدار هیچ‌کدام در جا تغییر نمی‌کند و هر متد یک مقدار جدید برمی‌گرداند.

## ساختن تاریخ

تاریخ را از سال، ماه و روز بسازید. روزی که در تقویم نیست خطا می‌دهد:

```rust
use laravel_jalali::{JalaliDate, JalaliDateTime, jalali};

let date = jalali!(1405/10/5);                               // تاریخی که از درستی آن مطمئن هستید
let date = JalaliDate::new(1405, 10, 5)?;                    // یا یک خطا
let moment = JalaliDateTime::new(1405, 10, 5, 14, 30, 0)?;

JalaliDateTime::now();
JalaliDate::today();
date.at(14, 30, 0)?;
date.start_of_day();
```

```go
date := jalali.D(1405, 10, 5)                                // تاریخی که از درستی آن مطمئن هستید
date, err := jalali.NewDate(1405, 10, 5)                     // یا یک خطا
moment, err := jalali.NewDateTime(1405, 10, 5, 14, 30, 0)

jalali.Now(ctx)
jalali.Today(ctx)
date.At(14, 30, 0)
date.StartOfDay()
```

```php
use Negahi\Jalali\JalaliDate;
use Negahi\Jalali\JalaliDateTime;

$date = JalaliDate::of(1405, 10, 5);                 // یا خطای InvalidDateException
$moment = JalaliDateTime::of(1405, 10, 5, 14, 30);

JalaliDateTime::now();
JalaliDate::today();
$date->at(14, 30);
$date->startOfDay();
```

## خواندن از متن

متنی را که کاربر نوشته است بخوانید، در قالب‌های رایج یا با قالبی که مشخص می‌کنید:

```rust
JalaliDateTime::parse("1405/10/05 14:30")?;
JalaliDateTime::parse("۵ دی ۱۴۰۵")?;
JalaliDateTime::parse("1405-10-05T14:30:00+03:30")?;
JalaliDateTime::parse_format("d/m/Y", "05/10/1405")?;

assert!(JalaliDateTime::parse("1404/12/30").is_err()); // اسفند 1404 بیست‌ونه روز دارد
assert!(JalaliDateTime::parse("2026-12-26").is_err()); // یک تاریخ میلادی
```

```go
jalali.Parse("1405/10/05 14:30")
jalali.Parse("۵ دی ۱۴۰۵")
jalali.Parse("1405-10-05T14:30:00+03:30")
jalali.ParseFormat("d/m/Y", "05/10/1405")

jalali.Parse("1404/12/30") // خطا: اسفند 1404 بیست‌ونه روز دارد
jalali.Parse("2026-12-26") // خطا: یک تاریخ میلادی
```

```php
JalaliDateTime::parse('1405/10/05 14:30');
JalaliDateTime::parse('۵ دی ۱۴۰۵');
JalaliDateTime::parse('1405-10-05T14:30:00+03:30');
JalaliDateTime::parseFormat('d/m/Y', '05/10/1405');

JalaliDateTime::tryParse('1404/12/30'); // مقدار null: اسفند 1404 بیست‌ونه روز دارد
JalaliDateTime::tryParse('2026-12-26'); // مقدار null: یک تاریخ میلادی
```

نام روز هفته می‌تواند یک کلمه یا دو کلمه باشد، مانند پنجشنبه و پنج شنبه، و پکیج درستی آن را بررسی نمی‌کند. متنی که سال آن ۱۷۰۰ یا بیشتر باشد خطا می‌دهد، چون یک تاریخ میلادی در فیلد اشتباه است.

## خواندن اجزای تاریخ

سال، ماه، روز هفته و اطلاعات دیگر تاریخ را بخوانید:

```rust
date.year();         // => 1405
date.month();        // => 10
date.day();          // => 5
date.month_name();   // => دی
date.quarter();      // => 4
date.day_of_year();  // => 281
date.week_of_year(); // => 41
date.days_in_month(); // => 30
date.is_leap_year(); // => false
date.is_working_day(); // => true
date.gregorian();    // => 2026-12-26
```

```go
date.Year            // => 1405
date.Month           // => 10
date.Day             // => 5
date.MonthName()     // => دی
date.Quarter()       // => 4
date.DayOfYear()     // => 281
date.WeekOfYear()    // => 41
date.DaysInMonth()   // => 30
date.IsLeapYear()    // => false
date.IsWorkingDay()  // => true
date.Gregorian()     // => 2026-12-26
```

```php
$date->year;            // => 1405
$date->month;           // => 10
$date->day;             // => 5
$date->monthName();     // => دی
$date->quarter();       // => 4
$date->dayOfYear();     // => 281
$date->weekOfYear();    // => 41
$date->daysInMonth();   // => 30
$date->isLeapYear();    // => false
$date->isWorkingDay();  // => true
$date->toGregorian();   // => 2026-12-26
```

## تغییر تاریخ

به تاریخ زمان اضافه کنید یا از آن کم کنید، یا به شروع و پایان یک بازه بروید:

```rust
date.add_days(30);        // => 1405-11-05
date.add_months(-1);      // => 1405-09-05
date.add_years(1);        // => 1406-10-05
date.with_day(1);         // => 1405-10-01
date.start_of_week();     // => 1405-10-05
date.end_of_month();      // => 1405-10-30
date.start_of_quarter();  // => 1405-10-01
date.end_of_year();       // => 1405-12-29

// اگر ماه مقصد کوتاه‌تر باشد، نتیجه آخرین روز آن ماه است.
jalali!(1405/6/31).add_months(1);  // => 1405-07-30
jalali!(1403/12/30).add_years(1);  // => 1404-12-29
```

```go
date.AddDays(30)          // => 1405-11-05
date.AddMonths(-1)        // => 1405-09-05
date.AddYears(1)          // => 1406-10-05
date.WithDay(1)           // => 1405-10-01
date.StartOfWeek()        // => 1405-10-05
date.EndOfMonth()         // => 1405-10-30
date.StartOfQuarter()     // => 1405-10-01
date.EndOfYear()          // => 1405-12-29

// اگر ماه مقصد کوتاه‌تر باشد، نتیجه آخرین روز آن ماه است.
jalali.D(1405, 6, 31).AddMonths(1)  // => 1405-07-30
jalali.D(1403, 12, 30).AddYears(1)  // => 1404-12-29
```

```php
$date->addDays(30);        // => 1405-11-05
$date->addMonths(-1);      // => 1405-09-05
$date->addYears(1);        // => 1406-10-05
$date->withDay(1);         // => 1405-10-01
$date->startOfWeek();      // => 1405-10-05
$date->endOfMonth();       // => 1405-10-30
$date->startOfQuarter();   // => 1405-10-01
$date->endOfYear();        // => 1405-12-29

// اگر ماه مقصد کوتاه‌تر باشد، نتیجه آخرین روز آن ماه است.
JalaliDate::of(1405, 6, 31)->addMonths(1);  // => 1405-07-30
JalaliDate::of(1403, 12, 30)->addYears(1);  // => 1404-12-29
```

## مقایسه‌ی تاریخ‌ها

دو تاریخ را مقایسه کنید یا اختلاف آن‌ها را بگیرید. اختلاف بر اساس واحدهای کامل است و اگر تاریخ دیگر زودتر باشد، منفی می‌شود:

```rust
let nowruz = jalali!(1406/1/1);

date < nowruz;                            // => true
date.is_between(date.add_days(-1), nowruz); // => true
date.diff_in_days(nowruz);                // => 85
date.diff_in_weeks(nowruz);               // => 12
date.diff_in_months(nowruz);              // => 2
nowruz.diff_in_days(date);                // => -85
date.start_of_day().diff_for_humans(&nowruz.start_of_day()); // => 2 ماه قبل
```

```go
nowruz := jalali.D(1406, 1, 1)

date.Before(nowruz)                       // => true
date.Between(date.AddDays(-1), nowruz)    // => true
date.DiffInDays(nowruz)                   // => 85
date.DiffInWeeks(nowruz)                  // => 12
date.DiffInMonths(nowruz)                 // => 2
nowruz.DiffInDays(date)                   // => -85
date.StartOfDay().DiffForHumans(nowruz.StartOfDay()) // => 2 ماه قبل
```

```php
$nowruz = JalaliDate::of(1406, 1, 1);

$date < $nowruz;                             // => true
$date->isBetween($date->addDays(-1), $nowruz); // => true
$date->diffInDays($nowruz);                  // => 85
$date->diffInWeeks($nowruz);                 // => 12
$date->diffInMonths($nowruz);                // => 2
$nowruz->diffInDays($date);                  // => -85
$date->startOfDay()->forHumans(other: $nowruz->startOfDay()); // => 2 ماه قبل
```

## گرفتن تاریخ امروز

این متدها از ساعت برنامه پیروی می‌کنند، بنابراین می‌توانید زمان را در [تست](../testing/) ثابت کنید:

```rust
order.paid_at.for_humans();   // 3 دقیقه قبل
order.paid_at.is_today();
order.paid_at.is_past();
birthday.age();
birthday.is_birthday(JalaliDate::today());
due.is_current_week();
due.is_next_month();
```

```go
order.PaidAt.ForHumans(ctx)   // 3 دقیقه قبل
order.PaidAt.IsToday(ctx)
order.PaidAt.IsPast(ctx)
user.Birthday.Age(ctx)
user.Birthday.IsBirthday(jalali.Today(ctx))
due.IsCurrentWeek(ctx)
due.IsNextMonth(ctx)
```

```php
$user->paid_at->forHumans();   // 3 دقیقه قبل
$user->paid_at->isToday();
$user->paid_at->isPast();
$user->birthday->age();
$user->birthday->isBirthday(JalaliDate::today());
$due->isCurrentWeek();
$due->isNextMonth();
```

