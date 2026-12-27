# اعتبارسنجی تاریخ شمسی در لاراول

تاریخ شمسی فرم را اعتبارسنجی کنید، آن را با فیلدهای دیگر مقایسه کنید و روز کاری یا سن را بررسی کنید.

## اعتبارسنجی فرم

قانون‌های پکیج را به فیلدهای فرم اضافه کنید:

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

همه‌ی پیام‌ها ترجمه‌ی فارسی و عربی دارند. برای اینکه پیام خطا به کاربر بگوید متن یک تاریخ معتبر نیست:

- **Go:** لاراول نوع فیلد را پیش از قانون‌ها بررسی می‌کند و پیام آن فقط می‌گوید فیلد نامعتبر است. با `jrule.Field` پیام می‌گوید فیلد باید یک تاریخ شمسی معتبر باشد.
- **Rust:** پیام `invalid` را برای همین منظور تنظیم کنید.
- **PHP:** از `JalaliRule::date()` استفاده کنید. قانون‌های مقایسه تاریخ همراه با ساعت را هم می‌پذیرند، بنابراین برای پذیرفتن روز تنها، `date()` را هم اضافه کنید.

## قانون‌های موجود

| قانون | مقدار فیلد باید باشد |
| --- | --- |
| `date()` (Rust), `Date` (Go), `date()` (PHP) | یک تاریخ شمسی واقعی |
| `datetime()` (Rust), `DateTime` (Go), `dateTime()` (PHP) | یک تاریخ شمسی واقعی همراه با ساعت |
| `format(["d/m/Y"])` (Rust), `Format("d/m/Y")` (Go), `format('d/m/Y')` (PHP) | متنی با یکی از این قالب‌ها |
| `after(x)` (Rust), `After(x)` (Go), `after(x)` (PHP) `after_or_equal(x)` (Rust), `AfterOrEqual(x)` (Go), `afterOrEqual(x)` (PHP) | تاریخی بعد از `x`، یا از خود `x` به بعد |
| `before(x)` (Rust), `Before(x)` (Go), `before(x)` (PHP) `before_or_equal(x)` (Rust), `BeforeOrEqual(x)` (Go), `beforeOrEqual(x)` (PHP) | تاریخی پیش از `x`، یا تا خود `x` |
| `equal(x)` (Rust), `Equal(x)` (Go), `equal(x)` (PHP) `not_equal(x)` (Rust), `NotEqual(x)` (Go), `notEqual(x)` (PHP) | همان تاریخ `x`، یا تاریخی دیگر |
| `between(x, y)` (Rust), `Between(x, y)` (Go), `between(x, y)` (PHP) | تاریخی از `x` تا `y` |
| `after_today()` (Rust), `AfterToday` (Go), `afterToday()` (PHP) `today_or_after()` (Rust), `TodayOrAfter` (Go), `todayOrAfter()` (PHP) | بعد از امروز، یا از امروز به بعد |
| `before_today()` (Rust), `BeforeToday` (Go), `beforeToday()` (PHP) `today_or_before()` (Rust), `TodayOrBefore` (Go), `todayOrBefore()` (PHP) | پیش از امروز، یا تا امروز |
| `future()` (Rust), `Future` (Go), `future()` (PHP) `past()` (Rust), `Past` (Go), `past()` (PHP) | لحظه‌ای بعد یا پیش از اکنون |
| `working_day()` (Rust), `WorkingDay` (Go), `workingDay()` (PHP) | روزی که آخر هفته یا [تعطیل رسمی](../holidays/) نباشد |
| `min_age(18)` (Rust), `MinAge(18)` (Go), `minAge(18)` (PHP) `max_age(60)` (Rust), `MaxAge(60)` (Go), `maxAge(60)` (PHP) | تاریخ تولد کسی با این سن |

در PHP، هر قانون یک متد `JalaliRule` است و برای قانون‌هایی که به صورت متن می‌نویسید نام هم دارد: `jalali_after_or_equal:starts_on` به جای `JalaliRule::afterOrEqual('starts_on')`.

## مقدارهای مقایسه

در قانون‌های بالا، `x` می‌تواند فیلدی دیگر (`"starts_on"` (Rust), `&f.StartsOn` (Go), `'starts_on'` (PHP))، متن یک تاریخ (`"1405/01/01"`) یا خود تاریخ باشد. قانون‌ها رقم فارسی و عربی را می‌خوانند و تاریخ میلادی مثل `2026-12-26` را نمی‌پذیرند.

تاریخ و زمان از روی روز با هم مقایسه می‌شوند. اگر برای فیلد تاریخ و ساعت فقط تاریخ ارسال شود، ساعت آن نیمه‌شب است. در Go، قانون `DateTime` را روی فیلد `string` بگذارید، چون `jalali.DateTime` همیشه ساعت دارد.

