# تاریخ شمسی در مدل لاراول

در مدل‌ها از تاریخ شمسی استفاده کنید و در دیتابیس تاریخ میلادی نگه دارید.

## تعریف فیلدها

به فیلد مدل یک نوع شمسی بدهید. این نوع هنگام خواندن مدل ستون را به تاریخ شمسی و هنگام ذخیره آن را به تاریخ میلادی تبدیل می‌کند، بنابراین به accessor یا mutator نیازی نیست:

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

```go
// models/user.go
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

## ذخیره و تغییر تاریخ

تاریخ شمسی را در فیلد بگذارید و مدل را ذخیره کنید. دیتابیس همان ستون‌های میلادی `DATE` و `TIMESTAMP` را نگه می‌دارد، بنابراین ایندکس، مرتب‌سازی و تابع‌های تاریخ دیتابیس مانند قبل کار می‌کنند:

```rust
use laravel::model::{create, update};
use laravel_jalali::{JalaliDate, JalaliDateTime};

async fn register() -> laravel::Result<()> {
    let birthday = JalaliDate::parse("۱۳۷۰/۰۵/۱۲")?;
    let mut user = create!(User {
        name: "Sara",
        birthday: birthday, // در دیتابیس 1991-08-03 ذخیره می‌شود
        paid_at: JalaliDateTime::now(),
    })
    .await?;

    update!(user { birthday: birthday.add_years(1) }).await?; // در دیتابیس 1992-08-03 ذخیره می‌شود

    Ok(())
}
```

```go
func Register(ctx context.Context) error {
	birthday, err := jalali.ParseDate("۱۳۷۰/۰۵/۱۲")
	if err != nil {
		return err
	}
	user := User{Name: "Sara", Birthday: &birthday, PaidAt: jalali.Now(ctx)}
	if err := model.Create(ctx, &user); err != nil { // در دیتابیس 1991-08-03 ذخیره می‌شود
		return err
	}

	birthday = birthday.AddYears(1)
	return model.Save(ctx, &user) // در دیتابیس 1992-08-03 ذخیره می‌شود
}
```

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

در Go:

نوع `CreatedAt` و `UpdatedAt` را `time.Time` نگه دارید، چون لاراول گو فقط همین نوع را خودش پر می‌کند.

اتصال دیتابیس را در UTC نگه دارید، همان‌طور که لاراول تنظیم می‌کند. در PostgreSQL، گذاشتن `timezone` در `DATABASE_URL` لحظه‌ی اشتباهی در ستون `timestamptz` ذخیره می‌کند.

در PHP:

ستون را با یک تاریخ مقایسه کنید، نه با متن شمسی: `where('birthday', '>', JalaliDate::parse($text))`. لاراول مقدارهایی را که ذخیره می‌کنید cast می‌کند، ولی مقدارهای `where`، `firstOrCreate`، `upsert` و قانون `unique` را نه، و متن شمسی آنجا یک سال میلادی خوانده می‌شود. به همین دلیل `(string) $date` هم میلادی است. برای متنی که مردم می‌خوانند از `format()` یا `toJalali()` استفاده کنید.

## تبدیل فیلدهایی با نوع دیگر

اگر فیلد نوع تاریخ خود لاراول را دارد، مقدار آن را هنگام نمایش تبدیل کنید:

```rust
use laravel_jalali::ToJalali;

let paid = order.created_at.to_jalali();  // از Timestamp
let day = order.shipped_on.to_jalali();   // از civil::Date

paid.timestamp(); // تبدیل به Timestamp
day.gregorian();  // تبدیل به civil::Date
```

```go
paid := jalali.From(order.CreatedAt)       // از time.Time
day := jalali.FromDate(order.ShippedOn)    // از date.Date

paid.Time()     // تبدیل به time.Time
day.Gregorian() // تبدیل به date.Date
```

```php
$paid = jalali($order->created_at); // از Carbon

$paid->format('Y/m/d H:i');
$paid->toCarbon();                  // تبدیل به Carbon
$paid->date->toGregorian();         // 2026-12-26
```

## JSON

فیلد شمسی در JSON به شکل `"1405-10-05"` یا `"1405-10-05 14:30:00"` است. پکیج همه‌ی شکل‌هایی را که [خواندن از متن](../dates/#parse) می‌پذیرد می‌خواند. برای گرفتن تاریخ شمسی از فیلدهایی که نوع خود لاراول را دارند، کل مقدار را تبدیل کنید:

```rust
use laravel::time::Timestamp;

#[derive(serde::Serialize)]
struct OrderResource {
    #[serde(with = "laravel_jalali::as_jalali")]
    shipped_at: Option<Timestamp>,
}
```

```go
// همه‌ی مقدارهای time.Time و date.Date، در هر عمقی، شمسی می‌شوند.
return web.JSON(jalali.JSON(orders))
```

```php
use Illuminate\Database\Eloquent\Model;
use Negahi\Jalali\SerializesJalaliDates;

class Invoice extends Model
{
    // در JSON، مقدار created_at و همه‌ی castهای تاریخ شمسی است.
    use SerializesJalaliDates;
}
```

