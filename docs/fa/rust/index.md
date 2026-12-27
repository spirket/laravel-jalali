# تاریخ شمسی در راست (Rust) با لاراول راست

تاریخ شمسی (جلالی) در برنامه‌ای که با لاراول راست و زبان راست (Rust) نوشته‌اید: نصب پکیج و استفاده از آن در مدل، فرم و کوئری.

## نصب

```sh
cargo add laravel-jalali
```

این پکیج به Rust 1.99 یا جدیدتر و Laravel Rust 0.5 تا 0.7 نیاز دارد. آن را در `src/app.rs` ثبت کنید:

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

## افزودن تاریخ شمسی به مدل

`JalaliDate` و `JalaliDateTime` نوع فیلدهای مدل هستند. دیتابیس همان ستون‌های میلادی معمولی را نگه می‌دارد. [اطلاعات بیشتر درباره‌ی مدل‌ها](../models/)

```rust
// src/models/user.rs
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

## اعتبارسنجی تاریخ

قانون‌های اعتبارسنجی رقم‌های فارسی و لاتین را می‌خوانند. [همه‌ی قانون‌ها](../validation/#rules) را ببینید.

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

## کوئری یک ماه شمسی

ماه شمسی در کوئری به یک بازه‌ی میلادی تبدیل می‌شود، بنابراین دیتابیس می‌تواند از ایندکس ستون استفاده کند. [اطلاعات بیشتر درباره‌ی کوئری‌ها](../queries/)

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

## تبدیل و قالب‌بندی

یک مقدار Rust را به تاریخ شمسی تبدیل کنید:

```rust
use laravel_jalali::{ToJalali, to_jalali};

let (year, month, day) = to_jalali(2026, 12, 26)?;       // 1405, 10, 5

let moment = Timestamp::now().to_jalali();  // تاریخ شمسی هر Timestamp
moment.format("Y/m/d");                     // یا متن آن
```

سپس تاریخ را برای نمایش قالب‌بندی کنید:

```rust
use laravel_jalali::{Locale, number_to_words, to_persian_digits};

moment.format("Y/m/d H:i");                   // => 1405/10/05 14:30
moment.format("l j F Y");                     // => شنبه 5 دی 1405
moment.format("%d %B %Y");                    // => 05 دی 1405
moment.format_word("l jS F Y");               // => شنبه پنجم دی یک هزار و چهارصد و پنج
moment.format_in(&Locale::ENGLISH, "l jS F Y"); // => Saturday 5th Dey 1405
to_persian_digits(&moment.format("Y/m/d"));   // => ۱۴۰۵/۱۰/۰۵
number_to_words(1_250_000, &Locale::PERSIAN); // => یک میلیون و دویست و پنجاه هزار
```

تاریخ‌ها، تبدیل و قالب‌بندی در یک برنامه‌ی Rust بدون لاراول هم کار می‌کنند. در این حالت پکیج را با یک feature دیتابیس اضافه کنید که لاراول برای کامپایل لازم دارد: `cargo add laravel-jalali --features database-sqlite`. [اطلاعات بیشتر درباره‌ی تبدیل تاریخ](../convert/)

با Go کار می‌کنید؟ [تاریخ شمسی در لاراول گو](../go/) را ببینید.

