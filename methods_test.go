package jalali_test

import (
	"bytes"
	"context"
	"html/template"
	"strings"
	"testing"
	"time"

	"go.laravel.com/date"
	"go.laravel.com/laraveltest"

	jalali "github.com/m-negahi/laravel-jalali"
)

// newYear is a context of Saturday 1 Farvardin 1405, the first day of a week, a
// month, and a year.
func newYear(t *testing.T, clock string) context.Context {
	t.Helper()
	client := laraveltest.New(t, options())
	client.TravelTo(at(t, "1405-01-01 "+clock).Time())

	return client.Context()
}

func TestDatesKnowWhereTheyAreFromToday(t *testing.T) {
	ctx := newYear(t, "00:10")
	today := jalali.D(1405, 1, 1)
	checks := map[string]struct {
		is       func(jalali.Date, context.Context) bool
		from, to jalali.Date
	}{
		"IsToday":        {jalali.Date.IsToday, today, today},
		"IsTomorrow":     {jalali.Date.IsTomorrow, jalali.D(1405, 1, 2), jalali.D(1405, 1, 2)},
		"IsYesterday":    {jalali.Date.IsYesterday, jalali.D(1404, 12, 29), jalali.D(1404, 12, 29)},
		"IsPast":         {jalali.Date.IsPast, jalali.D(1, 1, 1), jalali.D(1404, 12, 29)},
		"IsFuture":       {jalali.Date.IsFuture, jalali.D(1405, 1, 2), jalali.D(9378, 10, 10)},
		"IsCurrentWeek":  {jalali.Date.IsCurrentWeek, today, jalali.D(1405, 1, 7)},
		"IsNextWeek":     {jalali.Date.IsNextWeek, jalali.D(1405, 1, 8), jalali.D(1405, 1, 14)},
		"IsLastWeek":     {jalali.Date.IsLastWeek, jalali.D(1404, 12, 23), jalali.D(1404, 12, 29)},
		"IsCurrentMonth": {jalali.Date.IsCurrentMonth, today, jalali.D(1405, 1, 31)},
		"IsNextMonth":    {jalali.Date.IsNextMonth, jalali.D(1405, 2, 1), jalali.D(1405, 2, 31)},
		"IsLastMonth":    {jalali.Date.IsLastMonth, jalali.D(1404, 12, 1), jalali.D(1404, 12, 29)},
		"IsCurrentYear":  {jalali.Date.IsCurrentYear, today, jalali.D(1405, 12, 29)},
		"IsNextYear":     {jalali.Date.IsNextYear, jalali.D(1406, 1, 1), jalali.D(1406, 12, 29)},
		"IsLastYear":     {jalali.Date.IsLastYear, jalali.D(1404, 1, 1), jalali.D(1404, 12, 29)},
	}
	for name, check := range checks {
		period := jalali.Period{From: check.from, To: check.to}
		for n := -800; n <= 800; n++ {
			d := today.AddDays(n)
			want := n >= today.DiffInDays(check.from) && n <= today.DiffInDays(check.to)
			if check.is(d, ctx) != want || d.Between(check.to, check.from) != want || period.Contains(d) != want {
				t.Fatalf("%s of %v should be %v", name, d, want)
			}
		}
	}
}

func TestDatesDescribeTheirDistanceFromToday(t *testing.T) {
	ctx := newYear(t, "00:10")
	for d, want := range map[jalali.Date]string{
		jalali.D(1405, 1, 2): "tomorrow", jalali.D(1404, 12, 29): "yesterday", jalali.D(1405, 1, 1): "today",
		jalali.D(1405, 1, 4): "in 3 days", jalali.D(1405, 1, 16): "in 2 weeks",
		jalali.D(1404, 10, 1): "3 months ago", jalali.D(1410, 1, 1): "in 5 years",
	} {
		equal(t, d.ForHumansIn(ctx, jalali.English), want)
	}
}

func TestColumnsReadWhatDatabasesWrite(t *testing.T) {
	want := time.Date(2026, time.December, 26, 11, 0, 0, 0, time.UTC)
	for _, value := range []any{want, "2026-12-26 11:00:00", []byte("2026-12-26 11:00:00.000000"), "2026-12-26T11:00:00Z", "2026-12-26 14:30:00+03:30"} {
		var moment jalali.DateTime
		if err := moment.Scan(value); err != nil || !moment.Time().Equal(want) {
			t.Errorf("%v reads as %v, %v", value, moment, err)
		}
	}
	for _, value := range []any{nil, 5, "1405-10-05 25:00", ""} {
		if err := new(jalali.DateTime).Scan(value); err == nil {
			t.Errorf("%v is a moment", value)
		}
	}
	if err := new(jalali.Date).Scan(nil); err == nil {
		t.Error("NULL is a date")
	}
	if _, err := (jalali.DateTime{}).Value(); err == nil {
		t.Error("a zero moment can be stored")
	}
	if _, err := (jalali.Date{}).Value(); err == nil {
		t.Error("a zero date can be stored")
	}
}

func TestMomentsKnowWhereTheyAreFromNow(t *testing.T) {
	ctx := newYear(t, "12:00")
	now := jalali.Now(ctx)
	for text, want := range map[string]string{
		"1405-01-01 12:00:00": "today", "1405-01-01 11:59:59": "past today", "1405-01-01 12:00:01": "future today",
		"1404-12-29 23:59:59": "past yesterday", "1404-12-28 23:59:59": "past",
		"1405-01-02 00:00:00": "future tomorrow", "1405-01-03 00:00:00": "future",
	} {
		moment := at(t, text)
		var got []string
		for _, check := range []struct {
			name string
			is   func(jalali.DateTime, context.Context) bool
		}{
			{"past", jalali.DateTime.IsPast},
			{"future", jalali.DateTime.IsFuture},
			{"yesterday", jalali.DateTime.IsYesterday},
			{"today", jalali.DateTime.IsToday},
			{"tomorrow", jalali.DateTime.IsTomorrow},
		} {
			if check.is(moment, ctx) {
				got = append(got, check.name)
			}
		}
		equal(t, strings.Join(got, " "), want)
		equal(t, moment.IsSameDay(now), strings.Contains(want, "today"))
	}

	// The same moment is on another day in another time zone.
	auckland := now.In(zone(t, "Pacific/Auckland"))
	equal(t, auckland.IsToday(ctx), true)
	equal(t, now.AddHours(3).IsToday(ctx), true)
	equal(t, now.AddHours(3).In(auckland.Location()).IsToday(ctx), false)
	equal(t, now.AddHours(3).In(auckland.Location()).IsTomorrow(ctx), true)
}

func TestAMomentHasThePartsOfItsDate(t *testing.T) {
	for d := jalali.D(1399, 1, 1); d.Year < 1404; d = d.AddDays(1) {
		moment := d.At(14, 30, 9)
		parts := func(year, month, day, week, dayOfYear, quarter, days int, leap, weekday bool, name string, w jalali.Weekday) [11]any {
			return [11]any{year, month, day, week, dayOfYear, quarter, days, leap, weekday, name, w}
		}
		got := parts(moment.Year(), moment.Month(), moment.Day(), moment.WeekOfYear(), moment.DayOfYear(), moment.Quarter(),
			moment.DaysInMonth(), moment.IsLeapYear(), moment.IsWeekday(), moment.MonthName(), moment.Weekday())
		want := parts(d.Year, d.Month, d.Day, d.WeekOfYear(), d.DayOfYear(), d.Quarter(),
			d.DaysInMonth(), d.IsLeapYear(), d.IsWeekday(), d.MonthName(), d.Weekday())
		if got != want {
			t.Fatalf("%v has %v, but its date has %v", moment, got, want)
		}
		if moment.Unix() != moment.Time().Unix() || moment.Weekday().Gregorian() != moment.Time().Weekday() {
			t.Fatalf("%v is %v", moment, moment.Time())
		}
	}
	equal(t, jalali.Saturday.String(), "شنبه")
	equal(t, jalali.Friday.In(jalali.English), "Friday")
}

func TestMomentsChangeOnePart(t *testing.T) {
	moment := at(t, "1403-12-30 14:30:09")
	equal(t, moment.WithYear(1404).String(), "1404-12-29 14:30:09")
	equal(t, moment.WithMonth(1).String(), "1403-01-30 14:30:09")
	equal(t, moment.WithSecond(0).String(), "1403-12-30 14:30:00")
	equal(t, moment.AddWeeks(-1).String(), "1403-12-23 14:30:09")
	equal(t, moment.AddWeeks(2).DiffInWeeks(moment), -2)
	equal(t, moment.IsSameAs("Y-m", at(t, "1403-12-01 00:00")), true)
	equal(t, moment.IsSameAs("Y-m-d", at(t, "1403-12-01 00:00")), false)

	made, err := jalali.NewDateTime(1403, 12, 30, 14, 30, 9)
	equal(t, err, nil)
	equal(t, made, moment)
	for _, wrong := range [][6]int{{1404, 12, 30, 0, 0, 0}, {1403, 12, 30, 24, 0, 0}, {1403, 12, 30, 0, 60, 0}, {1403, 12, 30, 0, 0, -1}} {
		if made, err := jalali.NewDateTime(wrong[0], wrong[1], wrong[2], wrong[3], wrong[4], wrong[5]); err == nil {
			t.Errorf("%v is %v", wrong, made)
		}
	}
}

func TestMomentsCompare(t *testing.T) {
	early, middle, late := at(t, "1405-01-01 10:00"), at(t, "1405-01-01 11:00"), at(t, "1405-01-01 13:00")
	equal(t, middle.Between(early, late), true)
	equal(t, middle.Between(late, early), true)
	equal(t, middle.Between(middle, middle), true)
	equal(t, late.Between(early, middle), false)
	equal(t, early.Min(late), early)
	equal(t, late.Min(early), early)
	equal(t, early.Max(late), late)
	equal(t, late.Max(early), late)
	equal(t, middle.Closest(early, late), early)
	equal(t, middle.Closest(late, early), early)
	equal(t, middle.Farthest(early, late), late)
	equal(t, middle.Farthest(late, early), late)
}

func TestViewFunctionsSayWhatIsWrong(t *testing.T) {
	ctx := newYear(t, "12:00")
	var nobody *jalali.DateTime
	day := date.Date{Year: 2026, Month: time.March, Day: 21}
	for text, want := range map[string]string{
		`{{jdate .day}}`:           "1 فروردین 1405",
		`{{jago .day}}`:            "امروز",
		`{{jago .moment}}`:         "2 ساعت قبل",
		`{{jago .nobody}}`:         "",
		`{{jwords .none}}`:         "",
		`{{jdate}}`:                "has 0 arguments",
		`{{jdate "Y" .day .day}}`:  "has 3 arguments",
		`{{jdate .day "Y/m/d"}}`:   "the layout must be a string",
		`{{jdate "Y/m/d" "1405"}}`: "not string",
		`{{jago 5}}`:               "not int",
	} {
		view := template.Must(template.New("").Funcs(jalali.ViewFuncs(ctx)).Parse(text))
		var out bytes.Buffer
		err := view.Execute(&out, map[string]any{"day": day, "moment": at(t, "1405-01-01 10:00"), "nobody": nobody, "none": nil})
		if err != nil && strings.Contains(err.Error(), want) && want != "" {
			continue
		}
		if err != nil || out.String() != want {
			t.Errorf("%s shows %q, %v", text, out.String(), err)
		}
	}
}
