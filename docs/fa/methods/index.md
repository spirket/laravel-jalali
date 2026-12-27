# همه‌ی متدهای Laravel Jalali در PHP، Go و Rust

متدهایی که صفحه‌های دیگر نشان نمی‌دهند، با نامشان در Go، Rust و PHP و یک نتیجه‌ی واقعی.

صفحه‌های [تاریخ](../dates/)، [قالب‌بندی](../formatting/)، [تعطیلات](../holidays/) و [کوئری](../queries/) متدهای پرکاربرد را با کد نشان می‌دهند. این صفحه بقیه را فهرست می‌کند. خط تیره یعنی آن زبان این کار را به روش دیگری انجام می‌دهد که در متن آمده است.

## ساعت، دقیقه و ثانیه

مثال‌ها از `1405-10-05 14:30:45` شروع می‌کنند.

| Go | Rust | PHP | نتیجه |
| --- | --- | --- | --- |
| `AddHours` | `add_hours` | `addHours` | سه ساعت بعد: `1405-10-05 17:30:45` |
| `AddMinutes` | `add_minutes` | `addMinutes` | ۴۵ دقیقه بعد: `1405-10-05 15:15:45` |
| `AddSeconds` | `add_seconds` | `addSeconds` | ۳۰ ثانیه بعد: `1405-10-05 14:31:15` |
| `AddWeeks` | `add_weeks` | `addWeeks` | دو هفته بعد: `1405-10-19 14:30:45`. تاریخ بدون ساعت هم آن را دارد |
| `WithTime` | `with_time` | `withTime` | ساعت را ۹:۰۰:۰۰ می‌کند: `1405-10-05 09:00:00` |
| `WithTimeString` | `with_time_string` | `withTimeString` | ساعت را از متن `09:15` می‌گیرد: `1405-10-05 09:15:00` |
| `WithHour` | — | `withHour` | فقط ساعت را ۹ می‌کند: `1405-10-05 09:30:45` |
| `WithMinute` | — | `withMinute` | فقط دقیقه را صفر می‌کند: `1405-10-05 14:00:45` |
| `WithSecond` | — | `withSecond` | فقط ثانیه را صفر می‌کند: `1405-10-05 14:30:00` |
| `WithDate` | `with_date` | `withDate` | همان ساعت در روز دیگر، ۱ فروردین ۱۴۰۶: `1406-01-01 14:30:45` |
| `WithYear` | `with_year` | `withYear` | سال را ۱۴۰۶ می‌کند: `1406-10-05 14:30:45` |
| `WithMonth` | `with_month` | `withMonth` | ماه را ۱۲ می‌کند: `1405-12-05 14:30:45`. روزی که آن ماه ندارد آخرین روز ماه می‌شود: ۳۱ شهریور می‌شود `1405-12-29` |
| `Hour` | `hour` | `$time->hour` | ساعت: `14` |
| `Minute` | `minute` | `$time->minute` | دقیقه: `30` |
| `Second` | `second` | `$time->second` | ثانیه: `45` |

## شروع و پایان

مثال‌ها از `1405-10-05 14:30:45` شروع می‌کنند که شنبه است.

| Go | Rust | PHP | نتیجه |
| --- | --- | --- | --- |
| `StartOfMinute` | `start_of_minute` | `startOfMinute` | `1405-10-05 14:30:00` |
| `EndOfMinute` | `end_of_minute` | `endOfMinute` | `1405-10-05 14:30:59` |
| `StartOfHour` | `start_of_hour` | `startOfHour` | `1405-10-05 14:00:00` |
| `EndOfHour` | `end_of_hour` | `endOfHour` | `1405-10-05 14:59:59` |
| `StartOfDay` | `start_of_day` | `startOfDay` | `1405-10-05 00:00:00` |
| `EndOfDay` | `end_of_day` | `endOfDay` | `1405-10-05 23:59:59` |
| `StartOfWeek` | `start_of_week` | `startOfWeek` | شنبه‌ی همان هفته: `1405-10-05` |
| `EndOfWeek` | `end_of_week` | `endOfWeek` | جمعه‌ی همان هفته: `1405-10-11` |
| `StartOfMonth` | `start_of_month` | `startOfMonth` | `1405-10-01` |
| `EndOfQuarter` | `end_of_quarter` | `endOfQuarter` | آخرین روز زمستان: `1405-12-29` |
| `StartOfYear` | `start_of_year` | `startOfYear` | `1405-01-01` |
| `DaysInYear` | `days_in_year` | `Jalali::daysInYear` | برای ۱۴۰۳ که کبیسه است `366` و برای ۱۴۰۵ `365` |

## اختلاف و انتخاب

مثال‌ها `1405-10-05 14:30:45` را با `1405-10-20 08:00:00` مقایسه می‌کنند.

| Go | Rust | PHP | نتیجه |
| --- | --- | --- | --- |
| `DiffInHours` | `diff_in_hours` | `diffInHours` | ساعت‌های کامل تا زمان دیگر: `353` |
| `DiffInMinutes` | `diff_in_minutes` | `diffInMinutes` | `21209` |
| `DiffInSeconds` | `diff_in_seconds` | `diffInSeconds` | `1272555` |
| `DiffInYears` | `diff_in_years` | `diffInYears` | سال‌های کامل: از ۱۴ خرداد ۱۳۸۰ تا ۵ دی ۱۴۰۵ می‌شود `25` |
| `Min` | `Ord::min` | `min` | زودترِ این دو: `1405-10-05 14:30:45` |
| `Max` | `Ord::max` | `max` | دیرترِ این دو: `1405-10-20 08:00:00` |
| `Closest` | `closest` | `closest` | نزدیک‌ترِ دو زمان دیگر |
| `Farthest` | `farthest` | `farthest` | دورترِ دو زمان دیگر |
| `IsSameDay` | `is_same_day` | `isSameDay` | آیا دو زمان در یک روز هستند |
| `IsSameMonth` | `is_same_month` | `isSameMonth` | آیا دو تاریخ در یک ماهِ یک سال هستند |
| `IsSameAs` | `is_same_as` | `isSameAs` | آیا دو زمان با یک قالب یک متن می‌دهند. با `Y/m` دو زمان بالا یکی هستند: `true` |

## پرسش درباره‌ی امروز

این‌ها از ساعت برنامه پیروی می‌کنند و در تست با جابه جایی زمان تغییر می‌کنند.

| Go | Rust | PHP | نتیجه |
| --- | --- | --- | --- |
| `Tomorrow` | `tomorrow` | `tomorrow` | تاریخ فردا |
| `Yesterday` | `yesterday` | `yesterday` | تاریخ دیروز |
| `IsTomorrow` | `is_tomorrow` | `isTomorrow` | آیا تاریخ فرداست |
| `IsYesterday` | `is_yesterday` | `isYesterday` | آیا تاریخ دیروز است |
| `IsFuture` | `is_future` | `isFuture` | آیا بعد از اکنون است |
| `IsCurrentMonth` | `is_current_month` | `isCurrentMonth` | آیا در همین ماه است |
| `IsCurrentYear` | `is_current_year` | `isCurrentYear` | آیا در همین سال است |
| `IsLastWeek` | `is_last_week` | `isLastWeek` | آیا در هفته‌ی قبل است |
| `IsLastMonth` | `is_last_month` | `isLastMonth` | آیا در ماه قبل است |
| `IsLastYear` | `is_last_year` | `isLastYear` | آیا در سال قبل است |
| `IsNextWeek` | `is_next_week` | `isNextWeek` | آیا در هفته‌ی بعد است |
| `IsNextYear` | `is_next_year` | `isNextYear` | آیا در سال بعد است |
| `IsWeekend` | `is_weekend` | `isWeekend` | آیا روز در آخر هفته‌ی تنظیمات است: برای جمعه ۴ دی ۱۴۰۵ `true` |
| `IsWeekday` | `is_weekday` | `isWeekday` | برعکسِ بالایی: برای شنبه ۵ دی ۱۴۰۵ `true` |
| `IsValidTime` | `is_valid_time` | `Jalali::isValidTime` | آیا ساعت، دقیقه و ثانیه یک زمان می‌سازند: برای ۲۴:۰۰:۰۰ `false` |

## منطقه‌ی زمانی و timestamp

تاریخ با ساعت در منطقه‌ی زمانی تنظیمات است، مگر منطقه‌ی دیگری نام ببرید.

| Go | Rust | PHP | نتیجه |
| --- | --- | --- | --- |
| `FromUnix` | `from_unix` | `JalaliDateTime::from` | از timestamp یونیکس: `1798329600` در تهران می‌شود `1405-10-06 03:30:00` |
| `AtIn` | `at_in` | — | یک تاریخ در ساعتی از منطقه‌ی زمانی‌ای که نام می‌برید |
| `ParseIn` | `parse_in` | `JalaliDateTime::parse` | خواندن متن در منطقه‌ی زمانی‌ای که نام می‌برید. در PHP آرگومان دوم `parse` است |
| `ParseFormatIn` | `parse_format_in` | `JalaliDateTime::parseFormat` | همان برای متن با قالب. در PHP آرگومان سوم `parseFormat` است |
| `Location` | `time_zone` | `timezone` | منطقه‌ی زمانی مقدار: `Asia/Tehran` |

## بازه‌ها

بازه از شروع تا درست قبل از پایانش است؛ همان شکلی که کوئری لازم دارد.

| Go | Rust | PHP | نتیجه |
| --- | --- | --- | --- |
| `DayPeriod` | `Period::day` | `Period::day` | یک روز: از `1405-10-05 00:00:00` تا `1405-10-06 00:00:00` |
| `WeekPeriod` | `Period::week` | `Period::week` | هفته‌ی یک تاریخ، از شنبه: از `1405-10-05 00:00:00` تا `1405-10-12 00:00:00` |
| `QuarterPeriod` | `Period::quarter` | `Period::quarter` | یک فصل از سال: زمستان ۱۴۰۵ `89` روز دارد |
| `Start` | `start` | `start` | اولین لحظه‌ی بازه |
| `Until` | `until` | `until` | لحظه‌ای که بازه قبل از آن تمام می‌شود |
| `Contains` | `contains` | `contains` | آیا یک تاریخ در بازه است: دی ۱۴۰۵ روز ۵ دی را دارد، `true` |

## کلمه و رقم

| Go | Rust | PHP | نتیجه |
| --- | --- | --- | --- |
| `ToArabicDigits` | `to_arabic_digits` | `Jalali::toArabicDigits` | `1405/10/05` می‌شود `١٤٠٥/١٠/٠٥` |
| `FormatWordIn` | `format_word_in` | `formatWord` | تاریخ با حروفِ زبان دیگر: به انگلیسی `five Dey one thousand four hundred five`. در PHP آرگومان دوم `formatWord` است |
| `DiffForHumansIn` | `diff_for_humans_in` | `forHumans` | فاصله تا زمان دیگر به یک زبان: `2 هفته قبل`، `2 weeks ago`. در PHP آرگومان‌های `forHumans` هستند |

