# به‌روزرسانی Laravel Jalali

پیش از ارتقای Laravel Jalali تغییرات هر نسخه را در تنظیم تعطیلات و پردازش تاریخ شمسی بررسی کنید.

همه‌ی تغییرات در [changelog](https://github.com/spirket/laravel-jalali/blob/main/CHANGELOG.md) آمده است. این نسخه‌ها به تغییر در برنامه‌ی شما نیاز دارند:

## به‌روزرسانی به 0.3

در PHP، closure متد `Jalali::setHolidays` اکنون در هر درخواست و هر job که به تعطیلات نیاز دارد یک بار اجرا می‌شود. در نسخه‌های قدیمی‌تر، در طول عمر پردازه فقط یک بار اجرا می‌شد. اگر closure از دیتابیس می‌خواند، هر درخواستی که به تعطیلات نیاز دارد یک کوئری هزینه دارد. می‌توانید نتیجه را در کش نگه دارید.

## به‌روزرسانی به 0.2

پکیج از `m-negahi/laravel-jalali` به `spirket/laravel-jalali` منتقل شده است:

- **Go:** در importها `github.com/m-negahi/laravel-jalali` را با `github.com/spirket/laravel-jalali` جایگزین کنید. سپس `go get github.com/spirket/laravel-jalali && go mod tidy` را اجرا کنید.
- **PHP:** ابتدا `composer remove m-negahi/laravel-jalali` و سپس `composer require spirket/laravel-jalali` را اجرا کنید. namespace همچنان `Negahi\Jalali` است و کد شما تغییری نمی‌کند.
- **Rust:** چیزی تغییر نمی‌کند. نام crate همچنان `laravel-jalali` است.

