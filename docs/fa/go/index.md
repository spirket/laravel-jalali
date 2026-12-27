# تاریخ شمسی در گولنگ (Golang) با لاراول گو

تاریخ شمسی (جلالی) در برنامه‌ای که با لاراول گو و زبان گولنگ (Golang) نوشته‌اید: نصب پکیج و استفاده از آن در مدل، فرم و کوئری.

## نصب

```sh
go get github.com/spirket/laravel-jalali
```

این پکیج به Go 1.27 یا جدیدتر و Laravel Go 0.5 نیاز دارد. آن را در `bootstrap/app.go` ثبت کنید:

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

## افزودن تاریخ شمسی به مدل

`jalali.Date` و `jalali.DateTime` نوع فیلدهای مدل هستند. دیتابیس همان ستون‌های میلادی معمولی را نگه می‌دارد. [اطلاعات بیشتر درباره‌ی مدل‌ها](../models/)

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

## اعتبارسنجی تاریخ

قانون‌های اعتبارسنجی رقم‌های فارسی و لاتین را می‌خوانند. [همه‌ی قانون‌ها](../validation/#rules) را ببینید.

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

## کوئری یک ماه شمسی

ماه شمسی در کوئری به یک بازه‌ی میلادی تبدیل می‌شود، بنابراین دیتابیس می‌تواند از ایندکس ستون استفاده کند. [اطلاعات بیشتر درباره‌ی کوئری‌ها](../queries/)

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

## تبدیل و قالب‌بندی

یک مقدار Go را به تاریخ شمسی تبدیل کنید:

```go
year, month, day, err := jalali.ToJalali(2026, 12, 26)   // 1405, 10, 5

jalali.DateOf(time.Now())                  // تاریخ شمسی هر time.Time
jalali.From(time.Now()).Format("Y/m/d")    // یا متن آن
```

سپس تاریخ را برای نمایش قالب‌بندی کنید:

```go
moment.Format("Y/m/d H:i")                    // => 1405/10/05 14:30
moment.Format("l j F Y")                      // => شنبه 5 دی 1405
moment.Format("%d %B %Y")                     // => 05 دی 1405
moment.FormatWord("l jS F Y")                 // => شنبه پنجم دی یک هزار و چهارصد و پنج
moment.FormatIn(jalali.English, "l jS F Y")   // => Saturday 5th Dey 1405
jalali.ToPersianDigits(moment.Format("Y/m/d")) // => ۱۴۰۵/۱۰/۰۵
jalali.NumberToWords(1250000, jalali.Persian) // => یک میلیون و دویست و پنجاه هزار
```

تاریخ‌ها، تبدیل و قالب‌بندی در یک برنامه‌ی Go بدون لاراول هم کار می‌کنند. [اطلاعات بیشتر درباره‌ی تبدیل تاریخ](../convert/)

با Rust کار می‌کنید؟ [تاریخ شمسی در لاراول راست](../rust/) را ببینید.

