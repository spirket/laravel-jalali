# Install Laravel Jalali in PHP, Go, or Rust

Add the package to an application in Laravel for PHP, Laravel Go, or Laravel Rust, and choose its time zone and language.

## Installing the package

Install the package in your application:

```sh
cargo add laravel-jalali
```

```sh
go get github.com/spirket/laravel-jalali
```

```sh
composer require spirket/laravel-jalali
```

## Registering the package

In Go and Rust, add the package to the list of your application, in `bootstrap/app.go` or `src/app.rs`. In PHP, Laravel discovers the package, and nothing else is needed:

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

## Configuration

The package works without any configuration. To change a default, set its variable in `.env`:

| Variable | Default | Description |
| --- | --- | --- |
| `JALALI_TIMEZONE` | `Asia/Tehran` | The time zone that dates are shown and read in |
| `JALALI_LOCALE` | `fa` | The language of month names and phrases |
| `JALALI_DATE_FORMAT` | `Y-m-d` | How a date looks in JSON and as text |
| `JALALI_DATETIME_FORMAT` | `Y-m-d H:i:s` | How a date and time looks in JSON and as text |
| `JALALI_HOLIDAYS` | | A JSON file that [changes the holidays](../holidays/#change) |

In PHP:

In PHP, the default time zone is the time zone of your application, or `Asia/Tehran` if that is UTC. To publish the configuration file `config/jalali.php`, run `php artisan vendor:publish --tag=jalali-config`. The package reads the settings once, when a date first needs them.

## The weekend

The default weekend is Thursday and Friday. To change it, set the days where you register the package, or in `config/jalali.php` in PHP:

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

## Settings from your database

To let an admin change the settings in a panel, give the package a function that returns them. The settings above are then the fallback:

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

A change applies without a restart of the server, Octane, or a queue worker:

- **PHP:** the package calls the function once in each request and each queue job, when a date first needs the settings. The function may read the database, which costs one query. A change applies to the next request or job. In a command that never ends, call `app()->forgetScopedInstances()` in the loop.
- **Go and Rust:** the package calls the function for each operation, such as formatting a date, so a change applies at once. The function must read the settings from memory, as in the example, and must not use the package's dates.

- A setting that is missing, `null`, or an empty string comes from the fallback. An empty list is a value, such as a weekend without days.
- If a setting is invalid, such as an unknown time zone, the error goes to the log and the package uses the fallback for all the settings.
- Holidays that you [set in code](../holidays/#change) take priority over the holidays from this function.

