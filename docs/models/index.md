# Jalali date fields in Laravel models

Use Jalali dates in your models, and keep Gregorian dates in the database.

## Defining fields

Give a field a Jalali type. The type converts the column to a Jalali date when the model is read, and back to a Gregorian date when it is saved, so you don't need an accessor or a mutator:

```rust
// src/models/user.rs
use laravel::model::model;
use laravel_jalali::{JalaliDate, JalaliDateTime};

#[model]
pub struct User {
    pub id: i64,
    pub name: String,
    pub birthday: Option<JalaliDate>, // DATE, may be NULL
    pub paid_at: JalaliDateTime,      // TIMESTAMP
    pub created_at: JalaliDateTime,   // Laravel still fills these in
    pub updated_at: JalaliDateTime,
}
```

```go
// models/user.go
type User struct {
	model.Model

	ID        int64           `json:"id"`
	Name      string          `json:"name"`
	Birthday  *jalali.Date    `json:"birthday"` // DATE, may be NULL
	PaidAt    jalali.DateTime `json:"paid_at"`  // TIMESTAMP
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
        'birthday' => JalaliDate::class,    // DATE, may be NULL
        'paid_at' => JalaliDateTime::class, // TIMESTAMP
    ];
}
```

## Saving and changing dates

Set the field to a Jalali date and save the model. The database keeps ordinary Gregorian `DATE` and `TIMESTAMP` columns, so indexes, sorting, and the date functions of the database keep working:

```rust
use laravel::model::{create, update};
use laravel_jalali::{JalaliDate, JalaliDateTime};

async fn register() -> laravel::Result<()> {
    let birthday = JalaliDate::parse("۱۳۷۰/۰۵/۱۲")?;
    let mut user = create!(User {
        name: "Sara",
        birthday: birthday, // stores 1991-08-03
        paid_at: JalaliDateTime::now(),
    })
    .await?;

    update!(user { birthday: birthday.add_years(1) }).await?; // stores 1992-08-03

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
	if err := model.Create(ctx, &user); err != nil { // stores 1991-08-03
		return err
	}

	birthday = birthday.AddYears(1)
	return model.Save(ctx, &user) // stores 1992-08-03
}
```

```php
$user = User::create([
    'name' => 'Sara',
    'birthday' => '۱۳۷۰/۰۵/۱۲', // stores 1991-08-03
    'paid_at' => jalali(),      // now
]);

$user->birthday->format('j F Y'); // 12 مرداد 1370
$user->birthday->age();

$user->update(['birthday' => $user->birthday->addYears(1)]); // stores 1992-08-03
```

In Go:

Keep `CreatedAt` and `UpdatedAt` as `time.Time`, because Laravel Go fills in only that type.

Keep the connection in UTC, as Laravel sets it. On PostgreSQL, a `timezone` in `DATABASE_URL` stores the wrong moment in a `timestamptz` column.

In PHP:

Compare a column with a date, not with Jalali text: `where('birthday', '>', JalaliDate::parse($text))`. Laravel casts the values that you save, but not those of `where`, `firstOrCreate`, `upsert`, or the `unique` rule, and Jalali text there would be read as a Gregorian year. As a string, `(string) $date` is Gregorian for the same reason. For text that people read, use `format()` or `toJalali()`.

## Converting fields of other types

If a field keeps Laravel's own date type, convert the value where you show it:

```rust
use laravel_jalali::ToJalali;

let paid = order.created_at.to_jalali();  // from Timestamp
let day = order.shipped_on.to_jalali();   // from civil::Date

paid.timestamp(); // back to Timestamp
day.gregorian();  // back to civil::Date
```

```go
paid := jalali.From(order.CreatedAt)       // from time.Time
day := jalali.FromDate(order.ShippedOn)    // from date.Date

paid.Time()     // back to time.Time
day.Gregorian() // back to date.Date
```

```php
$paid = jalali($order->created_at); // from Carbon

$paid->format('Y/m/d H:i');
$paid->toCarbon();                  // back to Carbon
$paid->date->toGregorian();         // 2026-12-26
```

## JSON

In JSON, a Jalali field is `"1405-10-05"` or `"1405-10-05 14:30:00"`. The package reads every form that [parsing](../dates/#parse) accepts. To get Jalali dates from fields that keep Laravel's own types, convert the whole value:

```rust
use laravel::time::Timestamp;

#[derive(serde::Serialize)]
struct OrderResource {
    #[serde(with = "laravel_jalali::as_jalali")]
    shipped_at: Option<Timestamp>,
}
```

```go
// Every time.Time and date.Date inside the value, at any depth, is a Jalali date.
return web.JSON(jalali.JSON(orders))
```

```php
use Illuminate\Database\Eloquent\Model;
use Negahi\Jalali\SerializesJalaliDates;

class Invoice extends Model
{
    // created_at and every date cast are Jalali in JSON.
    use SerializesJalaliDates;
}
```

