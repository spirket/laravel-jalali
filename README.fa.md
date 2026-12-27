<p align="center">
  <a href="https://spirket.github.io/laravel-jalali/fa/"><img src="docs/images/banner.jpg" alt="laravel-jalali: تاریخ شمسی برای لاراول گو، لاراول راست و لاراول PHP. تصویر روزهای سال ۱۴۰۵ را نشان می‌دهد و هر ردیف یک ماه است." width="100%"></a>
</p>

<p align="center">
  <a href="https://spirket.github.io/laravel-jalali/fa/"><b>مستندات</b></a> &nbsp; <a href="README.md"><b>English</b></a>
</p>

<div dir="rtl">

# پکیج تاریخ شمسی لاراول برای PHP، Golang و Rust

پکیج Laravel Jalali تاریخ شمسی (جلالی، هجری شمسی) را به مدل‌ها، فرم‌ها، کوئری‌ها و صفحه‌های برنامه‌ی شما اضافه می‌کند و در دیتابیس همان تاریخ میلادی را نگه می‌دارد. این پکیج با [لاراول گو](https://github.com/laravel/go-framework)، [لاراول راست](https://github.com/laravel/rust-framework) و [لاراول PHP](https://github.com/laravel/framework) نسخه‌های 10 تا 13 کار می‌کند و امکانات و نام‌های آن در هر سه زبان یکسان است.

- **مدل:** با نوع شمسی، فیلد به accessor و mutator نیازی ندارد.
- **اعتبارسنجی:** ۱۹ قانون با پیام فارسی و عربی.
- **کوئری:** فیلتر و شمارش بر اساس روز، هفته، ماه، فصل یا سال شمسی، با استفاده از ایندکس ستون.
- **تعطیلات رسمی:** تعطیلات 1403 تا 1406، روزهای کاری، و فهرستی که بدون نسخه‌ی جدید پکیج تغییر می‌کند.
- **خروجی JSON و صفحه:** «5 دی 1405»، «3 دقیقه قبل» یا هر قالبی با حروف تابع `date` در PHP.
- **هشت زبان**، رقم فارسی و عربی، و عدد به حروف.

## روش کار

</div>

<img src="docs/images/flow-fa.png" alt="فرم ۱۴۰۵/۱۰/۰۵ را می‌فرستد، مدل 1405-10-05 را نگه می‌دارد، دیتابیس 2026-12-26 را ذخیره می‌کند و صفحه شنبه ۵ دی ۱۴۰۵ را نشان می‌دهد." width="100%">

<div dir="rtl">

## نصب

پکیج را در برنامه‌ی خود نصب کنید:

</div>

| | |
| --- | --- |
| **Go** | `go get github.com/spirket/laravel-jalali` |
| **Rust** | `cargo add laravel-jalali` |
| **PHP** | `composer require spirket/laravel-jalali` |

<div dir="rtl">

در Go و Rust، پکیج را در برنامه ثبت کنید. در PHP، لاراول خودش پکیج را پیدا می‌کند و کار دیگری لازم نیست.

</div>

**Go**

```go
import (
	laravel "go.laravel.com"

	jalali "github.com/spirket/laravel-jalali"
)

func Options() laravel.Options {
	return laravel.Options{
		Packages: []laravel.Package{jalali.New()},
	}
}
```

**Rust**

```rust
use laravel::Application;
use laravel::foundation::ApplicationBuilder;
use laravel_jalali::JalaliServiceProvider;

pub fn configure() -> ApplicationBuilder {
    Application::configure().with_providers(|providers| {
        providers.add(JalaliServiceProvider);
    })
}
```

**PHP**

```php
// کاری لازم نیست: لاراول خودش پکیج را پیدا می‌کند.
// برای انتشار فایل تنظیمات: php artisan vendor:publish --tag=jalali-config
```

<div dir="rtl">

برای نگه داشتن تنظیمات در دیتابیس، تا مدیر سایت بدون راه‌اندازی دوباره آن‌ها را تغییر دهد، از `jalali.SettingsUsing` در Go، `settings_using` در Rust یا `Jalali::settingsUsing` در PHP استفاده کنید. [اطلاعات بیشتر درباره‌ی تنظیمات](https://spirket.github.io/laravel-jalali/fa/install/#settings-using)

## مدل‌ها

به فیلد مدل یک نوع شمسی بدهید. به accessor یا mutator نیازی نیست و دیتابیس همان ستون میلادی معمولی را نگه می‌دارد.

</div>

**Go**

```go
type User struct {
	model.Model

	ID        int64           `json:"id"`
	Name      string          `json:"name"`
	Birthday  *jalali.Date    `json:"birthday"` // ستون DATE که می‌تواند NULL باشد
	PaidAt    jalali.DateTime `json:"paid_at"`  // ستون TIMESTAMP
	CreatedAt time.Time       `json:"-"`
	UpdatedAt time.Time       `json:"-"`
}
```

**Rust**

```rust
use laravel::model::model;
use laravel_jalali::{JalaliDate, JalaliDateTime};

#[model]
pub struct User {
    pub id: i64,
    pub name: String,
    pub birthday: Option<JalaliDate>, // ستون DATE که می‌تواند NULL باشد
    pub paid_at: JalaliDateTime,      // ستون TIMESTAMP
    pub created_at: JalaliDateTime,   // لاراول همچنان این‌ها را پر می‌کند
    pub updated_at: JalaliDateTime,
}
```

**PHP**

```php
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

<div dir="rtl">

- **Go:** نوع `CreatedAt` و `UpdatedAt` را `time.Time` نگه دارید، چون لاراول گو فقط همین نوع را خودش پر می‌کند. برای تبدیل یکی از آن‌ها `jalali.From(user.CreatedAt)` و برای تبدیل همه در پاسخ `jalali.JSON(user)` را فراخوانی کنید.
- **PHP:** با trait به نام `SerializesJalaliDates`، مقدار `created_at` و همه‌ی castهای تاریخ در JSON شمسی است.

## اعتبارسنجی

قانون‌ها را به فیلدهای فرم اضافه کنید. قانون‌ها رقم فارسی و لاتین را می‌خوانند و پیام فارسی و عربی دارند.

</div>

**Go**

```go
type StoreBooking struct {
	StartsOn jalali.Date  `json:"starts_on"`
	EndsOn   *jalali.Date `json:"ends_on"`
	Birthday string       `json:"birthday"`
}

func (f *StoreBooking) Rules() validation.Rules {
	return validation.For(f,
		jrule.Field(&f.StartsOn, rule.Required, jrule.TodayOrAfter, jrule.WorkingDay),
		jrule.Field(&f.EndsOn, jrule.AfterOrEqual(&f.StartsOn)),
		jrule.Field(&f.Birthday, rule.Required,
			jrule.Format("d/m/Y"), jrule.MinAge(18).Layout("d/m/Y")),
	)
}
```

**Rust**

```rust
use laravel_jalali::{JalaliDate, jrule};

#[laravel::input]
#[validate(authenticated)]
pub struct StoreBooking {
    #[validate(
        required,
        jrule::today_or_after(),
        jrule::working_day(),
        invalid = "The :attribute field must be a valid Jalali date."
    )]
    starts_on: JalaliDate,

    #[validate(
        jrule::after_or_equal("starts_on"),
        invalid = "The :attribute field must be a valid Jalali date."
    )]
    ends_on: Option<JalaliDate>,

    #[validate(
        required,
        jrule::format(["d/m/Y"]),
        jrule::min_age(18).layout(["d/m/Y"])
    )]
    birthday: String,
}
```

**PHP**

```php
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

<div dir="rtl">

| Go | Rust | PHP: `JalaliRule::` | مقدار فیلد باید باشد |
| --- | --- | --- | --- |
| `Date` `DateTime` `Format("d/m/Y")` | `date()` `datetime()` `format(["d/m/Y"])` | `date()` `dateTime()` `format('d/m/Y')` | تاریخ شمسی واقعی، همراه با ساعت، یا با قالبی مشخص |
| `After(x)` `AfterOrEqual(x)` | `after(x)` `after_or_equal(x)` | `after(x)` `afterOrEqual(x)` | تاریخی بعد از `x`، یا از خود `x` به بعد |
| `Before(x)` `BeforeOrEqual(x)` | `before(x)` `before_or_equal(x)` | `before(x)` `beforeOrEqual(x)` | تاریخی پیش از `x`، یا تا خود `x` |
| `Equal(x)` `NotEqual(x)` `Between(x, y)` | `equal(x)` `not_equal(x)` `between(x, y)` | `equal(x)` `notEqual(x)` `between(x, y)` | مقایسه با تاریخی دیگر |
| `AfterToday` `TodayOrAfter` `BeforeToday` `TodayOrBefore` | `after_today()` `today_or_after()` `before_today()` `today_or_before()` | `afterToday()` `todayOrAfter()` `beforeToday()` `todayOrBefore()` | مقایسه با امروز |
| `Future` `Past` | `future()` `past()` | `future()` `past()` | مقایسه با اکنون |
| `WorkingDay` | `working_day()` | `workingDay()` | روزی که آخر هفته یا تعطیل رسمی نباشد |
| `MinAge(18)` `MaxAge(60)` | `min_age(18)` `max_age(60)` | `minAge(18)` `maxAge(60)` | تاریخ تولد |

در این قانون‌ها، `x` می‌تواند فیلدی دیگر، متن یک تاریخ یا خود تاریخ باشد.

## تاریخ‌ها

تاریخ را با حروف تابع `date` در PHP، با رقم یا به حروف نمایش دهید.

</div>

**Go**

```go
moment.Format("Y/m/d H:i")                    // 1405/10/05 14:30
moment.Format("l j F Y")                      // شنبه 5 دی 1405
moment.Format("%d %B %Y")                     // 05 دی 1405
moment.FormatWord("l jS F Y")                 // شنبه پنجم دی یک هزار و چهارصد و پنج
moment.FormatIn(jalali.English, "l jS F Y")   // Saturday 5th Dey 1405
jalali.ToPersianDigits(moment.Format("Y/m/d")) // ۱۴۰۵/۱۰/۰۵
jalali.NumberToWords(1250000, jalali.Persian) // یک میلیون و دویست و پنجاه هزار
```

**Rust**

```rust
use laravel_jalali::{Locale, number_to_words, to_persian_digits};

moment.format("Y/m/d H:i");                   // 1405/10/05 14:30
moment.format("l j F Y");                     // شنبه 5 دی 1405
moment.format("%d %B %Y");                    // 05 دی 1405
moment.format_word("l jS F Y");               // شنبه پنجم دی یک هزار و چهارصد و پنج
moment.format_in(&Locale::ENGLISH, "l jS F Y"); // Saturday 5th Dey 1405
to_persian_digits(&moment.format("Y/m/d"));   // ۱۴۰۵/۱۰/۰۵
number_to_words(1_250_000, &Locale::PERSIAN); // یک میلیون و دویست و پنجاه هزار
```

**PHP**

```php
use Negahi\Jalali\Jalali;

$moment->format('Y/m/d H:i');              // 1405/10/05 14:30
$moment->format('l j F Y');                // شنبه 5 دی 1405
$moment->format('%d %B %Y');               // 05 دی 1405
$moment->formatWord('l jS F Y');           // شنبه پنجم دی یک هزار و چهارصد و پنج
$moment->format('l jS F Y', 'en');         // Saturday 5th Dey 1405
jdigits($moment->format('Y/m/d'));         // ۱۴۰۵/۱۰/۰۵
Jalali::numberToWords(1250000);            // یک میلیون و دویست و پنجاه هزار
```

<div dir="rtl">

هر متد یک تاریخ جدید برمی‌گرداند و تاریخ اصلی تغییر نمی‌کند.

</div>

**Go**

```go
date.AddDays(30)          // 1405-11-05
date.AddMonths(-1)        // 1405-09-05
date.AddYears(1)          // 1406-10-05
date.WithDay(1)           // 1405-10-01
date.StartOfWeek()        // 1405-10-05
date.EndOfMonth()         // 1405-10-30
date.StartOfQuarter()     // 1405-10-01
date.EndOfYear()          // 1405-12-29

// اگر ماه مقصد کوتاه‌تر باشد، نتیجه آخرین روز آن ماه است.
jalali.D(1405, 6, 31).AddMonths(1)  // 1405-07-30
jalali.D(1403, 12, 30).AddYears(1)  // 1404-12-29
```

**Rust**

```rust
date.add_days(30);        // 1405-11-05
date.add_months(-1);      // 1405-09-05
date.add_years(1);        // 1406-10-05
date.with_day(1);         // 1405-10-01
date.start_of_week();     // 1405-10-05
date.end_of_month();      // 1405-10-30
date.start_of_quarter();  // 1405-10-01
date.end_of_year();       // 1405-12-29

// اگر ماه مقصد کوتاه‌تر باشد، نتیجه آخرین روز آن ماه است.
jalali!(1405/6/31).add_months(1);  // 1405-07-30
jalali!(1403/12/30).add_years(1);  // 1404-12-29
```

**PHP**

```php
$date->addDays(30);        // 1405-11-05
$date->addMonths(-1);      // 1405-09-05
$date->addYears(1);        // 1406-10-05
$date->withDay(1);         // 1405-10-01
$date->startOfWeek();      // 1405-10-05
$date->endOfMonth();       // 1405-10-30
$date->startOfQuarter();   // 1405-10-01
$date->endOfYear();        // 1405-12-29

// اگر ماه مقصد کوتاه‌تر باشد، نتیجه آخرین روز آن ماه است.
JalaliDate::of(1405, 6, 31)->addMonths(1);  // 1405-07-30
JalaliDate::of(1403, 12, 30)->addYears(1);  // 1404-12-29
```

<div dir="rtl">

## کوئری بر اساس ماه شمسی

ماه شمسی در کوئری به یک بازه‌ی میلادی تبدیل می‌شود، بنابراین دیتابیس می‌تواند از ایندکس ستون استفاده کند.

</div>

**Go**

```go
mehr := jalali.MonthPeriod(1405, 7)

orders, err := model.Query[Order]().
	Scope(jalali.Within[Order]("created_at", mehr)).
	Get(ctx)

// ستون DATE هم به همین شکل است
shipped, err := model.Query[Order]().
	Scope(jalali.Within[Order]("shipped_on", mehr)).
	Get(ctx)
```

**Rust**

```rust
use laravel_jalali::Period;

let mehr = Period::month(1405, 7);

let orders = Order::query()
    .filter(mehr.within(Order::created_at))
    .get()
    .await?;

// ستون DATE هم به همین شکل است
let shipped = Order::query()
    .filter(mehr.within(Order::shipped_on))
    .get()
    .await?;
```

**PHP**

```php
use Negahi\Jalali\Period;

$mehr = Period::month(1405, 7);

$orders = Order::query()->tap($mehr->within('created_at'))->get();

// ستونی که cast آن date است هم به همین شکل است
$shipped = Order::query()->tap($mehr->within('shipped_on'))->get();
```

<div dir="rtl">

رکوردهای یک سال را بر اساس ماه شمسی، با یک کوئری بشمارید:

</div>

**Go**

```go
sales, err := jalali.CountByMonth(ctx, model.Query[Order](), "created_at", 1405)

sales[0]  // سفارش‌های فروردین
sales[11] // سفارش‌های اسفند
```

**Rust**

```rust
use laravel_jalali::count_by_month;

let sales = count_by_month(Order::query(), Order::created_at, 1405).await?;

sales[0];  // سفارش‌های فروردین
sales[11]; // سفارش‌های اسفند
```

**PHP**

```php
use Negahi\Jalali\Period;

$sales = Period::countByMonth(Order::query(), 'created_at', 1405);

$sales[1];  // سفارش‌های فروردین
$sales[12]; // سفارش‌های اسفند
```

<div dir="rtl">

## تعطیلات رسمی و روزهای کاری

بررسی کنید یک روز تعطیل رسمی است یا نه و روزهای کاری را بشمارید.

</div>

**Go**

```go
jalali.D(1405, 10, 16).IsHoliday()    // true
jalali.D(1405, 10, 16).Holiday()      // مبعث پیامبر اکرم (ص)
jalali.D(1405, 10, 16).IsWorkingDay() // false
```

**Rust**

```rust
jalali!(1405/10/16).is_holiday();     // true
jalali!(1405/10/16).is_working_day(); // false
jalali!(1405/10/16).holiday();        // Some("مبعث پیامبر اکرم (ص)")
```

**PHP**

```php
JalaliDate::of(1405, 10, 16)->isHoliday();    // true
JalaliDate::of(1405, 10, 16)->holiday();      // مبعث پیامبر اکرم (ص)
JalaliDate::of(1405, 10, 16)->isWorkingDay(); // false
```

**Go**

```go
// ۱۶ دی تعطیل رسمی است و ۱۷ و ۱۸ دی آخر هفته هستند.
jalali.D(1405, 10, 15).AddWorkingDays(1)  // 1405-10-19
jalali.D(1405, 10, 19).AddWorkingDays(-1) // 1405-10-15

jalali.MonthPeriod(1405, 10).WorkingDays() // 20
jalali.MonthPeriod(1405, 10).Holidays()    // تاریخ و نام هر تعطیلی
```

**Rust**

```rust
// ۱۶ دی تعطیل رسمی است و ۱۷ و ۱۸ دی آخر هفته هستند.
jalali!(1405/10/15).add_working_days(1);  // 1405-10-19
jalali!(1405/10/19).add_working_days(-1); // 1405-10-15

Period::month(1405, 10).working_days(); // 20
Period::month(1405, 10).holidays();     // تاریخ و نام هر تعطیلی
```

**PHP**

```php
// ۱۶ دی تعطیل رسمی است و ۱۷ و ۱۸ دی آخر هفته هستند.
JalaliDate::of(1405, 10, 15)->addWorkingDays(1);  // 1405-10-19
JalaliDate::of(1405, 10, 19)->addWorkingDays(-1); // 1405-10-15

Period::month(1405, 10)->workingDays(); // 20
Period::month(1405, 10)->holidays();    // تاریخ و نام هر تعطیلی
```

<div dir="rtl">

اگر تعطیلات یک سال تغییر کرد، در فایل JSON متغیر `JALALI_HOLIDAYS` یا در کد، روزی را اضافه یا حذف کنید. [اطلاعات بیشتر درباره‌ی تعطیلات](https://spirket.github.io/laravel-jalali/fa/holidays/)

</div>

**Go**

```go
err := jalali.SetHolidays(map[jalali.Date]string{
	jalali.D(1406, 2, 5):  "سالگرد شرکت", // یک روز تعطیل جدید
	jalali.D(1406, 1, 14): "",            // تعطیلی که حذف می‌شود
})
```

**Rust**

```rust
use laravel_jalali::{jalali, set_holidays};

set_holidays([
    (jalali!(1406/2/5), "سالگرد شرکت"), // یک روز تعطیل جدید
    (jalali!(1406/1/14), ""),           // تعطیلی که حذف می‌شود
]);
```

**PHP**

```php
use Negahi\Jalali\Jalali;

Jalali::setHolidays([
    '1406-02-05' => 'سالگرد شرکت', // یک روز تعطیل جدید
    '1406-01-14' => null,          // تعطیلی که حذف می‌شود
]);
```

<div dir="rtl">

## نمایش در صفحه

تاریخ را با تابع‌ها یا فیلترهای پکیج در قالب صفحه نمایش دهید.

</div>

**Go**

```html
{{jdate .CreatedAt}}                 <!-- 5 دی 1405 -->
{{jdate "Y/m/d H:i" .CreatedAt}}     <!-- 1405/10/05 14:30 -->
{{jago .CreatedAt}}                  <!-- 3 دقیقه قبل -->
{{jwords "l jS F Y" .CreatedAt}}     <!-- شنبه پنجم دی یک هزار و چهارصد و پنج -->
{{jdate .CreatedAt | jdigits}}       <!-- ۵ دی ۱۴۰۵ -->
```

**Rust**

```html
{{ order.created_at|jdate }}                  <!-- 5 دی 1405 -->
{{ order.created_at|jdate("Y/m/d H:i") }}     <!-- 1405/10/05 14:30 -->
{{ order.created_at|jago }}                   <!-- 3 دقیقه قبل -->
{{ order.created_at|jwords("l jS F Y") }}     <!-- شنبه پنجم دی یک هزار و چهارصد و پنج -->
{{ order.created_at|jdate|jdigits }}          <!-- ۵ دی ۱۴۰۵ -->
```

**PHP**

```html
{{ jdate($order->created_at) }}                  <!-- 5 دی 1405 -->
{{ jdate($order->created_at, 'Y/m/d H:i') }}     <!-- 1405/10/05 14:30 -->
{{ jago($order->created_at) }}                   <!-- 3 دقیقه قبل -->
{{ jwords($order->created_at) }}                 <!-- شنبه پنجم دی یک هزار و چهارصد و پنج -->
{{ jdigits(jdate($order->created_at)) }}         <!-- ۵ دی ۱۴۰۵ -->
```

<div dir="rtl">

## مستندات

</div>

<a href="https://spirket.github.io/laravel-jalali/fa/"><img src="docs/images/site-fa.png" alt="صفحه‌ی اول مستندات با تقویمی که یک روز را در هر دو تقویم، همراه با کد و متن آن نشان می‌دهد" width="100%"></a>

<div dir="rtl">

[راهنمای کامل](https://spirket.github.io/laravel-jalali/fa/) خواندن از متن، مقایسه، زبان‌ها، تنظیمات و تست را برای Go، Rust و PHP توضیح می‌دهد. تقویم آن هر روزی را تبدیل می‌کند.

## اطمینان‌پذیری

- **بدون وضعیت مشترک:** مقدار تاریخ‌ها در جا تغییر نمی‌کند و منطقه‌ی زمانی و زبان هر درخواست آرگومان هستند. هیچ درخواستی تاریخ درخواست دیگر را تغییر نمی‌دهد.
- **بدون اصلاح پنهانی:** ساختن یا خواندن روزی که در تقویم نیست خطاست و به روز کناری تبدیل نمی‌شود. تاریخ میلادی در فیلد شمسی رد می‌شود.
- **داده‌ی استاندارد:** ستون‌ها `DATE` و `TIMESTAMP` میلادی هستند، بنابراین گزارش‌ها، replicaها و سرویس‌های دیگر بدون این پکیج آن‌ها را می‌خوانند.
- **تست عمومی:** تست‌ها با هر push روی SQLite، PostgreSQL و MySQL، در Go، Rust و PHP، اجرا می‌شوند.

هر حالت مرزی تقویم یک نتیجه دارد که در همه‌ی زبان‌ها یکسان است:

| حالت | نتیجه |
| --- | --- |
| یک سال بعد از 1403/12/30 | 1404/12/29 |
| یک ماه بعد از 1405/06/31 | 1405/07/30 |
| ماه‌های کامل از 30 مهر تا 1 آبان | 0 |
| سال‌های کامل از 1403/12/30 تا 1404/12/29 | 1 |
| `1404/12/30` | خطا: سال 1404 کبیسه نیست |
| `2026-10-05` به جای تاریخ شمسی | خطا |
| تولد 30 اسفند در سال عادی | 29 اسفند |

## تست

</div>

```shell
go test ./...
cd rust && cargo test
composer install && composer test
```

<div dir="rtl">

تست‌ها همه‌ی سال‌های کبیسه از ۱۳۰۰ تا ۱۴۵۰، همه‌ی ماه‌های سال ۱ تا ۹۳۷۶، و سال‌های ۱۲۰۰ تا ۱۵۰۱ را در برابر تقویم فارسی ICU بررسی می‌کنند.

## مشارکت

گزارش باگ، ایده و pull request به فارسی یا انگلیسی پذیرفته می‌شود. [راهنمای مشارکت](CONTRIBUTING.fa.md) را ببینید. فایل [AGENTS.md](AGENTS.md) قواعد این مخزن را برای هوش مصنوعی دارد و یک [skill](.agents/skills/laravel-jalali/SKILL.md) استفاده از پکیج را در [برنامه‌ی شما](https://spirket.github.io/laravel-jalali/fa/ai/) به آن یاد می‌دهد.

## مجوز

یکی از پکیج‌های [اسپرکت](https://spirket.github.io/fa/)، ساخته‌ی [مرتضی نگهی](https://github.com/m-negahi). MIT. فایل [LICENSE](LICENSE) حق نشر داده‌های همراه پکیج را دارد. فونت‌های پوشه‌ی `docs/fonts` مجوز SIL Open Font License دارند.

</div>
