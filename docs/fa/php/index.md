# تاریخ شمسی در لاراول PHP

تاریخ شمسی (جلالی) در برنامه‌ی لاراول PHP: نصب پکیج و استفاده از آن در مدل، فرم، کوئری و Blade.

## نصب

```sh
composer require spirket/laravel-jalali
```

این پکیج به PHP 8.1 یا جدیدتر و لاراول ۱۰، ۱۱، ۱۲ یا ۱۳ نیاز دارد. وابستگی دیگری ندارد و لاراول خودش آن را پیدا می‌کند. درخواستی که تاریخی نمایش نمی‌دهد، تقویم، زبان‌ها و تعطیلات پکیج را بارگذاری نمی‌کند.

## افزودن تاریخ شمسی به مدل

نوع شمسی را به castهای مدل اضافه کنید. به accessor یا mutator نیازی نیست و دیتابیس همان ستون‌های میلادی معمولی را نگه می‌دارد. [اطلاعات بیشتر درباره‌ی مدل‌ها](../models/)

```php
// app/Models/User.php
use Illuminate\Database\Eloquent\Model;
use Negahi\Jalali\JalaliDate;
use Negahi\Jalali\JalaliDateTime;

class User extends Model
{
    protected $fillable = ['name', 'birthday', 'paid_at'];

    protected $casts = [
        'birthday' => JalaliDate::class,    // ستون DATE که می‌تواند NULL باشد
        'paid_at' => JalaliDateTime::class, // ستون TIMESTAMP
    ];
}
```

از این پس، این فیلد هنگام خواندن و نوشتن یک تاریخ شمسی است:

```php
$user = User::create([
    'name' => 'Sara',
    'birthday' => '۱۳۷۰/۰۵/۱۲', // در دیتابیس 1991-08-03 ذخیره می‌شود
    'paid_at' => jalali(),      // اکنون
]);

$user->birthday->format('j F Y'); // 12 مرداد 1370
$user->birthday->age();

$user->update(['birthday' => $user->birthday->addYears(1)]); // در دیتابیس 1992-08-03 ذخیره می‌شود
```

## اعتبارسنجی تاریخ

قانون‌های اعتبارسنجی رقم‌های فارسی و لاتین را می‌خوانند. [همه‌ی قانون‌ها](../validation/#rules) را ببینید.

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

            // هر قانون یک نام متنی هم دارد.
            'paid_at' => 'nullable|jalali_datetime|jalali_past',
        ];
    }
}
```

## کوئری یک ماه شمسی

ماه شمسی در کوئری به یک بازه‌ی میلادی تبدیل می‌شود، بنابراین دیتابیس می‌تواند از ایندکس ستون استفاده کند. [اطلاعات بیشتر درباره‌ی کوئری‌ها](../queries/)

```php
use Negahi\Jalali\Period;

$mehr = Period::month(1405, 7);

$orders = Order::query()->tap($mehr->within('created_at'))->get();

// ستونی که cast آن date است هم به همین شکل است
$shipped = Order::query()->tap($mehr->within('shipped_on'))->get();
```

## نمایش تاریخ در Blade

از directiveها و تابع‌های پکیج در صفحه‌های خود استفاده کنید:

```php
{{ jdate($order->created_at) }}                  <!-- 5 دی 1405 -->
{{ jdate($order->created_at, 'Y/m/d H:i') }}     <!-- 1405/10/05 14:30 -->
{{ jago($order->created_at) }}                   <!-- 3 دقیقه قبل -->
{{ jwords($order->created_at) }}                 <!-- شنبه پنجم دی یک هزار و چهارصد و پنج -->
{{ jdigits(jdate($order->created_at)) }}         <!-- ۵ دی ۱۴۰۵ -->
```

خروجی `@jdate`، `@jwords`، `@jago` و `@jdigits` با تابع‌های هم‌نامشان یکسان است. اگر پکیج دیگری هم تابع `jdate()` داشته باشد، این directiveها همچنان متعلق به این پکیج هستند.

## استفاده در Filament

انتخابگرهای تاریخ Filament با متن میلادی کار می‌کنند. برای هر فیلد مشخص کنید تاریخ شمسی مدل چگونه خوانده و نوشته شود:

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

انتخابگر خود Filament تقویم میلادی نشان می‌دهد. برای تقویم شمسی، [ariaieboy/filament-jalali](https://github.com/ariaieboy/filament-jalali) را نصب کنید و `->jalali()` را پیش از این خط‌ها فراخوانی کنید. ستون جدول فقط به یک قالب نیاز دارد:

```php
TextColumn::make('birthday')->formatStateUsing(fn ($state) => $state?->format('j F Y')),
```

## تبدیل و قالب‌بندی

یک Carbon را به تاریخ شمسی تبدیل کنید:

```php
use Negahi\Jalali\Jalali;

[$year, $month, $day] = Jalali::toJalali(2026, 12, 26);  // 1405, 10, 5

jalali(now())->date;              // تاریخ شمسی هر Carbon
jalali(now())->format('Y/m/d');   // یا متن آن
```

سپس تاریخ را برای نمایش قالب‌بندی کنید:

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

تاریخ‌ها، تبدیل و قالب‌بندی در یک برنامه‌ی PHP بدون لاراول هم کار می‌کنند. [اطلاعات بیشتر درباره‌ی تبدیل تاریخ](../convert/)

