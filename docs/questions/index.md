# Common questions about Jalali dates in Laravel

Short answers about the calendar, databases, time zones, and Laravel for PHP.

## Is Jalali the same as Shamsi?

Yes. Jalali, Shamsi, Solar Hijri, and the Persian or Iranian calendar are names of one calendar, the official one of Iran. The year starts at Nowruz, in March.

## Does it work with Laravel for PHP?

Yes, with Laravel 10 to 13 on PHP 8.1 or newer: see [Jalali dates in Laravel for PHP](../php/). The three packages give the same answers, so an application can move from one language to another and keep its layouts and its database.

## Can I use it with morilog/jalali or Verta?

Yes. Both can stay installed while you [migrate one model at a time](../migrate/). The columns don't change.

## What does the database store?

An ordinary Gregorian `DATE` or `TIMESTAMP`. If your application already has such columns, you don't need a migration. Change only the type of the field in the model.

## Which databases are supported?

SQLite, PostgreSQL, and MySQL. The tests run on all three.

## Can I use it without a model?

Yes. The functions that [convert](../convert/), parse, and format a date need no database and no request.

## Why is my date one day off?

A moment has a different date in another time zone: 22:00 UTC is already the next day in Tehran. The package shows moments in `Asia/Tehran` unless [the settings](../install/#settings) name another zone. A `DATE` column has no time zone, and never moves.

## Does it know Iran's public holidays?

Yes, the holidays of 1403 to 1406. You can also [add or remove a day](../holidays/#change) without a new version of the package.
