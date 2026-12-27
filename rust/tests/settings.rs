//! The settings are the process's, so they have a test binary of their own.

use laravel::Application;
use laravel::time::Timestamp;
use laravel_jalali::{
    JalaliConfig, JalaliServiceProvider, Period, ToJalali, Weekday, configure, holidays_known, jalali, set_holidays,
    settings_using,
};

fn application(env: &[(&'static str, &'static str)]) -> Application {
    Application::configure()
        .for_testing(env!("CARGO_MANIFEST_DIR"))
        .with_envs(env.iter().copied())
        .with_providers(|providers| {
            providers.add(JalaliServiceProvider);
        })
        .create()
}

#[tokio::test]
async fn settings_come_from_the_environment() {
    let evening: Timestamp = "2026-12-25T21:00:00Z".parse().unwrap();

    application(&[
        ("JALALI_TIMEZONE", "Asia/Kabul"),
        ("JALALI_LOCALE", "fa-AF"),
        ("JALALI_DATE_FORMAT", "Y/m/d"),
        ("JALALI_DATETIME_FORMAT", "Y/m/d H:i"),
    ])
    .boot()
    .await
    .unwrap();
    assert_eq!(evening.to_jalali().to_string(), "1405/10/05 01:30");
    assert_eq!(evening.to_jalali().format("j F"), "5 جدی");

    let file = std::env::temp_dir().join("jalali-holidays.json");
    std::fs::write(&file, r#"{"1406-02-05": "سالگرد شرکت", "1406-01-14": null}"#).unwrap();
    application(&[("JALALI_HOLIDAYS", file.to_str().unwrap().to_owned().leak())])
        .boot()
        .await
        .unwrap();
    assert_eq!(jalali!(1406 / 2 / 5).holiday().as_deref(), Some("سالگرد شرکت"));
    assert!(!jalali!(1406 / 1 / 14).is_holiday());
    configure(JalaliConfig {
        holidays_file: Some(file.to_str().unwrap().to_owned()),
        holidays: [(jalali!(1406 / 2 / 5), String::new())].into(),
        ..JalaliConfig::default()
    })
    .unwrap();
    assert!(!jalali!(1406 / 2 / 5).is_holiday());
    std::fs::write(&file, r#"{"1404-12-30": "x"}"#).unwrap();
    for (path, says) in [
        (file.to_str().unwrap(), "JSON object"),
        ("/no/such/file.json", "JALALI_HOLIDAYS"),
    ] {
        let error = configure(JalaliConfig {
            holidays_file: Some(path.to_owned()),
            ..JalaliConfig::default()
        })
        .unwrap_err();
        assert!(error.to_string().contains(says), "{error}");
    }

    for variable in ["JALALI_TIMEZONE", "JALALI_LOCALE"] {
        let error = application(&[(variable, "Tehran")]).boot().await.unwrap_err();
        assert!(error.to_string().contains(variable), "{error}");
    }

    configure(JalaliConfig {
        weekend: vec![Weekday::Friday],
        ..JalaliConfig::default()
    })
    .unwrap();
    assert!(!evening.to_jalali().date().add_days(5).is_weekend());
    assert!(evening.to_jalali().date().add_days(6).is_weekend());

    configure(JalaliConfig {
        locale: "en".to_owned(),
        weekend: (0..7)
            .map(|day| jalali!(1405 / 10 / 5).add_days(day).weekday())
            .collect(),
        ..JalaliConfig::default()
    })
    .unwrap();
    assert_eq!(jalali!(1405 / 1 / 1).holiday().unwrap(), "Nowruz, Eid al-Fitr");
    // No day is a working day, and the search for one ends.
    assert!(jalali!(1405 / 1 / 1).add_working_days(1) > jalali!(1405 / 1 / 1));

    settings_come_from_the_application();
}

/// The function of `settings_using` stays, so it has its place after the other test.
fn settings_come_from_the_application() {
    use std::sync::Mutex;
    use std::sync::atomic::{AtomicUsize, Ordering};

    static SAVED: Mutex<Option<JalaliConfig>> = Mutex::new(None);
    static ASKED: AtomicUsize = AtomicUsize::new(0);
    let save = |config: JalaliConfig| *SAVED.lock().unwrap() = Some(config);
    let empty = || JalaliConfig {
        timezone: String::new(),
        locale: String::new(),
        date_format: String::new(),
        datetime_format: String::new(),
        ..JalaliConfig::default()
    };

    configure(JalaliConfig {
        timezone: "Asia/Kabul".to_owned(),
        ..JalaliConfig::default()
    })
    .unwrap();
    settings_using(|config| {
        ASKED.fetch_add(1, Ordering::Relaxed);
        if let Some(saved) = &*SAVED.lock().unwrap() {
            config.clone_from(saved);
        }
    });
    let (day, evening) = (
        jalali!(1405 / 10 / 5),
        "2026-12-25T20:00:00Z".parse::<Timestamp>().unwrap(),
    );
    assert_eq!(day.format("j F"), "5 دی");
    assert_eq!(ASKED.load(Ordering::Relaxed), 1);

    // Each change applies to the next operation, and what is empty comes from the configuration.
    save(JalaliConfig {
        locale: "en".to_owned(),
        date_format: "Y/m/d".to_owned(),
        weekend: vec![Weekday::Friday],
        holidays: [(day, "a".to_owned())].into(),
        ..empty()
    });
    assert_eq!(day.format("j F"), "5 Dey");
    assert_eq!(day.to_string(), "1405/10/05");
    assert_eq!(evening.to_jalali().to_string(), "1405-10-05 00:30:00");
    assert!(!jalali!(1405 / 10 / 10).is_weekend());
    assert_eq!(day.holiday().as_deref(), Some("a"));

    // The list of the file and the application's own are together, and the own one wins.
    let file = std::env::temp_dir().join("jalali-settings-using.json");
    std::fs::write(&file, r#"{"1407-10-05": "file", "1405-10-06": "file"}"#).unwrap();
    save(JalaliConfig {
        holidays: [(day, "b".to_owned()), (jalali!(1405 / 10 / 6), String::new())].into(),
        holidays_file: Some(file.to_str().unwrap().to_owned()),
        ..empty()
    });
    assert_eq!(day.holiday().as_deref(), Some("b"));
    assert_eq!(jalali!(1405 / 10 / 6).holiday(), None);
    assert!(holidays_known(1407));
    save(JalaliConfig {
        holidays: [(jalali!(1407 / 10 / 5), String::new())].into(),
        holidays_file: Some(file.to_str().unwrap().to_owned()),
        ..empty()
    });
    assert_eq!(day.holiday(), None);
    assert_eq!(jalali!(1405 / 10 / 6).holiday().as_deref(), Some("file"));
    assert!(!holidays_known(1407));

    // One operation asks once.
    ASKED.store(0, Ordering::Relaxed);
    let _ = (
        Period::month(1405, 10).working_days(),
        day.add_working_days(30),
        day.to_string(),
    );
    assert_eq!(ASKED.load(Ordering::Relaxed), 3);

    set_holidays::<String>([]);
    assert!(!day.is_holiday());

    // Settings that can't be used leave the configuration, and a later answer works again.
    let day_only = || JalaliConfig {
        date_format: "d".to_owned(),
        ..empty()
    };
    for wrong in [
        JalaliConfig {
            timezone: "Tehran".to_owned(),
            ..day_only()
        },
        JalaliConfig {
            locale: "xx".to_owned(),
            ..day_only()
        },
        JalaliConfig {
            holidays_file: Some("/no/such/file".to_owned()),
            ..day_only()
        },
    ] {
        save(wrong);
        assert_eq!(day.to_string(), "1405-10-05");
        assert_eq!(day.to_string(), "1405-10-05");
    }
    save(day_only());
    assert_eq!(day.to_string(), "05");
}
