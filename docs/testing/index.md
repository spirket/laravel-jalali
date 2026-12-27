# Test Jalali dates in Laravel

Fix the time in a test, and check the dates that your application shows.

The package follows the clock of your application, so Laravel's own time helpers also change the Jalali date:

```rust
// tests/new_year.rs
use laravel::Application;
use laravel_jalali::{JalaliDate, jalali};

#[laravel::test]
async fn new_year(app: Application) -> laravel::Result<()> {
    app.travel_to(jalali!(1405/1/1).at(9, 0, 0)?.timestamp());

    assert_eq!(JalaliDate::today().to_string(), "1405-01-01");

    Ok(())
}
```

```go
// tests/feature/new_year_test.go
func TestNewYear(t *testing.T) {
	client := laraveltest.New(t, Options())
	client.TravelTo(jalali.D(1405, 1, 1).At(9, 0, 0).Time())

	if today := jalali.Today(client.Context()); today != jalali.D(1405, 1, 1) {
		t.Errorf("today is %v", today)
	}
}
```

```php
// tests/Feature/NewYearTest.php
use Negahi\Jalali\JalaliDate;
use Tests\TestCase;

class NewYearTest extends TestCase
{
    public function test_new_year(): void
    {
        $this->travelTo(JalaliDate::of(1405, 1, 1)->at(9)->toCarbon());

        $this->assertSame('1405-01-01', JalaliDate::today()->toJalali());
    }
}
```

