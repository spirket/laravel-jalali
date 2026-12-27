# Jalali dates in Laravel for PHP

Jalali (Shamsi, Persian) dates in a Laravel application in PHP: install the package, then use it in a model, a form, a query, and a view.

## Installation

```sh
composer require spirket/laravel-jalali
```

The package requires PHP 8.1 or newer and Laravel 10, 11, 12, or 13. It has no other dependency, and Laravel discovers it. A request that shows no date doesn't load the calendar, the languages, or the holidays.

## Adding a Jalali date to a model

Add the type to the casts of the model. You don't need an accessor or a mutator, and the database keeps ordinary Gregorian columns. [More about models](../models/)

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

The attribute is then a Jalali date when you read it and when you set it:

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

## Validating a date

The validation rules read Persian and Latin digits. See [all the rules](../validation/#rules).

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

## Querying a Jalali month

A Jalali month becomes a range of Gregorian dates in the query, so the database can use the index of the column. [More about queries](../queries/)

```php
use Negahi\Jalali\Period;

$mehr = Period::month(1405, 7);

$orders = Order::query()->tap($mehr->within('created_at'))->get();

// A column with a date cast works the same way
$shipped = Order::query()->tap($mehr->within('shipped_on'))->get();
```

## Showing a date in Blade

Use the package's directives and functions in your views:

```php
{{ jdate($order->created_at) }}                  <!-- 5 دی 1405 -->
{{ jdate($order->created_at, 'Y/m/d H:i') }}     <!-- 1405/10/05 14:30 -->
{{ jago($order->created_at) }}                   <!-- 3 دقیقه قبل -->
{{ jwords($order->created_at) }}                 <!-- شنبه پنجم دی یک هزار و چهارصد و پنج -->
{{ jdigits(jdate($order->created_at)) }}         <!-- ۵ دی ۱۴۰۵ -->
```

The directives `@jdate`, `@jwords`, `@jago`, and `@jdigits` have the same output as the functions of those names. If another package also has a function named `jdate()`, the directives still belong to this package.

## Using Filament

Filament's date pickers work with Gregorian text. Tell each field how to read and write the Jalali date of the model:

```php
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Negahi\Jalali\JalaliDate;
use Negahi\Jalali\JalaliDateTime;

DatePicker::make('birthday')
    ->formatStateUsing(fn ($state) => $state ? JalaliDate::from($state)->toGregorian() : null)
    ->dehydrateStateUsing(fn ($state) => $state ? JalaliDate::fromGregorian($state) : null),

DateTimePicker::make('paid_at')
    ->formatStateUsing(fn ($state) => $state ? JalaliDateTime::from($state)->toDatabase() : null)
    ->dehydrateStateUsing(fn ($state) => $state ? JalaliDateTime::fromGregorian($state) : null),
```

Filament's own picker shows a Gregorian calendar. For a Jalali one, install [ariaieboy/filament-jalali](https://github.com/ariaieboy/filament-jalali) and call `->jalali()` before these lines. A column in a table needs only a format:

```php
TextColumn::make('birthday')->formatStateUsing(fn ($state) => $state?->format('j F Y')),
```

## Converting and formatting

Convert a Carbon to a Jalali date:

```php
use Negahi\Jalali\Jalali;

[$year, $month, $day] = Jalali::toJalali(2026, 12, 26);  // 1405, 10, 5

jalali(now())->date;              // the Jalali date of any Carbon
jalali(now())->format('Y/m/d');   // or its text
```

Then format the date for your readers:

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

The dates, their conversion, and their formatting also work in a PHP program that isn't a Laravel application. [More about converting dates](../convert/)

