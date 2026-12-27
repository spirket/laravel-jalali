# کوئری بر اساس ماه و سال شمسی در لاراول

رکوردهای یک روز، هفته، ماه، فصل یا سال شمسی را بخوانید و از ایندکس ستون استفاده کنید.

بازه یک روز، هفته، ماه، فصل یا سال شمسی است. در کوئری به بازه‌ای از تاریخ‌های میلادی تبدیل می‌شود، بنابراین دیتابیس می‌تواند از ایندکس ستون استفاده کند.

## فیلتر بر اساس بازه

یک بازه بسازید و آن را به عنوان شرط کوئری استفاده کنید:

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

```go
mehr := jalali.MonthPeriod(1405, 7)

orders, err := model.Query[Order]().
	Scope(jalali.Within[Order]("created_at", mehr)).
	Get(ctx)

// ستون DATE هم به همین شکل است
shipped, err := model.Query[Order]().
	Scope(jalali.Within[Order]("shipped_on", mehr)).
	Get(ctx)
```

```php
use Negahi\Jalali\Period;

$mehr = Period::month(1405, 7);

$orders = Order::query()->tap($mehr->within('created_at'))->get();

// ستونی که cast آن date است هم به همین شکل است
$shipped = Order::query()->tap($mehr->within('shipped_on'))->get();
```

نوع فیلد در مدل مشخص می‌کند ستون `DATE` است یا `TIMESTAMP`. در PHP، این کار با cast است: `JalaliDate::class` یا `date` برای ستون `DATE`. در کوئری بدون مدل، خودتان آن را مشخص کنید: `within('shipped_on', date: true)`.

## ساختن گزارش ماهانه

رکوردهای یک سال را بر اساس ماه شمسی، با یک کوئری بشمارید:

```rust
use laravel_jalali::count_by_month;

let sales = count_by_month(Order::query(), Order::created_at, 1405).await?;

sales[0];  // سفارش‌های فروردین
sales[11]; // سفارش‌های اسفند
```

```go
sales, err := jalali.CountByMonth(ctx, model.Query[Order](), "created_at", 1405)

sales[0]  // سفارش‌های فروردین
sales[11] // سفارش‌های اسفند
```

```php
use Negahi\Jalali\Period;

$sales = Period::countByMonth(Order::query(), 'created_at', 1405);

$sales[1];  // سفارش‌های فروردین
$sales[12]; // سفارش‌های اسفند
```

برای جمع مبلغ یا گزارش‌های دیگر، ماه‌ها را یکی‌یکی پیمایش کنید:

```rust
use laravel_jalali::Period;

for month in Period::year(1405).months() {
    let revenue = Order::query()
        .filter(month.within(Order::created_at))
        .sum(Order::total)
        .await?;
    println!("{} {}", month.from.month_name(), revenue.unwrap_or(0));
}
```

```go
for _, month := range jalali.YearPeriod(1405).Months() {
	revenue, err := model.Query[Order]().
		Scope(jalali.Within[Order]("created_at", month)).
		Sum[int64](ctx, "total")
	if err != nil {
		return err
	}
	fmt.Println(month.From.MonthName(), revenue)
}
```

```php
use Negahi\Jalali\Period;

foreach (Period::year(1405)->months() as $month) {
    $revenue = Order::query()->tap($month->within('created_at'))->sum('total');

    echo $month->from->monthName(), ' ', $revenue, PHP_EOL;
}
```

