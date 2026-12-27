# Install Laravel Jalali in PHP, Go, or Rust

Add the package to an application in Laravel Go, Laravel Rust, or Laravel for PHP, and choose its time zone and language.

## Get the package

```sh
cargo add laravel-jalali
```

```sh
go get github.com/spirket/laravel-jalali
```

```sh
composer require spirket/laravel-jalali
```

## Register it

An application lists its packages in one file: `bootstrap/app.go` in Laravel Go, and `src/app.rs` in Laravel Rust. Add the package there. Laravel for PHP finds it by itself:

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

## Settings

These environment variables change its settings. None of them is required.

| Variable | Default | Sets |
| --- | --- | --- |
| `JALALI_TIMEZONE` | `Asia/Tehran` | The time zone that dates are shown and read in |
| `JALALI_LOCALE` | `fa` | The language of month names and phrases |
| `JALALI_DATE_FORMAT` | `Y-m-d` | How a date looks in JSON and as text |
| `JALALI_DATETIME_FORMAT` | `Y-m-d H:i:s` | How a date and time looks in JSON and as text |
| `JALALI_HOLIDAYS` | | A JSON file that [changes the holidays](../holidays/#change) |

In PHP:

In PHP, the time zone is the one of your application unless you set it, or `Asia/Tehran` when that is UTC. The settings are also in `config/jalali.php`, which `php artisan vendor:publish --tag=jalali-config` makes. The package reads them once, when a date first needs them.

## The weekend

The weekend is Thursday and Friday. Set other days in the same file that lists the package, or in `config/jalali.php` in PHP:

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

## Settings from a panel

When an admin changes the settings in a panel, give the package a function that returns them. It is optional, and the settings above are the fallback:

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
// app/Providers/AppServiceProvider.php, in boot(). The panel saves an array with the keys of config/jalali.php:
// Cache::forever('jalali', ['locale' => 'en', 'weekend' => ['friday']]);
use Illuminate\Support\Facades\Cache;
use Negahi\Jalali\Jalali;

Jalali::settingsUsing(fn () => Cache::get('jalali'));
```

The function runs for each operation, such as formatting a date, and the package never keeps its answer. A change applies at once, without a restart of the server, Octane, or a queue worker. So it must be fast: read from memory or a cache, not from the database. In Go and Rust, it can't use the package's dates itself.

A setting that is missing, `null`, or an empty text comes from the fallback. An empty list is used as it is, such as a weekend without days. When a setting can't be used, such as an unknown time zone, the error goes to the log and the whole answer is replaced by the fallback. Holidays that you [set in code](../holidays/#change) win over the ones from this function.

