# Reliability and edge cases of Jalali dates

What the package guarantees, and its result at each edge of the calendar.

## Guarantees

- **No shared state:** dates never change in place, and the time zone and the language of a request are arguments. One request can't change the dates of another.
- **No silent corrections:** creating or reading a day that isn't in the calendar is an error, never a neighbouring day. A Gregorian date in a Jalali field is refused.
- **Standard data:** columns are Gregorian `DATE` and `TIMESTAMP`, so reports, replicas, and other services read them without this package.
- **Public tests:** the tests run on SQLite, PostgreSQL, and MySQL, in Go, Rust, and PHP, for every push.

## Edge cases

Each edge of the calendar has one result, and it is the same in every language:

| Case | Result |
| --- | --- |
| One year after 1403/12/30 | 1404/12/29 |
| One month after 1405/06/31 | 1405/07/30 |
| Whole months from 30 Mehr to 1 Aban | 0 |
| Whole years from 1403/12/30 to 1404/12/29 | 1 |
| `1404/12/30` | An error: 1404 isn't a leap year |
| `2026-10-05` as a Jalali date | An error |
| A birthday on 30 Esfand, in a common year | 29 Esfand |
| 00:30 on a night when the clock skips an hour at midnight | 01:30 |
| A time that the clock shows twice | The first one |
| A day past 9378/10/10 | 9378/10/10 in Go and Rust, and an error in PHP |

