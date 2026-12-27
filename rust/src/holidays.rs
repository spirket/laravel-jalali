use std::collections::BTreeMap;
use std::fmt::Display;
use std::fs;
use std::sync::{Arc, LazyLock, PoisonError, RwLock};

use serde::Deserialize;

use crate::{Error, JalaliDate, Locale, Period, config, config::Settings, parse};

/// An official holiday of Iran, or a day off that the application added.
#[derive(Clone, Debug, PartialEq, Eq)]
pub struct Holiday {
    /// The day.
    pub date: JalaliDate,
    /// What the day is for. A day with two occasions has both.
    pub name: String,
}

#[derive(Deserialize)]
struct Occasion {
    #[serde(default)]
    day: String,
    #[serde(default)]
    days: Vec<String>,
    fa: String,
    en: String,
}

/// The file of the holidays that the package includes.
#[derive(Deserialize)]
struct File {
    every_year: Vec<Occasion>,
    by_year: Vec<Occasion>,
}

/// The holidays that the package includes: those on a fixed month and day of the Jalali year, and
/// those of the lunar calendar.
struct Official {
    every_year: BTreeMap<(i8, i8), Arc<Occasion>>,
    by_date: BTreeMap<JalaliDate, Vec<Arc<Occasion>>>,
}

static OFFICIAL: LazyLock<Official> = LazyLock::new(|| {
    const VALID: &str = "holidays.json should be valid";

    let file: File = serde_json::from_str(include_str!("../holidays.json")).expect(VALID);
    let every_year = file.every_year.into_iter().map(|occasion| {
        let (month, day) = occasion.day.split_once('-').expect(VALID);
        let day = (month.parse().expect(VALID), day.parse().expect(VALID));

        (day, Arc::new(occasion))
    });
    let mut official = Official {
        every_year: every_year.collect(),
        by_date: BTreeMap::new(),
    };
    for occasion in file.by_year.into_iter().map(Arc::new) {
        for day in &occasion.days {
            let date = JalaliDate::parse(day).expect(VALID);
            official.by_date.entry(date).or_default().push(Arc::clone(&occasion));
        }
    }

    official
});

impl Official {
    fn on(&self, date: JalaliDate) -> impl Iterator<Item = &Occasion> {
        self.every_year
            .get(&(date.month(), date.day()))
            .into_iter()
            .chain(self.by_date.get(&date).into_iter().flatten())
            .map(|occasion| &**occasion)
    }
}

type Changes = BTreeMap<JalaliDate, String>;

/// What [`set_holidays`] changed in the official list. It is `None` until a call, and the changes are
/// then those of the settings.
static CHANGES: RwLock<Option<Arc<Changes>>> = RwLock::new(None);

/// Leaves the changes to the settings again.
pub fn forget_changes() {
    *CHANGES.write().unwrap_or_else(PoisonError::into_inner) = None;
}

/// The days off for one operation.
struct DaysOff {
    settings: Arc<Settings>,
    /// The holidays of [`settings_using`](crate::settings_using), which win over `changes`.
    asked: Changes,
    changes: Arc<Changes>,
}

impl DaysOff {
    fn now() -> Self {
        let (settings, asked) = config::ask();
        let set = CHANGES.read().unwrap_or_else(PoisonError::into_inner).clone();
        let (asked, changes) = match set {
            Some(set) => (Changes::new(), set),
            None => (asked, Arc::clone(&settings.changes)),
        };

        Self {
            settings,
            asked,
            changes,
        }
    }

    /// Returns what a change says about a date: a name, or an empty one for a removed holiday.
    fn change(&self, date: JalaliDate) -> Option<&String> {
        self.asked.get(&date).or_else(|| self.changes.get(&date))
    }

    fn holiday(&self, date: JalaliDate) -> Option<String> {
        if let Some(name) = self.change(date) {
            return (!name.is_empty()).then(|| name.clone());
        }

        let english = self.settings.locale == Locale::ENGLISH;
        let names: Vec<_> = OFFICIAL
            .on(date)
            .map(|occasion| if english { &*occasion.en } else { &*occasion.fa })
            .collect();

        (!names.is_empty()).then(|| names.join(if english { ", " } else { "، " }))
    }

    fn is_holiday(&self, date: JalaliDate) -> bool {
        if let Some(name) = self.change(date) {
            return !name.is_empty();
        }

        OFFICIAL.on(date).next().is_some()
    }

    fn is_working_day(&self, date: JalaliDate) -> bool {
        !self.settings.weekend.contains(&date.weekday()) && !self.is_holiday(date)
    }
}

/// Changes the official holidays, for the whole process and at once, so an application can keep
/// them in its database and call this when they change:
///
/// ```
/// use laravel_jalali::{jalali, set_holidays};
///
/// set_holidays([
///     (jalali!(1406/2/5), "Company anniversary"), // a day off to add
///     (jalali!(1406/1/14), ""),                   // a holiday to remove
/// ]);
///
/// assert!(jalali!(1406/2/5).is_holiday());
/// assert!(!jalali!(1406/1/14).is_holiday());
/// ```
///
/// Days that aren't in `changes` stay as the package has them. Each call replaces the changes of
/// the one before and those of [`JalaliConfig`](crate::JalaliConfig), so an empty map brings the
/// official list back.
pub fn set_holidays<N: Into<String>>(changes: impl IntoIterator<Item = (JalaliDate, N)>) {
    let changes = changes.into_iter().map(|(date, name)| (date, name.into())).collect();

    *CHANGES.write().unwrap_or_else(PoisonError::into_inner) = Some(Arc::new(changes));
}

/// Reads the changes in a JSON file, such as
/// `{"1406-02-05": "Company anniversary", "1406-01-14": null}`.
///
/// It never asks for the settings, because they are still being read.
pub fn read(path: &str, locale: &Locale) -> Result<Changes, Error> {
    let text = fs::read_to_string(path).map_err(|error| {
        Error::new(format!(
            "JALALI_HOLIDAYS names a file that can't be read, `{path}`: {error}"
        ))
    })?;
    let fail = |error: &dyn Display| {
        Error::new(format!(
            "`{path}` must be a JSON object such as {{\"1406-02-05\": \"Company anniversary\"}}: {error}"
        ))
    };
    let changes: BTreeMap<String, Option<String>> = serde_json::from_str(&text).map_err(|error| fail(&error))?;

    changes
        .into_iter()
        .map(|(day, name)| {
            let date = parse::date_in(&day, locale)
                .ok_or_else(|| fail(&format_args!("`{day}` isn't a Jalali date written as 1405-10-05")))?;

            Ok((date, name.unwrap_or_default()))
        })
        .collect()
}

/// Returns whether the package, or a change of the application, has the year's lunar holidays, such
/// as Eid al-Fitr. Their days are official only once the year's calendar is published. In other
/// years, only the holidays on a fixed Jalali day, such as Nowruz, are known.
#[must_use]
pub fn holidays_known(year: i16) -> bool {
    if OFFICIAL.by_date.keys().any(|date| date.year() == year) {
        return true;
    }
    let off = DaysOff::now();

    off.asked
        .keys()
        .chain(off.changes.keys())
        .any(|date| date.year() == year && off.change(*date).is_some_and(|name| !name.is_empty()))
}

impl JalaliDate {
    /// Returns the name of the holiday on this date, or `None` on any other day. The name is in
    /// English when that is the default language, and in Persian otherwise.
    #[must_use]
    pub fn holiday(self) -> Option<String> {
        DaysOff::now().holiday(self)
    }

    /// Returns whether the date is an official holiday of Iran, or a day off that the application
    /// added. A weekend isn't a holiday by itself.
    #[must_use]
    pub fn is_holiday(self) -> bool {
        DaysOff::now().is_holiday(self)
    }

    /// Returns whether the date is neither in the weekend nor a holiday.
    #[must_use]
    pub fn is_working_day(self) -> bool {
        DaysOff::now().is_working_day(self)
    }

    /// Returns the date `n` working days later, or earlier when `n` is negative, such as the day
    /// that a payment clears. `add_working_days(1)` is the next working day, and
    /// `add_working_days(0)` is the date itself.
    #[must_use]
    pub fn add_working_days(self, n: i64) -> Self {
        // There is no working day to find when the whole week is the weekend.
        const DAYS_WITHOUT_WORK: u32 = 366;

        let (mut date, mut left, mut idle) = (self, n.unsigned_abs(), 0);
        let off = DaysOff::now();
        while left > 0 && idle < DAYS_WITHOUT_WORK {
            let next = date.add_days(n.signum());
            if next == date {
                // The calendar ends here.
                break;
            }
            date = next;
            if off.is_working_day(date) {
                left -= 1;
                idle = 0;
            } else {
                idle += 1;
            }
        }

        date
    }
}

impl Period {
    /// Returns the holidays in the period, in order.
    #[must_use]
    pub fn holidays(self) -> Vec<Holiday> {
        let off = DaysOff::now();

        self.dates()
            .filter_map(|date| off.holiday(date).map(|name| Holiday { date, name }))
            .collect()
    }

    /// Returns the number of days in the period that are neither in the weekend nor holidays.
    #[must_use]
    pub fn working_days(self) -> usize {
        let off = DaysOff::now();

        self.dates().filter(|date| off.is_working_day(*date)).count()
    }

    fn dates(self) -> impl Iterator<Item = JalaliDate> {
        (0..self.days()).map(move |day| self.from.add_days(day))
    }
}
