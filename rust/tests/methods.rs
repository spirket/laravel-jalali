use laravel::Application;
use laravel::time;
use laravel::time::tz::TimeZone;
use laravel_jalali::{JalaliDate, JalaliDateTime, JalaliServiceProvider, Locale, Period, Weekday, jalali};

fn at(text: &str) -> JalaliDateTime {
    text.parse().unwrap()
}

fn app() -> Application {
    Application::configure()
        .for_testing(concat!(env!("CARGO_MANIFEST_DIR"), "/tests/app"))
        .with_envs([("DATABASE_URL", "sqlite::memory:")])
        .with_providers(|providers| {
            providers.add(JalaliServiceProvider);
        })
        .create()
}

/// Today is Saturday 1 Farvardin 1405, the first day of a week, a month, and a year.
#[laravel::test(app = app)]
async fn dates_know_where_they_are_from_today(app: Application) {
    app.travel_to(at("1405-01-01 00:10").timestamp());
    let today = jalali!(1405 / 1 / 1);
    type Check = fn(JalaliDate) -> bool;
    let checks: [(&str, Check, JalaliDate, JalaliDate); 14] = [
        ("today", JalaliDate::is_today, today, today),
        (
            "tomorrow",
            JalaliDate::is_tomorrow,
            JalaliDate::tomorrow(),
            jalali!(1405 / 1 / 2),
        ),
        (
            "yesterday",
            JalaliDate::is_yesterday,
            JalaliDate::yesterday(),
            jalali!(1404 / 12 / 29),
        ),
        ("past", JalaliDate::is_past, JalaliDate::MIN, jalali!(1404 / 12 / 29)),
        ("future", JalaliDate::is_future, jalali!(1405 / 1 / 2), JalaliDate::MAX),
        (
            "current week",
            JalaliDate::is_current_week,
            today,
            jalali!(1405 / 1 / 7),
        ),
        (
            "next week",
            JalaliDate::is_next_week,
            jalali!(1405 / 1 / 8),
            jalali!(1405 / 1 / 14),
        ),
        (
            "last week",
            JalaliDate::is_last_week,
            jalali!(1404 / 12 / 23),
            jalali!(1404 / 12 / 29),
        ),
        (
            "current month",
            JalaliDate::is_current_month,
            today,
            jalali!(1405 / 1 / 31),
        ),
        (
            "next month",
            JalaliDate::is_next_month,
            jalali!(1405 / 2 / 1),
            jalali!(1405 / 2 / 31),
        ),
        (
            "last month",
            JalaliDate::is_last_month,
            jalali!(1404 / 12 / 1),
            jalali!(1404 / 12 / 29),
        ),
        (
            "current year",
            JalaliDate::is_current_year,
            today,
            jalali!(1405 / 12 / 29),
        ),
        (
            "next year",
            JalaliDate::is_next_year,
            jalali!(1406 / 1 / 1),
            jalali!(1406 / 12 / 29),
        ),
        (
            "last year",
            JalaliDate::is_last_year,
            jalali!(1404 / 1 / 1),
            jalali!(1404 / 12 / 29),
        ),
    ];
    for (name, is, from, to) in checks {
        for n in -800..=800 {
            let date = today.add_days(n);
            let want = (today.diff_in_days(from)..=today.diff_in_days(to)).contains(&n);
            assert_eq!(is(date), want, "{name}: {date}");
            assert_eq!(date.is_between(to, from), want, "{name}: {date}");
            assert_eq!(Period::new(from, to).contains(date), want, "{name}: {date}");
        }
    }

    for (date, want) in [
        (jalali!(1405 / 1 / 2), "tomorrow"),
        (jalali!(1404 / 12 / 29), "yesterday"),
        (jalali!(1405 / 1 / 16), "in 2 weeks"),
        (jalali!(1404 / 10 / 1), "3 months ago"),
        (jalali!(1410 / 1 / 1), "in 5 years"),
    ] {
        assert_eq!(date.for_humans_in(&Locale::ENGLISH), want);
    }
}

#[laravel::test(app = app)]
async fn moments_know_where_they_are_from_now(app: Application) {
    app.travel_to(at("1405-01-01 12:00").timestamp());
    let now = JalaliDateTime::now();
    type Check = fn(&JalaliDateTime) -> bool;
    let checks: [(&str, Check); 5] = [
        ("past", JalaliDateTime::is_past),
        ("future", JalaliDateTime::is_future),
        ("yesterday", JalaliDateTime::is_yesterday),
        ("today", JalaliDateTime::is_today),
        ("tomorrow", JalaliDateTime::is_tomorrow),
    ];
    for (text, want) in [
        ("1405-01-01 12:00:00", "today"),
        ("1405-01-01 11:59:59", "past today"),
        ("1405-01-01 12:00:01", "future today"),
        ("1404-12-29 23:59:59", "past yesterday"),
        ("1404-12-28 23:59:59", "past"),
        ("1405-01-02 00:00:00", "future tomorrow"),
        ("1405-01-03 00:00:00", "future"),
    ] {
        let moment = at(text);
        let names: Vec<_> = checks
            .iter()
            .filter(|(_, is)| is(&moment))
            .map(|(name, _)| *name)
            .collect();
        assert_eq!(names.join(" "), want, "{text}");
        assert_eq!(moment.is_same_day(&now), want.contains("today"), "{text}");
    }

    // The same moment is on another day in another time zone.
    let later = now
        .add_hours(3)
        .with_time_zone(TimeZone::get("Pacific/Auckland").unwrap());
    assert!(now.add_hours(3).is_today());
    assert!(!later.is_today() && later.is_tomorrow());
}

#[test]
fn a_moment_has_the_parts_of_its_date() {
    let mut date = jalali!(1399 / 1 / 1);
    while date.year() < 1404 {
        let moment = date.at(14, 30, 9).unwrap();
        assert_eq!(
            (moment.year(), moment.month(), moment.day()),
            (date.year(), date.month(), date.day())
        );
        assert_eq!(
            (moment.month_name(), moment.weekday()),
            (date.month_name(), date.weekday())
        );
        assert_eq!(
            (moment.day_of_year(), moment.week_of_year()),
            (date.day_of_year(), date.week_of_year())
        );
        assert_eq!(
            (moment.quarter(), moment.days_in_month()),
            (date.quarter(), date.days_in_month())
        );
        assert_eq!(
            (moment.is_leap_year(), moment.is_weekday()),
            (date.is_leap_year(), date.is_weekday())
        );
        assert_eq!(moment.is_working_day(), date.is_working_day());

        let weekday = moment.gregorian().weekday();
        assert_eq!(time::Weekday::from(moment.weekday()), weekday);
        assert_eq!(Weekday::from(weekday), moment.weekday());
        assert_eq!(moment.weekday().name_in(&Locale::ENGLISH), format!("{weekday:?}"));
        date = date.add_days(1);
    }
}

#[test]
fn moments_change_one_part() {
    let moment = at("1403-12-30 14:30:09");
    assert_eq!(moment.with_year(1404).to_string(), "1404-12-29 14:30:09");
    assert_eq!(moment.with_month(1).to_string(), "1403-01-30 14:30:09");
    assert_eq!(moment.add_weeks(-1).to_string(), "1403-12-23 14:30:09");
    assert_eq!(moment.add_weeks(2).diff_in_weeks(&moment), -2);
    assert_eq!(moment.add_years(-3).diff_in_years(&moment), 3);
    assert_eq!(moment.date().diff_in_weeks(moment.date().add_days(20)), 2);
    assert!(moment.is_same_as("Y-m", &at("1403-12-01 00:00")));
    assert!(!moment.is_same_as("Y-m-d", &at("1403-12-01 00:00")));
    for [year, month, day, hour, minute, second] in [
        [1404, 12, 30, 0, 0, 0],
        [1403, 12, 30, 24, 0, 0],
        [1403, 12, 30, 0, 60, 0],
        [1403, 12, 30, 0, 0, -1],
    ] {
        JalaliDateTime::new(year, month as i8, day as i8, hour as i8, minute as i8, second as i8).unwrap_err();
    }
}
