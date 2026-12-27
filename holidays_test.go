package jalali_test

import (
	"os"
	"path/filepath"
	"strings"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	laravel "go.laravel.com"
	"go.laravel.com/laraveltest"

	jalali "github.com/spirket/laravel-jalali"
)

func TestOfficialHolidays(t *testing.T) {
	// The numbers that the official calendars of these years have.
	for year, days := range map[int]int{1403: 27, 1404: 26, 1405: 26, 1406: 27} {
		equal(t, len(jalali.YearPeriod(year).Holidays()), days)
		equal(t, jalali.HolidaysKnown(year), true)
	}
	equal(t, jalali.HolidaysKnown(1407), false)
	equal(t, len(jalali.YearPeriod(1407).Holidays()), 10)
	equal(t, len(jalali.YearPeriod(1408).Holidays()), 11)

	equal(t, jalali.D(1405, 1, 1).Holiday(), "آغاز نوروز، عید فطر")
	equal(t, jalali.D(1405, 10, 5).IsHoliday(), false)
	equal(t, jalali.D(1405, 10, 16).At(9, 0, 0).IsHoliday(), true)

	// 16 Dey 1405 is a Wednesday, before the weekend.
	tuesday := jalali.D(1405, 10, 15)
	equal(t, tuesday.At(9, 0, 0).IsWorkingDay(), true)
	equal(t, tuesday.AddWorkingDays(1), jalali.D(1405, 10, 19))
	equal(t, jalali.D(1405, 10, 19).AddWorkingDays(-1), tuesday)
	equal(t, tuesday.AddWorkingDays(0), tuesday)
	equal(t, jalali.D(1405, 12, 28).AddWorkingDays(1), jalali.D(1406, 1, 7))

	dey := jalali.MonthPeriod(1405, 10)
	equal(t, dey.WorkingDays(), 20)
	equal(t, dey.Holidays()[0].Date, jalali.D(1405, 10, 2))
}

func TestHolidaysCanChange(t *testing.T) {
	t.Cleanup(func() { _ = jalali.Configure(jalali.Config{}) })

	added, removed := jalali.D(1406, 2, 5), jalali.D(1406, 1, 14)
	err := jalali.SetHolidays(map[jalali.Date]string{added: "سالگرد شرکت", removed: "", jalali.D(1407, 1, 5): "عید"})
	if err != nil {
		t.Fatal(err)
	}
	equal(t, added.Holiday(), "سالگرد شرکت")
	equal(t, removed.IsHoliday(), false)
	equal(t, jalali.D(1406, 1, 1).IsHoliday(), true)
	equal(t, jalali.HolidaysKnown(1407), true)
	if jalali.SetHolidays(map[jalali.Date]string{{Year: 1404, Month: 12, Day: 30}: "x"}) == nil {
		t.Error("30 Esfand 1404 is a holiday")
	}

	if err := jalali.SetHolidays(nil); err != nil {
		t.Fatal(err)
	}
	equal(t, added.IsHoliday(), false)
	equal(t, removed.IsHoliday(), true)

	file := filepath.Join(t.TempDir(), "holidays.json")
	write := func(text string) {
		if err := os.WriteFile(file, []byte(text), 0o600); err != nil {
			t.Fatal(err)
		}
	}
	write(`{"1406-02-05": "سالگرد شرکت", "1406-01-14": null}`)
	laraveltest.New(t, laravel.Options{Packages: []laravel.Package{jalali.New()}},
		laraveltest.Env(map[string]string{"JALALI_HOLIDAYS": file}))
	equal(t, added.Holiday(), "سالگرد شرکت")
	equal(t, removed.IsHoliday(), false)

	// A day in the settings wins over the file.
	if err := jalali.Configure(jalali.Config{HolidaysFile: file, Holidays: map[jalali.Date]string{added: ""}}); err != nil {
		t.Fatal(err)
	}
	equal(t, added.IsHoliday(), false)

	write(`{"1404-12-30": "x"}`)
	for path, says := range map[string]string{file: "JSON object", file + ".missing": "JALALI_HOLIDAYS"} {
		if err := jalali.Configure(jalali.Config{HolidaysFile: path}); err == nil || !strings.Contains(err.Error(), says) {
			t.Errorf("%s: %v", path, err)
		}
	}

	everyDay := []jalali.Weekday{0, 1, 2, 3, 4, 5, 6}
	if err := jalali.Configure(jalali.Config{Locale: jalali.English, Weekend: everyDay}); err != nil {
		t.Fatal(err)
	}
	equal(t, jalali.D(1405, 1, 1).Holiday(), "Nowruz, Eid al-Fitr")
	// No day is a working day, and the search for one ends.
	equal(t, jalali.D(1405, 1, 1).AddWorkingDays(1).After(jalali.D(1405, 1, 1)), true)
}

func TestSettingsUsing(t *testing.T) {
	configure(t, jalali.Config{Timezone: "Asia/Kabul"})
	t.Cleanup(func() { jalali.SettingsUsing(nil) })

	var saved jalali.Config
	asked := 0
	jalali.SettingsUsing(func(cfg *jalali.Config) {
		asked++
		timezone := cfg.Timezone
		*cfg = saved
		if cfg.Timezone == "same" {
			cfg.Timezone = timezone
		}
	})
	day, evening := jalali.D(1405, 10, 5), time.Date(2026, 12, 25, 20, 0, 0, 0, time.UTC)
	equal(t, day.Format("j F"), "5 دی")
	equal(t, asked, 1)

	// Each change applies to the next operation, and what is empty comes from the configuration.
	saved.Locale = "en"
	equal(t, day.Format("j F"), "5 Dey")
	saved.DateFormat = "Y/m/d"
	equal(t, day.String(), "1405/10/05")
	equal(t, jalali.From(evening).String(), "1405-10-05 00:30:00")
	saved.Timezone = "Asia/Tehran"
	equal(t, jalali.From(evening).String(), "1405-10-04 23:30:00")
	saved.Timezone = "same"
	equal(t, jalali.From(evening).String(), "1405-10-05 00:30:00")

	// The application's own list can change in place.
	saved.Weekend = []jalali.Weekday{jalali.Friday}
	equal(t, jalali.D(1405, 10, 10).IsWeekend(), false)
	saved.Weekend[0] = jalali.Thursday
	equal(t, jalali.D(1405, 10, 10).IsWeekend(), true)
	saved.Weekend = []jalali.Weekday{}
	equal(t, jalali.D(1405, 10, 10).IsWeekend(), false)
	saved.Holidays = map[jalali.Date]string{day: "a"}
	equal(t, day.Holiday(), "a")
	saved.Holidays[day] = "b"
	equal(t, day.Holiday(), "b")
	saved.Locale = "fa"
	equal(t, day.Format("j F"), "5 دی")
	equal(t, day.Holiday(), "b")
	delete(saved.Holidays, day)
	equal(t, day.Holiday(), "")
	saved.Holidays[day] = "b"

	// A day that isn't in the calendar leaves the holidays of the configuration, and nothing else.
	saved.Holidays[jalali.Date{Year: 1404, Month: 12, Day: 30}] = "c"
	equal(t, day.IsHoliday(), false)
	equal(t, day.String(), "1405/10/05")
	delete(saved.Holidays, jalali.Date{Year: 1404, Month: 12, Day: 30})
	equal(t, day.Holiday(), "b")

	// One operation asks once.
	asked = 0
	jalali.MonthPeriod(1405, 10).WorkingDays()
	day.AddWorkingDays(30)
	_ = day.String()
	equal(t, asked, 3)

	if err := jalali.SetHolidays(nil); err != nil {
		t.Fatal(err)
	}
	equal(t, day.IsHoliday(), false)

	// Settings that can't be used leave the configuration, and a later answer works again.
	for _, wrong := range []jalali.Config{{Timezone: "Tehran"}, {Locale: "xx"}, {HolidaysFile: "/no/such/file"}} {
		wrong.DateFormat = "d"
		saved = wrong
		equal(t, day.String(), "1405-10-05")
		equal(t, day.String(), "1405-10-05")
	}
	saved = jalali.Config{DateFormat: "d"}
	equal(t, day.String(), "05")

	jalali.SettingsUsing(nil)
	equal(t, day.String(), "1405-10-05")
}

func TestSettingsUsingWithHolidaysOfTheConfiguration(t *testing.T) {
	file := filepath.Join(t.TempDir(), "holidays.json")
	if err := os.WriteFile(file, []byte(`{"1405-10-06": "file", "1405-10-07": "file"}`), 0o600); err != nil {
		t.Fatal(err)
	}
	fifth, sixth, seventh := jalali.D(1405, 10, 5), jalali.D(1405, 10, 6), jalali.D(1405, 10, 7)
	configure(t, jalali.Config{HolidaysFile: file, Holidays: map[jalali.Date]string{fifth: "own", sixth: "own"}})
	t.Cleanup(func() { jalali.SettingsUsing(nil) })
	names := func() [3]string { return [3]string{fifth.Holiday(), sixth.Holiday(), seventh.Holiday()} }

	jalali.SettingsUsing(func(cfg *jalali.Config) { cfg.Locale = jalali.English })
	equal(t, names(), [3]string{"own", "own", "file"})
	jalali.SettingsUsing(func(cfg *jalali.Config) { cfg.Holidays = nil })
	equal(t, names(), [3]string{"own", "own", "file"})
	jalali.SettingsUsing(func(cfg *jalali.Config) { cfg.Holidays[seventh] = "" })
	equal(t, names(), [3]string{"own", "own", ""})
	jalali.SettingsUsing(func(cfg *jalali.Config) { cfg.Holidays = map[jalali.Date]string{} })
	equal(t, names(), [3]string{"", "file", "file"})
	jalali.SettingsUsing(func(cfg *jalali.Config) { cfg.HolidaysFile = "" })
	equal(t, names(), [3]string{"own", "own", ""})
	jalali.SettingsUsing(nil)
	equal(t, names(), [3]string{"own", "own", "file"})
}

func TestSettingsUsingInManyGoroutines(t *testing.T) {
	t.Cleanup(func() { jalali.SettingsUsing(nil) })
	var english atomic.Bool
	jalali.SettingsUsing(func(cfg *jalali.Config) {
		if english.Load() {
			cfg.Locale, cfg.DateFormat = jalali.English, "j F"
		}
	})
	var group sync.WaitGroup
	for range 4 {
		group.Go(func() {
			for i := range 500 {
				english.Store(i%2 == 0)
				if text := jalali.D(1405, 10, 5).String(); text != "1405-10-05" && text != "5 Dey" {
					t.Errorf("a mix of two settings: %s", text)
				}
			}
		})
	}
	group.Wait()
}
