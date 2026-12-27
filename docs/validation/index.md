# Validate Jalali dates in Laravel

Refuse a day that doesn't exist, compare it with another field, or ask for a working day or an age.

## A form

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

```go
type StoreBooking struct {
	StartsOn jalali.Date  `json:"starts_on"`
	EndsOn   *jalali.Date `json:"ends_on"`
	Birthday string       `json:"birthday"`
}

func (f *StoreBooking) Rules() validation.Rules {
	return validation.For(f,
		jrule.Field(&f.StartsOn, rule.Required, jrule.TodayOrAfter, jrule.WorkingDay),
		jrule.Field(&f.EndsOn, jrule.AfterOrEqual(&f.StartsOn)),
		jrule.Field(&f.Birthday, rule.Required,
			jrule.Format("d/m/Y"), jrule.MinAge(18).Layout("d/m/Y")),
	)
}
```

```php
// app/Http/Requests/StoreBooking.php
use Illuminate\Foundation\Http\FormRequest;
use Negahi\Jalali\JalaliRule;

class StoreBooking extends FormRequest
{
    public function rules(): array
    {
        return [
            'starts_on' => ['required', JalaliRule::date(), JalaliRule::todayOrAfter(), JalaliRule::workingDay()],
            'ends_on' => ['nullable', JalaliRule::date(), JalaliRule::afterOrEqual('starts_on')],
            'birthday' => ['required', JalaliRule::format('d/m/Y'), JalaliRule::minAge(18)->layout('d/m/Y')],

            // Each rule has a name too.
            'paid_at' => 'nullable|jalali_datetime|jalali_past',
        ];
    }
}
```

Laravel checks a field's type before its rules, and says only that the field is invalid when the text isn't a date. In Go, `jrule.Field` says that it must be a valid Jalali date. In Rust, the `invalid` message does. In PHP, `JalaliRule::date()` does, and a rule that compares also accepts a date with a time, so add `date()` for a day alone. All messages come with Persian and Arabic translations.

## Rules

| Rule | Requires |
| --- | --- |
| `date()` (Rust), `Date` (Go), `date()` (PHP) | A real Jalali date |
| `datetime()` (Rust), `DateTime` (Go), `dateTime()` (PHP) | A real Jalali date with a time |
| `format(["d/m/Y"])` (Rust), `Format("d/m/Y")` (Go), `format('d/m/Y')` (PHP) | Text in one of the layouts |
| `after(x)` (Rust), `After(x)` (Go), `after(x)` (PHP) `after_or_equal(x)` (Rust), `AfterOrEqual(x)` (Go), `afterOrEqual(x)` (PHP) | A date after `x`, or from `x` |
| `before(x)` (Rust), `Before(x)` (Go), `before(x)` (PHP) `before_or_equal(x)` (Rust), `BeforeOrEqual(x)` (Go), `beforeOrEqual(x)` (PHP) | A date before `x`, or up to `x` |
| `equal(x)` (Rust), `Equal(x)` (Go), `equal(x)` (PHP) `not_equal(x)` (Rust), `NotEqual(x)` (Go), `notEqual(x)` (PHP) | The same date as `x`, or another |
| `between(x, y)` (Rust), `Between(x, y)` (Go), `between(x, y)` (PHP) | A date from `x` to `y` |
| `after_today()` (Rust), `AfterToday` (Go), `afterToday()` (PHP) `today_or_after()` (Rust), `TodayOrAfter` (Go), `todayOrAfter()` (PHP) | A date after today, or from today |
| `before_today()` (Rust), `BeforeToday` (Go), `beforeToday()` (PHP) `today_or_before()` (Rust), `TodayOrBefore` (Go), `todayOrBefore()` (PHP) | A date before today, or up to today |
| `future()` (Rust), `Future` (Go), `future()` (PHP) `past()` (Rust), `Past` (Go), `past()` (PHP) | A moment after or before now |
| `working_day()` (Rust), `WorkingDay` (Go), `workingDay()` (PHP) | A day that is neither in the weekend nor [a holiday](../holidays/) |
| `min_age(18)` (Rust), `MinAge(18)` (Go), `minAge(18)` (PHP) `max_age(60)` (Rust), `MaxAge(60)` (Go), `maxAge(60)` (PHP) | The birthday of someone of that age |

In PHP, each rule is a method of `JalaliRule`, and has a name for rules written as text: `jalali_after_or_equal:starts_on` for `JalaliRule::afterOrEqual('starts_on')`.

## What a rule compares with

`x` is another field (`"starts_on"` (Rust), `&f.StartsOn` (Go), `'starts_on'` (PHP)), a date as text (`"1405/01/01"`), or a date. The rules read Persian and Arabic digits, and refuse a Gregorian date such as `2026-12-26`.

A date compares with a moment by its day. A field for a date and time that is sent as a date alone is its midnight, and is compared as that. In Go, use the `DateTime` rule on a `string` field, because a `jalali.DateTime` always has a time.

