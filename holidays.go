package jalali

import (
	_ "embed"
	"encoding/json"
	"fmt"
	"iter"
	"log/slog"
	"maps"
	"os"
	"slices"
	"strings"
	"sync"
	"sync/atomic"
)

// Holiday is an official holiday of Iran, or a day off that the application
// added.
type Holiday struct {
	Date Date
	// Name says what the day is for. A day with two occasions has both.
	Name string
}

//go:embed holidays.json
var holidaysJSON []byte

type occasion struct {
	Day     string
	Days    []string
	Persian string `json:"fa"`
	English string `json:"en"`
}

func (o occasion) name(locale Locale) string {
	if locale == English {
		return o.English
	}

	return o.Persian
}

// officialHolidays are the holidays that the package includes: those on a fixed
// day of the Jalali year, and those of the lunar calendar.
type officialHolidays struct {
	everyYear map[[2]int]occasion
	byDate    map[Date][]occasion
	years     map[int]bool
}

// official reads the list the first time that something asks for a holiday.
var official = sync.OnceValue(func() officialHolidays {
	var file struct {
		EveryYear []occasion `json:"every_year"`
		ByYear    []occasion `json:"by_year"`
	}
	if err := json.Unmarshal(holidaysJSON, &file); err != nil {
		panic(err)
	}

	list := officialHolidays{map[[2]int]occasion{}, map[Date][]occasion{}, map[int]bool{}}
	for _, o := range file.EveryYear {
		r := newReader(o.Day)
		month, _ := r.number(2, 2)
		r.literal("-")
		day, _ := r.number(2, 2)
		list.everyYear[[2]int{month, day}] = o
	}
	for _, o := range file.ByYear {
		for _, text := range o.Days {
			d, err := ParseDate(text)
			if err != nil {
				panic(err)
			}
			list.byDate[d] = append(list.byDate[d], o)
			list.years[d.Year] = true
		}
	}

	return list
})

// holidayChanges is what [SetHolidays] changed in the official list. It is nil
// until a call, and the changes are then those of the settings.
var holidayChanges atomic.Pointer[map[Date]string]

// SetHolidays changes the official holidays, for the whole process and at once,
// so an application can keep them in its database and call this when they
// change:
//
//	err := jalali.SetHolidays(map[jalali.Date]string{
//		jalali.D(1406, 2, 5):  "Company anniversary", // a day off to add
//		jalali.D(1406, 1, 14): "",                    // a holiday to remove
//	})
//
// Days that aren't in changes stay as the package has them. Each call replaces
// the changes of the one before and those of [Config], so SetHolidays(nil)
// brings the official list back.
func SetHolidays(changes map[Date]string) error {
	if err := checkHolidays(changes); err != nil {
		return err
	}
	changes = maps.Clone(changes)
	holidayChanges.Store(&changes)

	return nil
}

func checkHolidays(changes map[Date]string) error {
	for d := range changes {
		if !d.IsValid() {
			return fmt.Errorf("jalali: the holiday %04d-%02d-%02d isn't a Jalali date", d.Year, d.Month, d.Day)
		}
	}

	return nil
}

// calendar is the days off for one operation.
type calendar struct {
	cfg     *Config
	changes map[Date]string
}

func daysOff() calendar {
	cfg, asked := ask()
	if set := holidayChanges.Load(); set != nil {
		return calendar{cfg, *set}
	}
	if asked == nil {
		return calendar{cfg, cfg.changes}
	}

	last := askedHolidays.Load()
	if last == nil || last.cfg != cfg || !maps.Equal(last.asked, asked) {
		// The application can change its own map after this.
		last = &holidayAnswer{cfg: cfg, asked: maps.Clone(asked)}
		if err := checkHolidays(last.asked); err != nil {
			slog.Error("The holidays of jalali.SettingsUsing can't be used, so the ones of the configuration are.", "error", err)
			last.changes = current.Load().changes
		} else {
			last.changes = maps.Clone(cfg.changes)
			maps.Copy(last.changes, last.asked)
		}
		askedHolidays.Store(last)
	}

	return calendar{cfg, last.changes}
}

// askedHolidays is what the holidays of [SettingsUsing] last became. It is used
// again only for equal ones.
var askedHolidays atomic.Pointer[holidayAnswer]

type holidayAnswer struct {
	cfg            *Config
	asked, changes map[Date]string
}

// readHolidays reads the changes in a JSON file, such as
// {"1406-02-05": "Company anniversary", "1406-01-14": null}.
//
// It never asks for the settings, because they are still being read.
func readHolidays(path string, locale Locale) (map[Date]string, error) {
	data, err := os.ReadFile(path)
	if err != nil {
		return nil, fmt.Errorf("jalali: JALALI_HOLIDAYS names a file that can't be read: %w", err)
	}
	fail := func(err error) (map[Date]string, error) {
		return nil, fmt.Errorf("jalali: %s must be a JSON object such as {\"1406-02-05\": \"Company anniversary\"}: %w", path, err)
	}
	var names map[string]string
	if err := json.Unmarshal(data, &names); err != nil {
		return fail(err)
	}
	changes := make(map[Date]string, len(names))
	for text, name := range names {
		r := newReader(text)
		r.locale = locale
		d, err := r.wholeDate(text)
		if err != nil {
			return fail(err)
		}
		changes[d] = name
	}

	return changes, nil
}

// HolidaysKnown reports whether the package, or a change of the application,
// has the year's lunar holidays, such as Eid al-Fitr. Their days are official
// only once the year's calendar is published. In other years, only the holidays
// on a fixed Jalali day, such as Nowruz, are known.
func HolidaysKnown(year int) bool {
	if official().years[year] {
		return true
	}
	for d, name := range daysOff().changes {
		if d.Year == year && name != "" {
			return true
		}
	}

	return false
}

// Holiday returns the name of the holiday on d, or "" on any other day. The
// name is in English when that is the default language, and in Persian
// otherwise.
func (d Date) Holiday() string {
	return daysOff().holiday(d)
}

func (c calendar) holiday(d Date) string {
	if name, changed := c.changes[d]; changed {
		return name
	}

	var names []string
	locale, separator := c.cfg.Locale, "، "
	if locale == English {
		separator = ", "
	}
	if o, ok := official().everyYear[[2]int{d.Month, d.Day}]; ok {
		names = append(names, o.name(locale))
	}
	for _, o := range official().byDate[d] {
		names = append(names, o.name(locale))
	}

	return strings.Join(names, separator)
}

// IsHoliday reports whether d is an official holiday of Iran, or a day off that
// the application added. A weekend isn't a holiday by itself.
func (d Date) IsHoliday() bool {
	return daysOff().isHoliday(d)
}

func (c calendar) isHoliday(d Date) bool {
	if name, changed := c.changes[d]; changed {
		return name != ""
	}
	list := official()
	_, everyYear := list.everyYear[[2]int{d.Month, d.Day}]

	return everyYear || len(list.byDate[d]) > 0
}

// IsWorkingDay reports whether d is neither in the weekend nor a holiday.
func (d Date) IsWorkingDay() bool {
	return daysOff().isWorkingDay(d)
}

func (c calendar) isWorkingDay(d Date) bool {
	return !slices.Contains(c.cfg.Weekend, d.Weekday()) && !c.isHoliday(d)
}

// AddWorkingDays returns the date n working days later, or earlier when n is
// negative, such as the day that a payment clears. AddWorkingDays(1) is the
// next working day, and AddWorkingDays(0) is d itself.
func (d Date) AddWorkingDays(n int) Date {
	step, off := 1, daysOff()
	if n < 0 {
		step, n = -1, -n
	}
	for idle := 0; n > 0 && idle < daysWithoutWork; idle++ {
		next := d.AddDays(step)
		if next == d {
			// The calendar ends here.
			break
		}
		d = next
		if off.isWorkingDay(d) {
			n--
			idle = 0
		}
	}

	return d
}

// daysWithoutWork is how long AddWorkingDays looks for a working day, which
// there is none of when the whole week is the weekend.
const daysWithoutWork = 366

// Holidays returns the holidays in the period, in order.
func (p Period) Holidays() []Holiday {
	var holidays []Holiday
	off := daysOff()
	for d := range p.dates() {
		if name := off.holiday(d); name != "" {
			holidays = append(holidays, Holiday{d, name})
		}
	}

	return holidays
}

// WorkingDays returns the number of days in the period that are neither in the
// weekend nor holidays.
func (p Period) WorkingDays() int {
	days, off := 0, daysOff()
	for d := range p.dates() {
		if off.isWorkingDay(d) {
			days++
		}
	}

	return days
}

func (p Period) dates() iter.Seq[Date] {
	return func(yield func(Date) bool) {
		for day := range p.Days() {
			if !yield(p.From.AddDays(day)) {
				return
			}
		}
	}
}
