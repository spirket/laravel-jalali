---
name: laravel-jalali
description: Use when a Laravel application reads, stores, validates, queries, or shows Jalali (Shamsi, Persian, Iranian) dates, or needs Iran's official holidays and working days.
---

# Jalali dates with laravel-jalali

The package is `spirket/laravel-jalali`, for Laravel 10 to 13.

## Rules

- Keep Gregorian `DATE` and `TIMESTAMP` columns. Never store a Jalali date as text, and never add a second column for it.
- Give the model's field a Jalali type. Don't write an accessor, a mutator, or a conversion in a handler.
- Never compute Jalali months, leap years, or month lengths by hand. Use the methods here.
- To read a Jalali month or year, use a period in the query. Don't load the records and filter them in code.
- Pass a `JalaliDate` or `JalaliDateTime` to `where`, `firstOrCreate`, `upsert`, and `Rule::unique()->where()`, never Jalali text, because Laravel doesn't cast the values there. `(string) $date` is Gregorian: use `format()` or `toJalali()` for people.
- Use `JalaliRule` or the `jalali_*` rules. Laravel's own `date`, `after`, and `before` read a Jalali date as a Gregorian one.
- Show a date in Blade with `@jdate($date, 'Y/m/d')`, `@jago($date)`, `@jwords($date)`, or `@jdigits($text)`. When morilog/jalali or Verta is installed, `jdate()` and `jalali()` are theirs: use the directives, and `JalaliDateTime::from($date)` in code.
- A day that doesn't exist, such as 1404/12/30, is an error. Handle it, or let validation refuse it.
- Only the holidays of 1403 to 1406 are complete. For another year, or for a day off that the government announced, change the list.

## Install

```sh
composer require spirket/laravel-jalali
```

```php
// Nothing to do: Laravel finds the package by itself.
// For a file with its settings: php artisan vendor:publish --tag=jalali-config
```

For settings that an admin changes in a panel, give a function that returns them. In PHP it runs once in a request or a queue job, and can read the database. In Go and Rust it runs for each operation, and reads from memory. The configuration is the fallback.

```php
// app/Providers/AppServiceProvider.php, in boot(). Setting is your own model, whose value is an array with the keys of config/jalali.php:
// Setting::create(['name' => 'jalali', 'value' => ['locale' => 'en', 'weekend' => ['friday']]]);
use App\Models\Setting;
use Negahi\Jalali\Jalali;

Jalali::settingsUsing(fn () => Setting::firstWhere('name', 'jalali')?->value);
```

## Models

```php
// app/Models/User.php
use Illuminate\Database\Eloquent\Model;
use Negahi\Jalali\JalaliDate;
use Negahi\Jalali\JalaliDateTime;

class User extends Model
{
    protected $fillable = ['name', 'birthday', 'paid_at'];

    protected $casts = [
        'birthday' => JalaliDate::class,    // DATE, may be NULL
        'paid_at' => JalaliDateTime::class, // TIMESTAMP
    ];
}
```

```php
$user = User::create([
    'name' => 'Sara',
    'birthday' => '۱۳۷۰/۰۵/۱۲', // stores 1991-08-03
    'paid_at' => jalali(),      // now
]);

$user->birthday->format('j F Y'); // 12 مرداد 1370
$user->birthday->age();

$user->update(['birthday' => $user->birthday->addYears(1)]); // stores 1992-08-03
```

```php
$paid = jalali($order->created_at); // from Carbon

$paid->format('Y/m/d H:i');
$paid->toCarbon();                  // back to Carbon
$paid->date->toGregorian();         // 2026-12-26
```

## Validation

```php
// app/Http/Requests/StoreBooking.php
use Illuminate\Foundation\Http\FormRequest;
use Negahi\Jalali\JalaliRule;

class StoreBooking extends FormRequest
{
    public function rules(): array
    {
        return [
            'starts_on' => ['required', JalaliRule::date(), JalaliRule::todayOrAfter(), JalaliRule::workingDay()],
            'ends_on' => ['nullable', JalaliRule::date(), JalaliRule::afterOrEqual('starts_on')],
            'birthday' => ['required', JalaliRule::format('d/m/Y'), JalaliRule::minAge(18)->layout('d/m/Y')],

            // Each rule has a name too.
            'paid_at' => 'nullable|jalali_datetime|jalali_past',
        ];
    }
}
```

## Dates

```php
use Negahi\Jalali\JalaliDate;
use Negahi\Jalali\JalaliDateTime;

$date = JalaliDate::of(1405, 10, 5);                 // or an InvalidDateException
$moment = JalaliDateTime::of(1405, 10, 5, 14, 30);

JalaliDateTime::now();
JalaliDate::today();
$date->at(14, 30);
$date->startOfDay();
```

```php
JalaliDateTime::parse('1405/10/05 14:30');
JalaliDateTime::parse('۵ دی ۱۴۰۵');
JalaliDateTime::parse('1405-10-05T14:30:00+03:30');
JalaliDateTime::parseFormat('d/m/Y', '05/10/1405');

JalaliDateTime::tryParse('1404/12/30'); // null: Esfand 1404 has 29 days
JalaliDateTime::tryParse('2026-12-26'); // null: a Gregorian date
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

// A month or a year later stops at the end of a shorter month.
JalaliDate::of(1405, 6, 31)->addMonths(1);  // => 1405-07-30
JalaliDate::of(1403, 12, 30)->addYears(1);  // => 1404-12-29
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

```php
$user->paid_at->forHumans();   // 3 دقیقه قبل
$user->paid_at->isToday();
$user->paid_at->isPast();
$user->birthday->age();
$user->birthday->isBirthday(JalaliDate::today());
$due->isCurrentWeek();
$due->isNextMonth();
```

## Formatting

The letters are those of PHP's `date`.

```php
use Negahi\Jalali\Jalali;

$moment->format('Y/m/d H:i');              // => 1405/10/05 14:30
$moment->format('l j F Y');                // => شنبه 5 دی 1405
$moment->format('%d %B %Y');               // => 05 دی 1405
$moment->formatWord('l jS F Y');           // => شنبه پنجم دی یک هزار و چهارصد و پنج
$moment->format('l jS F Y', 'en');         // => Saturday 5th Dey 1405
jdigits($moment->format('Y/m/d'));         // => ۱۴۰۵/۱۰/۰۵
Jalali::numberToWords(1250000);            // => یک میلیون و دویست و پنجاه هزار
```

## Queries

```php
use Negahi\Jalali\Period;

$mehr = Period::month(1405, 7);

$orders = Order::query()->tap($mehr->within('created_at'))->get();

// A column with a date cast works the same way
$shipped = Order::query()->tap($mehr->within('shipped_on'))->get();
```

```php
use Negahi\Jalali\Period;

$sales = Period::countByMonth(Order::query(), 'created_at', 1405);

$sales[1];  // the orders of Farvardin
$sales[12]; // the orders of Esfand
```

## Holidays and working days

```php
JalaliDate::of(1405, 10, 16)->isHoliday();    // => true
JalaliDate::of(1405, 10, 16)->holiday();      // => مبعث پیامبر اکرم (ص)
JalaliDate::of(1405, 10, 16)->isWorkingDay(); // => false
```

```php
// 16 Dey is a holiday, and 17 and 18 Dey are the weekend.
JalaliDate::of(1405, 10, 15)->addWorkingDays(1);  // => 1405-10-19
JalaliDate::of(1405, 10, 19)->addWorkingDays(-1); // => 1405-10-15

Period::month(1405, 10)->workingDays(); // => 20
Period::month(1405, 10)->holidays();    // the date and the name of each
```

```php
use Negahi\Jalali\Jalali;

Jalali::setHolidays([
    '1406-02-05' => 'سالگرد شرکت', // a day off to add
    '1406-01-14' => null,          // a holiday to remove
]);
```

## Views

```php
{{ jdate($order->created_at) }}                  <!-- 5 دی 1405 -->
{{ jdate($order->created_at, 'Y/m/d H:i') }}     <!-- 1405/10/05 14:30 -->
{{ jago($order->created_at) }}                   <!-- 3 دقیقه قبل -->
{{ jwords($order->created_at) }}                 <!-- شنبه پنجم دی یک هزار و چهارصد و پنج -->
{{ jdigits(jdate($order->created_at)) }}         <!-- ۵ دی ۱۴۰۵ -->
```

## Tests

```php
// tests/Feature/NewYearTest.php
use Negahi\Jalali\JalaliDate;
use Tests\TestCase;

class NewYearTest extends TestCase
{
    public function test_new_year(): void
    {
        $this->travelTo(JalaliDate::of(1405, 1, 1)->at(9)->toCarbon());

        $this->assertSame('1405-01-01', JalaliDate::today()->toJalali());
    }
}
```

## More

Every page of the guide as one Markdown file: https://spirket.github.io/laravel-jalali/llms-full.txt
