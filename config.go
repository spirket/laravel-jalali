package jalali

import (
	"cmp"
	"fmt"
	"log/slog"
	"maps"
	"slices"
	"strings"
	"sync/atomic"
	"time"
	_ "time/tzdata" // Asia/Tehran loads on servers without a zoneinfo database.

	"go.laravel.com/config"
)

// Config is the package's settings, which every date in the process shares.
type Config struct {
	// Timezone is the time zone that dates are shown and read in.
	// JALALI_TIMEZONE sets it, and it is Asia/Tehran unless set.
	Timezone string
	// Locale is the language that dates are written in. JALALI_LOCALE sets it,
	// and it is fa unless set.
	Locale Locale
	// DateFormat and DateTimeFormat are the layouts that String and JSON use.
	// JALALI_DATE_FORMAT and JALALI_DATETIME_FORMAT set them, and they are
	// "Y-m-d" and "Y-m-d H:i:s" unless set.
	DateFormat     string
	DateTimeFormat string
	// Weekend are the days off. They are Thursday and Friday unless set.
	Weekend []Weekday
	// Holidays changes the official holidays that the package includes: a name
	// adds a day off, and "" removes one. [SetHolidays] changes them later.
	Holidays map[Date]string
	// HolidaysFile is a JSON file with such changes, which JALALI_HOLIDAYS sets:
	// {"1406-02-05": "Company anniversary", "1406-01-14": null}. A day in
	// Holidays wins over the same day in the file.
	HolidaysFile string

	location *time.Location
	// changes are the holidays of the file and of Holidays, together.
	changes map[Date]string
}

// The formats that Config has unless set, which the parsers read by themselves.
const (
	usualDateFormat     = "Y-m-d"
	usualDateTimeFormat = "Y-m-d H:i:s"
)

func defaults() Config {
	return Config{
		Timezone:       "Asia/Tehran",
		Locale:         Persian,
		DateFormat:     usualDateFormat,
		DateTimeFormat: usualDateTimeFormat,
		Weekend:        []Weekday{Thursday, Friday},
	}
}

var (
	current atomic.Pointer[Config]
	// resolver is the function of [SettingsUsing], if any.
	resolver atomic.Pointer[func(cfg *Config)]
	// resolved is what the resolver's last answer became. It is used again only
	// for an equal answer, to save reading its time zone and file again.
	resolved atomic.Pointer[resolution]
)

// The holidays of an answer aren't in its resolution, because the list can be
// long. Only [daysOff] reads them.
type resolution struct {
	base, asked, built *Config
}

func init() {
	if err := Configure(Config{}); err != nil {
		panic(err)
	}
}

// SettingsUsing asks the application for the settings, such as those that an
// admin changes in a panel:
//
//	jalali.SettingsUsing(func(cfg *jalali.Config) {
//		saved := panel.Load()
//		cfg.Locale = saved.Locale
//		cfg.Weekend = saved.Weekend
//	})
//
// cfg has the settings of [New] or [Configure]. They stay where change leaves a
// field alone, or sets it to "" or nil. A list that is empty and not nil is used
// as it is, such as a weekend without days. change is called for each
// operation, such as formatting a date, and its answer is never kept, so a
// change applies at once. Make it fast: read the settings from memory or a
// cache, not from the database. It can run in several goroutines at once, and it
// can't use the dates of this package itself. For a long list of holidays, call
// [SetHolidays] when the list changes, which costs nothing in each operation.
//
// Settings that can't be used, such as an unknown time zone, are written to the
// log, and those of [New] or [Configure] are used. Holidays that [SetHolidays]
// set win over the ones here. SettingsUsing(nil) stops asking.
func SettingsUsing(change func(cfg *Config)) {
	if change == nil {
		resolver.Store(nil)
		return
	}
	resolver.Store(&change)
}

// settings returns the settings of now. An operation that needs them more than
// once asks once, so that they can't change in the middle of it.
func settings() *Config {
	cfg, _ := ask()

	return cfg
}

// ask returns the settings of now, and the holidays that the application gave
// with them. They are the application's own map, which nothing has checked, and
// nil when the changes of the settings are all there is.
func ask() (*Config, map[Date]string) {
	base, change := current.Load(), resolver.Load()
	if change == nil {
		return base, nil
	}

	asked := base.clone()
	(*change)(asked)
	holidays := asked.Holidays
	if holidays == nil {
		holidays = base.Holidays
	}
	asked.Holidays = nil
	last := resolved.Load()
	same := last != nil && last.base == base && last.asked.equal(asked)
	if same && last.built != nil {
		return last.built, holidays
	}
	// The application can change its own slice after this.
	next := &resolution{base: base, asked: asked.clone()}
	built, err := asked.build(base)
	if err != nil {
		if !same {
			slog.Error("The settings of jalali.SettingsUsing can't be used, so the ones of the configuration are.", "error", err)
		}
		resolved.Store(next)
		return base, nil
	}
	next.built = built
	resolved.Store(next)

	return built, holidays
}

func (c *Config) clone() *Config {
	copied := *c
	copied.Weekend = slices.Clone(c.Weekend)
	copied.Holidays = maps.Clone(c.Holidays)

	return &copied
}

// equal compares everything but the holidays.
func (c *Config) equal(other *Config) bool {
	return c.Timezone == other.Timezone && c.Locale == other.Locale &&
		c.DateFormat == other.DateFormat && c.DateTimeFormat == other.DateTimeFormat &&
		c.HolidaysFile == other.HolidaysFile &&
		slices.Equal(c.Weekend, other.Weekend)
}

// Configure changes the settings of a program that doesn't install the package
// with [New]. An empty field keeps its default. Call it once, while the program
// starts. [SettingsUsing] is for settings that change later.
func Configure(cfg Config) error {
	base := defaults()
	built, err := cfg.build(&base)
	if err != nil {
		return err
	}
	current.Store(built)
	holidayChanges.Store(nil)

	return nil
}

// build checks the settings, and returns them ready to use. A field that is
// "" or nil gets its value from base.
func (c *Config) build(base *Config) (*Config, error) {
	cfg := c.clone()
	cfg.Timezone = cmp.Or(cfg.Timezone, base.Timezone)
	cfg.Locale = cmp.Or(Locale(strings.ReplaceAll(string(cfg.Locale), "-", "_")), base.Locale)
	cfg.DateFormat = cmp.Or(cfg.DateFormat, base.DateFormat)
	cfg.DateTimeFormat = cmp.Or(cfg.DateTimeFormat, base.DateTimeFormat)
	if cfg.Weekend == nil {
		cfg.Weekend = base.Weekend
	}

	location, err := time.LoadLocation(cfg.Timezone)
	if err != nil {
		return nil, fmt.Errorf("jalali: JALALI_TIMEZONE is %q, which isn't a time zone such as Asia/Tehran", cfg.Timezone)
	}
	cfg.location = location
	if !cfg.Locale.known() {
		return nil, fmt.Errorf("jalali: JALALI_LOCALE is %q, which isn't a language that the package has: add it with jalali.RegisterLocale, or use one of fa, en, fa_AF, ar, az, haz, ku, and ps", cfg.Locale)
	}

	cfg.changes = map[Date]string{}
	if cfg.HolidaysFile != "" {
		changes, err := readHolidays(cfg.HolidaysFile, cfg.Locale)
		if err != nil {
			return nil, err
		}
		maps.Copy(cfg.changes, changes)
	}
	maps.Copy(cfg.changes, cfg.Holidays)
	if err := checkHolidays(cfg.changes); err != nil {
		return nil, err
	}

	return cfg, nil
}

func fromEnv(env *config.Env) Config {
	base := defaults()

	return Config{
		Timezone:       env.String("JALALI_TIMEZONE", base.Timezone),
		Locale:         Locale(env.String("JALALI_LOCALE", string(base.Locale))),
		DateFormat:     env.String("JALALI_DATE_FORMAT", base.DateFormat),
		DateTimeFormat: env.String("JALALI_DATETIME_FORMAT", base.DateTimeFormat),
		Weekend:        base.Weekend,
		HolidaysFile:   env.String("JALALI_HOLIDAYS", ""),
	}
}
