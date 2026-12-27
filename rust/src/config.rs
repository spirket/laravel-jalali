use std::collections::BTreeMap;
use std::mem;
use std::sync::{Arc, LazyLock, PoisonError, RwLock};

use laravel::config::Section;
use laravel::time::tz::TimeZone;

use crate::{Error, JalaliDate, Locale, Weekday, holidays};

/// The formats that [`JalaliConfig`] has unless set, which the parsers read by themselves.
pub const DATE_FORMAT: &str = "Y-m-d";
pub const DATETIME_FORMAT: &str = "Y-m-d H:i:s";

/// The package's settings, which every date in the process shares.
///
/// [`JalaliServiceProvider`](crate::JalaliServiceProvider) reads them from the environment. To set
/// them in code, change the section in the application's `with_config`.
#[derive(Clone, Debug, PartialEq, Section)]
pub struct JalaliConfig {
    /// The time zone that dates are shown and read in.
    #[env("JALALI_TIMEZONE", default = "Asia/Tehran")]
    pub timezone: String,
    /// The language that dates are written in, such as `fa` or `en`.
    #[env("JALALI_LOCALE", default = "fa")]
    pub locale: String,
    /// The layout that `to_string` and JSON write a date with.
    #[env("JALALI_DATE_FORMAT", default = "Y-m-d")]
    pub date_format: String,
    /// The layout that `to_string` and JSON write a date and time with.
    #[env("JALALI_DATETIME_FORMAT", default = "Y-m-d H:i:s")]
    pub datetime_format: String,
    /// The days off.
    #[section(default = vec![Weekday::Thursday, Weekday::Friday])]
    pub weekend: Vec<Weekday>,
    /// Changes to the official holidays that the package includes: a name adds a day off, and an
    /// empty one removes one. [`set_holidays`](crate::set_holidays) changes them later.
    #[section(default = BTreeMap::new())]
    pub holidays: BTreeMap<JalaliDate, String>,
    /// A JSON file with such changes, as in `{"1406-02-05": "Company anniversary", "1406-01-14":
    /// null}`. A day in `holidays` wins over the same day in the file.
    #[env("JALALI_HOLIDAYS")]
    pub holidays_file: Option<String>,
}

pub struct Settings {
    pub timezone: TimeZone,
    pub locale: Locale,
    pub date_format: String,
    pub datetime_format: String,
    pub weekend: Vec<Weekday>,
    /// The holidays of the file and of `holidays`, together.
    pub changes: Arc<BTreeMap<JalaliDate, String>>,
}

/// The settings of [`configure`], and what they became.
struct Configured {
    config: JalaliConfig,
    settings: Arc<Settings>,
}

static CURRENT: LazyLock<RwLock<Arc<Configured>>> = LazyLock::new(|| {
    let config = JalaliConfig::default();
    let settings = Settings::from_config(config.clone()).expect("the default settings should be valid");

    RwLock::new(Arc::new(Configured {
        config,
        settings: Arc::new(settings),
    }))
});

type Resolver = Arc<dyn Fn(&mut JalaliConfig) + Send + Sync>;

/// The function of [`settings_using`], if any.
static RESOLVER: RwLock<Option<Resolver>> = RwLock::new(None);

/// What the resolver's last answer became, or `None` when it couldn't be used. It is used again only
/// for an equal answer, to save reading its time zone and file again.
struct Resolved {
    base: Arc<Configured>,
    /// The answer without its holidays, because the list can be long.
    asked: JalaliConfig,
    settings: Option<Arc<Settings>>,
}

static RESOLVED: RwLock<Option<Resolved>> = RwLock::new(None);

/// Asks the application for the settings, such as those that an admin changes in a panel:
///
/// ```
/// use std::sync::RwLock;
///
/// /// What the panel saved. The application fills it when it starts, and after each change.
/// static LOCALE: RwLock<String> = RwLock::new(String::new());
///
/// laravel_jalali::settings_using(|config| {
///     config.locale = LOCALE.read().unwrap().clone();
/// });
/// # assert_eq!(laravel_jalali::jalali!(1405/10/5).format("j F"), "5 دی");
///
/// *LOCALE.write().unwrap() = "en".to_owned();
/// assert_eq!(laravel_jalali::jalali!(1405/10/5).format("j F"), "5 Dey");
/// ```
///
/// The function gets the settings of the application's configuration. They stay where it leaves a
/// field alone or a text empty. It is called for
/// each operation, such as formatting a date, and its answer is never kept, so a change applies at
/// once. It isn't async: read the settings from memory or a cache, not from the database. It can
/// run on several threads at once, and it can't use the dates of this package itself. For a long list
/// of holidays, call [`set_holidays`](crate::set_holidays) when the list changes, which costs nothing
/// in each operation.
///
/// Settings that can't be used, such as an unknown time zone, are written to the log, and those of the
/// configuration are used. Holidays that
/// [`set_holidays`](crate::set_holidays) set win over the ones here.
pub fn settings_using(change: impl Fn(&mut JalaliConfig) + Send + Sync + 'static) {
    *RESOLVER.write().unwrap_or_else(PoisonError::into_inner) = Some(Arc::new(change));
}

/// Returns the settings of now. An operation that needs them more than once asks once, so that they
/// can't change in the middle of it.
pub fn settings() -> Arc<Settings> {
    ask().0
}

/// Returns the settings of now, and the holidays that the application gave with them, if it did. They
/// win over the changes of the settings, which are then only those of the file.
pub fn ask() -> (Arc<Settings>, BTreeMap<JalaliDate, String>) {
    let base = Arc::clone(&CURRENT.read().unwrap_or_else(PoisonError::into_inner));
    let Some(change) = RESOLVER.read().unwrap_or_else(PoisonError::into_inner).clone() else {
        return (Arc::clone(&base.settings), BTreeMap::new());
    };

    let mut asked = base.config.clone();
    change(&mut asked);
    let holidays = mem::take(&mut asked.holidays);
    let mut seen = false;
    if let Some(last) = &*RESOLVED.read().unwrap_or_else(PoisonError::into_inner)
        && Arc::ptr_eq(&last.base, &base)
        && last.asked == asked
    {
        if let Some(settings) = &last.settings {
            return (Arc::clone(settings), holidays);
        }
        seen = true;
    }

    let mut config = asked.clone();
    if config.timezone.is_empty() {
        config.timezone.clone_from(&base.config.timezone);
    }
    if config.locale.is_empty() {
        config.locale.clone_from(&base.config.locale);
    }
    if config.date_format.is_empty() {
        config.date_format.clone_from(&base.config.date_format);
    }
    if config.datetime_format.is_empty() {
        config.datetime_format.clone_from(&base.config.datetime_format);
    }
    let settings = match Settings::from_config(config) {
        Ok(settings) => Some(Arc::new(settings)),
        Err(error) => {
            if !seen {
                tracing::error!(%error, "The settings of laravel_jalali::settings_using can't be used, so the ones of the configuration are.");
            }
            None
        }
    };
    let used = match &settings {
        Some(settings) => (Arc::clone(settings), holidays),
        None => (Arc::clone(&base.settings), BTreeMap::new()),
    };
    *RESOLVED.write().unwrap_or_else(PoisonError::into_inner) = Some(Resolved { base, asked, settings });

    used
}

impl Settings {
    fn from_config(config: JalaliConfig) -> Result<Self, Error> {
        let timezone = TimeZone::get(&config.timezone).map_err(|_| {
            Error::new(format!(
                "JALALI_TIMEZONE is `{}`, which isn't a time zone such as Asia/Tehran",
                config.timezone
            ))
        })?;
        let locale = Locale::new(&config.locale);
        if !locale.is_known() {
            return Err(Error::new(format!(
                "JALALI_LOCALE is `{}`, which isn't a language that the package has: add it with \
                 `laravel_jalali::register_locale`, or use one of fa, en, fa_AF, ar, az, haz, ku, and ps",
                config.locale
            )));
        }

        let mut changes = match &config.holidays_file {
            Some(path) => holidays::read(path, &locale)?,
            None => BTreeMap::new(),
        };
        changes.extend(config.holidays);

        Ok(Self {
            timezone,
            locale,
            date_format: config.date_format,
            datetime_format: config.datetime_format,
            weekend: config.weekend,
            changes: Arc::new(changes),
        })
    }
}

/// Changes the settings of a program that doesn't register
/// [`JalaliServiceProvider`](crate::JalaliServiceProvider). Call it once, while the program starts.
/// [`settings_using`] is for settings that change later.
///
/// # Errors
///
/// Returns an error when the time zone or the language is unknown, or when the file of holidays
/// can't be read.
pub fn configure(config: JalaliConfig) -> Result<(), Error> {
    let settings = Arc::new(Settings::from_config(config.clone())?);
    holidays::forget_changes();
    *CURRENT.write().unwrap_or_else(PoisonError::into_inner) = Arc::new(Configured { config, settings });

    Ok(())
}
