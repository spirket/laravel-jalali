# Jalali calendar and date converter

Convert any day, see which years are leap years, and learn how the package counts them.

## Converting a day

Choose a day to see it in both calendars, or type a date to convert it:

## Leap years

Leap years follow the 33-year cycle: 1399, 1403, then 1408, five years later. The dates are the same as ICU's Persian calendar from 1200 to 1501, which the tests check. After that, ICU makes 1503 a leap year and this package makes it 1502.

## Supported range

Dates run from 1-01-01 to 9378-10-10, which is 31 December 9999, the last day that a database can store. Arithmetic past either end stops there in Go and Rust, and throws an exception in PHP.

You can store 31 December 9999 for a record without an end, such as a subscription that never expires. A period that ends on that day includes those records. If the column holds the last seconds of that day in UTC, the year in Tehran has already changed, and the package still shows 9378-10-10.

