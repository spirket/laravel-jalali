# Upgrade Laravel Jalali

Check how Laravel Jalali releases affect holiday rules and date handling before upgrading your application.

The [changelog](https://github.com/spirket/laravel-jalali/blob/main/CHANGELOG.md) has every change. These versions need a change in your application:

## Upgrading to 0.3

In PHP, the closure that you give to `Jalali::setHolidays` now runs once in each request and each queue job that needs the holidays. In older versions, it ran once in the life of the process. If the closure reads the database, it now costs one query in each request that needs the holidays. You may cache its result.

## Upgrading to 0.2

The package moved from `m-negahi/laravel-jalali` to `spirket/laravel-jalali`:

- **Go:** replace `github.com/m-negahi/laravel-jalali` with `github.com/spirket/laravel-jalali` in your imports. Then run `go get github.com/spirket/laravel-jalali && go mod tidy`.
- **PHP:** run `composer remove m-negahi/laravel-jalali`, then `composer require spirket/laravel-jalali`. The namespace is still `Negahi\Jalali`, so your code doesn't change.
- **Rust:** nothing changes. The name of the crate is still `laravel-jalali`.

