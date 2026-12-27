# نصب پکیج تاریخ شمسی در لاراول PHP، Go و Rust

پکیج را به برنامهٔ لاراول گو، لاراول راست یا لاراول PHP اضافه کنید و منطقهٔ زمانی و زبان آن را انتخاب کنید.

## دریافت پکیج

```sh
cargo add laravel-jalali
```

```sh
go get github.com/spirket/laravel-jalali
```

```sh
composer require spirket/laravel-jalali
```

## معرفی به برنامه

هر برنامه پکیج‌هایش را در یک فایل فهرست می‌کند: `bootstrap/app.go` در Laravel Go و `src/app.rs` در Laravel Rust. پکیج را همان‌جا اضافه کنید. در PHP، لاراول خودش آن را پیدا می‌کند:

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
// Nothing to do: Laravel finds the package by itself.
// For a file with its settings: php artisan vendor:publish --tag=jalali-config
```

## تنظیمات

این متغیرهای محیطی تنظیمات را عوض می‌کنند. هیچ‌کدام اجباری نیست.

| متغیر | پیش‌فرض | کاربرد |
| --- | --- | --- |
| `JALALI_TIMEZONE` | `Asia/Tehran` | منطقهٔ زمانی برای نمایش و خواندن تاریخ |
| `JALALI_LOCALE` | `fa` | زبان نام ماه‌ها و عبارت‌ها |
| `JALALI_DATE_FORMAT` | `Y-m-d` | شکل تاریخ در JSON و متن |
| `JALALI_DATETIME_FORMAT` | `Y-m-d H:i:s` | شکل تاریخ و ساعت در JSON و متن |
| `JALALI_HOLIDAYS` | | یک فایل JSON که [تعطیلات را عوض می‌کند](../holidays/#change) |

In PHP:

در PHP، اگر منطقهٔ زمانی را تنظیم نکنید همان منطقهٔ زمانی برنامه است، و اگر آن UTC باشد `Asia/Tehran`. تنظیمات در `config/jalali.php` هم هستند که با `php artisan vendor:publish --tag=jalali-config` ساخته می‌شود. پکیج آن‌ها را یک بار می‌خواند، وقتی اولین تاریخ به آن‌ها نیاز دارد.

## آخر هفته

آخر هفته پنجشنبه و جمعه است. برای تغییر آن، روزها را در همان فایلی بنویسید که پکیج را فهرست می‌کند، یا در PHP در `config/jalali.php`:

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

## تنظیمات از پنل

اگر مدیر تنظیمات را در پنل عوض می‌کند، تابعی به پکیج بدهید که آن‌ها را برگرداند. این کار اختیاری است و تنظیمات بالا جایگزین آن هستند:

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
// What the panel saved. The application fills it when it starts, and after each change.
var saved atomic.Pointer[jalali.Config]

jalali.SettingsUsing(func(cfg *jalali.Config) {
	if panel := saved.Load(); panel != nil {
		cfg.Locale = panel.Locale
		cfg.Weekend = panel.Weekend
	}
})
```

```php
// app/Providers/AppServiceProvider.php, in boot(). Setting is your own model, whose value is an array with the keys of config/jalali.php:
// Setting::create(['name' => 'jalali', 'value' => ['locale' => 'en', 'weekend' => ['friday']]]);
use App\Models\Setting;
use Negahi\Jalali\Jalali;

Jalali::settingsUsing(fn () => Setting::firstWhere('name', 'jalali')?->value);
```

پکیج این تابع را بارها صدا می‌زند، پس تغییر بدون راه‌اندازی دوبارهٔ سرور، Octane یا queue worker اثر می‌کند:

- **PHP:** در هر درخواست و هر job یک بار، وقتی اولین تاریخ به تنظیمات نیاز دارد. تابع می‌تواند از پایگاه داده بخواند، که یک query هزینه دارد. تغییر از درخواست یا job بعدی اثر می‌کند. اگر دستوری از خودتان دارید که هیچ‌وقت تمام نمی‌شود، در حلقهٔ آن `app()->forgetScopedInstances()` را صدا بزنید.
- **Go و Rust:** برای هر عملیات، مثل قالب‌بندی یک تاریخ، پس تغییر همان لحظه اثر می‌کند. تابع آنچه را برنامه در حافظه دارد می‌خواند، مثل نمونهٔ بالا، و خودش نمی‌تواند از تاریخ‌های پکیج استفاده کند.

تنظیمی که نباشد، `null` باشد یا متن خالی باشد از تنظیمات جایگزین می‌آید. فهرست خالی همان‌طور که هست استفاده می‌شود، مثل آخر هفتهٔ بدون روز. اگر تنظیمی قابل استفاده نباشد، مثل منطقهٔ زمانی ناشناخته، خطا در log نوشته می‌شود و تنظیمات جایگزین به جای کل جواب می‌آید. تعطیلاتی که [در کد می‌دهید](../holidays/#change) بر تعطیلات این تابع مقدم‌اند.

