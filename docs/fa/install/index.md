# نصب پکیج تاریخ شمسی در لاراول PHP، Go و Rust

پکیج را به برنامه‌ای در لاراول PHP، لاراول گو یا لاراول راست اضافه کنید و منطقه‌ی زمانی و زبان آن را انتخاب کنید.

## نصب پکیج

پکیج را در برنامه‌ی خود نصب کنید:

```sh
cargo add laravel-jalali
```

```sh
go get github.com/spirket/laravel-jalali
```

```sh
composer require spirket/laravel-jalali
```

## ثبت پکیج

در Go و Rust، پکیج را به فهرست پکیج‌های برنامه در `bootstrap/app.go` یا `src/app.rs` اضافه کنید. در PHP، لاراول خودش پکیج را پیدا می‌کند و کار دیگری لازم نیست:

```rust
// src/app.rs
use laravel::Application;
use laravel::foundation::ApplicationBuilder;
use laravel_jalali::JalaliServiceProvider;

pub fn configure() -> ApplicationBuilder {
    Application::configure().with_providers(|providers| {
        providers.add(JalaliServiceProvider);
    })
}
```

```go
// bootstrap/app.go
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

```php
// کاری لازم نیست: لاراول خودش پکیج را پیدا می‌کند.
// برای انتشار فایل تنظیمات: php artisan vendor:publish --tag=jalali-config
```

## تنظیمات

پکیج بدون هیچ تنظیمی کار می‌کند. برای تغییر مقدارهای پیش‌فرض، این متغیرها را در `.env` بنویسید:

| متغیر | پیش‌فرض | توضیح |
| --- | --- | --- |
| `JALALI_TIMEZONE` | `Asia/Tehran` | منطقه‌ی زمانی برای نمایش و خواندن تاریخ |
| `JALALI_LOCALE` | `fa` | زبان نام ماه‌ها و عبارت‌ها |
| `JALALI_DATE_FORMAT` | `Y-m-d` | شکل تاریخ در JSON و متن |
| `JALALI_DATETIME_FORMAT` | `Y-m-d H:i:s` | شکل تاریخ و ساعت در JSON و متن |
| `JALALI_HOLIDAYS` | | یک فایل JSON که [تعطیلات را تغییر می‌دهد](../holidays/#change) |

در PHP:

در PHP، منطقه‌ی زمانی پیش‌فرض همان منطقه‌ی زمانی برنامه است و اگر آن UTC باشد، `Asia/Tehran`. برای انتشار فایل تنظیمات `config/jalali.php`، دستور `php artisan vendor:publish --tag=jalali-config` را اجرا کنید. پکیج تنظیمات را یک بار، هنگام نیاز اولین تاریخ، می‌خواند.

## آخر هفته

آخر هفته به صورت پیش‌فرض پنجشنبه و جمعه است. برای تغییر آن، روزها را همان‌جا که پکیج را ثبت می‌کنید بنویسید. در PHP این تنظیم در `config/jalali.php` است:

```rust
// src/app.rs
use laravel::Application;
use laravel::foundation::ApplicationBuilder;
use laravel_jalali::{JalaliConfig, JalaliServiceProvider, Weekday};

pub fn configure() -> ApplicationBuilder {
    Application::configure()
        .with_providers(|providers| {
            providers.add(JalaliServiceProvider);
        })
        .with_config(|config, _env| {
            config.section_mut::<JalaliConfig>().weekend = vec![Weekday::Friday];
        })
}
```

```go
// bootstrap/app.go
func Options() laravel.Options {
	return laravel.Options{
		Packages: []laravel.Package{
			jalali.New(func(cfg *jalali.Config) {
				cfg.Weekend = []jalali.Weekday{jalali.Friday}
			}),
		},
	}
}
```

```php
// config/jalali.php
return [
    'weekend' => ['friday'],
];
```

## تنظیمات در دیتابیس

برای اینکه مدیر سایت تنظیمات را از پنل تغییر دهد، تابعی به پکیج بدهید که آن‌ها را برگرداند. تنظیمات بالا در این حالت مقدارهای جایگزین هستند:

```rust
use std::sync::RwLock;
use laravel_jalali::{Weekday, settings_using};

/// What the panel saved. The application fills it when it starts, and after each change.
static SAVED: RwLock<Option<(String, Vec<Weekday>)>> = RwLock::new(None);

settings_using(|config| {
    if let Some((locale, weekend)) = &*SAVED.read().unwrap() {
        config.locale = locale.clone();
        config.weekend = weekend.clone();
    }
});
```

```go
// تنظیمات ذخیره‌شده در پنل. برنامه آن را هنگام شروع و پس از هر تغییر پر می‌کند.
var saved atomic.Pointer[jalali.Config]

jalali.SettingsUsing(func(cfg *jalali.Config) {
	if panel := saved.Load(); panel != nil {
		cfg.Locale = panel.Locale
		cfg.Weekend = panel.Weekend
	}
})
```

```php
// در متد boot() از app/Providers/AppServiceProvider.php. مدل Setting از خودتان است و مقدار آن آرایه‌ای با کلیدهای config/jalali.php است:
// Setting::create(['name' => 'jalali', 'value' => ['locale' => 'en', 'weekend' => ['friday']]]);
use App\Models\Setting;
use Negahi\Jalali\Jalali;

Jalali::settingsUsing(fn () => Setting::firstWhere('name', 'jalali')?->value);
```

هر تغییری بدون راه‌اندازی دوباره‌ی سرور، Octane یا queue worker اعمال می‌شود:

- **PHP:** پکیج تابع را در هر درخواست و هر job یک بار، هنگام نیاز اولین تاریخ، فراخوانی می‌کند. تابع می‌تواند از دیتابیس بخواند که یک کوئری هزینه دارد. تغییر از درخواست یا job بعدی اعمال می‌شود. در دستوری که هیچ‌وقت تمام نمی‌شود، `app()->forgetScopedInstances()` را در حلقه‌ی آن فراخوانی کنید.
- **Go و Rust:** پکیج تابع را در هر عملیات، مانند قالب‌بندی یک تاریخ، فراخوانی می‌کند و تغییر بلافاصله اعمال می‌شود. تابع باید تنظیمات را مانند مثال بالا از حافظه بخواند و نباید از تاریخ‌های خود پکیج استفاده کند.

- تنظیمی که نوشته نشده، `null` است یا رشته‌ی خالی است، از مقدار جایگزین خوانده می‌شود. فهرست خالی خودش یک مقدار است، مانند آخر هفته‌ی بدون روز.
- اگر تنظیمی معتبر نباشد، مانند منطقه‌ی زمانی ناشناخته، خطا در لاگ می‌آید و پکیج برای همه‌ی تنظیمات از مقدارهای جایگزین استفاده می‌کند.
- تعطیلاتی که [در کد تعیین می‌کنید](../holidays/#change) بر تعطیلات این تابع اولویت دارند.

