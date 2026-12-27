# Query by Jalali month, week, or year

Read the records of one Jalali day, week, month, quarter, or year, and use the index of the column.

A period is a Jalali day, week, month, quarter, or year. In the query, it becomes a range of Gregorian dates, so the database can use the index of the column.

## Filtering by a period

Create a period and use it as a condition of the query:

```rust
use laravel_jalali::Period;

let mehr = Period::month(1405, 7);

let orders = Order::query()
    .filter(mehr.within(Order::created_at))
    .get()
    .await?;

// A DATE column works the same way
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

// A DATE column works the same way
shipped, err := model.Query[Order]().
	Scope(jalali.Within[Order]("shipped_on", mehr)).
	Get(ctx)
```

```php
use Negahi\Jalali\Period;

$mehr = Period::month(1405, 7);

$orders = Order::query()->tap($mehr->within('created_at'))->get();

// A column with a date cast works the same way
$shipped = Order::query()->tap($mehr->within('shipped_on'))->get();
```

The type of the field in the model tells the package whether the column is a `DATE` or a `TIMESTAMP`. In PHP, the cast does this: `JalaliDate::class` or `date` for a `DATE` column. In a query without a model, tell the package yourself: `within('shipped_on', date: true)`.

## Building a monthly report

Count the records of a year by Jalali month, in one query:

```rust
use laravel_jalali::count_by_month;

let sales = count_by_month(Order::query(), Order::created_at, 1405).await?;

sales[0];  // the orders of Farvardin
sales[11]; // the orders of Esfand
```

```go
sales, err := jalali.CountByMonth(ctx, model.Query[Order](), "created_at", 1405)

sales[0]  // the orders of Farvardin
sales[11] // the orders of Esfand
```

```php
use Negahi\Jalali\Period;

$sales = Period::countByMonth(Order::query(), 'created_at', 1405);

$sales[1];  // the orders of Farvardin
$sales[12]; // the orders of Esfand
```

For a sum or another report, go through the months one by one:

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

