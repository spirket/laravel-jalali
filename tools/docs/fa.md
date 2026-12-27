## نصب {#install}

> پکیج را به برنامهٔ لاراول گو، لاراول راست یا لاراول PHP اضافه کنید و منطقهٔ زمانی و زبان آن را انتخاب کنید.

### دریافت پکیج {#get}

{{install}}

### معرفی به برنامه {#register}

هر برنامه پکیج‌هایش را در یک فایل فهرست می‌کند: `bootstrap/app.go` در Laravel Go و `src/app.rs` در Laravel Rust. پکیج را همان‌جا اضافه کنید. در PHP، لاراول خودش آن را پیدا می‌کند:

{{register}}

### تنظیمات {#settings}

این متغیرهای محیطی تنظیمات را عوض می‌کنند. هیچ‌کدام اجباری نیست.

| متغیر | پیش‌فرض | کاربرد |
| --- | --- | --- |
| `JALALI_TIMEZONE` | `Asia/Tehran` | منطقهٔ زمانی برای نمایش و خواندن تاریخ |
| `JALALI_LOCALE` | `fa` | زبان نام ماه‌ها و عبارت‌ها |
| `JALALI_DATE_FORMAT` | `Y-m-d` | شکل تاریخ در JSON و متن |
| `JALALI_DATETIME_FORMAT` | `Y-m-d H:i:s` | شکل تاریخ و ساعت در JSON و متن |
| `JALALI_HOLIDAYS` | | یک فایل JSON که [تعطیلات را عوض می‌کند](../holidays/#change) |

<div class="note php">

در PHP، اگر منطقهٔ زمانی را تنظیم نکنید همان منطقهٔ زمانی برنامه است، و اگر آن UTC باشد `Asia/Tehran`. تنظیمات در `config/jalali.php` هم هستند که با `php artisan vendor:publish --tag=jalali-config` ساخته می‌شود. پکیج آن‌ها را یک بار می‌خواند، وقتی اولین تاریخ به آن‌ها نیاز دارد.

</div>

### آخر هفته {#weekend}

آخر هفته پنجشنبه و جمعه است. برای تغییر آن، روزها را در همان فایلی بنویسید که پکیج را فهرست می‌کند، یا در PHP در `config/jalali.php`:

{{weekend}}

### تنظیمات از پنل {#settings-using}

اگر مدیر تنظیمات را در پنل عوض می‌کند، تابعی به پکیج بدهید که آن‌ها را برگرداند. این کار اختیاری است و تنظیمات بالا جایگزین آن هستند:

{{settings-using}}

پکیج این تابع را بارها صدا می‌زند، پس تغییر بدون راه‌اندازی دوبارهٔ سرور، Octane یا queue worker اثر می‌کند:

- **PHP:** در هر درخواست و هر job یک بار، وقتی اولین تاریخ به تنظیمات نیاز دارد. تابع می‌تواند از پایگاه داده بخواند، که یک query هزینه دارد. تغییر از درخواست یا job بعدی اثر می‌کند. اگر دستوری از خودتان دارید که هیچ‌وقت تمام نمی‌شود، در حلقهٔ آن `app()->forgetScopedInstances()` را صدا بزنید.
- **Go و Rust:** برای هر عملیات، مثل قالب‌بندی یک تاریخ، پس تغییر همان لحظه اثر می‌کند. تابع آنچه را برنامه در حافظه دارد می‌خواند، مثل نمونهٔ بالا، و خودش نمی‌تواند از تاریخ‌های پکیج استفاده کند.

تنظیمی که نباشد، `null` باشد یا متن خالی باشد از تنظیمات جایگزین می‌آید. فهرست خالی همان‌طور که هست استفاده می‌شود، مثل آخر هفتهٔ بدون روز. اگر تنظیمی قابل استفاده نباشد، مثل منطقهٔ زمانی ناشناخته، خطا در log نوشته می‌شود و تنظیمات جایگزین به جای کل جواب می‌آید. تعطیلاتی که [در کد می‌دهید](../holidays/#change) بر تعطیلات این تابع مقدم‌اند.

## لاراول گو {#go}

> تاریخ شمسی (جلالی) در برنامه‌ای که با لاراول گو و زبان گولنگ (Golang) نوشته‌اید: نصب پکیج و استفاده از آن در مدل، فرم و کوئری.

### نصب {#start}

{{install go}}

به Go 1.27 یا جدیدتر و Laravel Go 0.5 نیاز دارد. آن را در `bootstrap/app.go` به برنامه معرفی کنید تا آمادهٔ کار شود:

{{register go}}

### تاریخ شمسی در مدل {#model}

`jalali.Date` و `jalali.DateTime` نوع فیلدهای مدل هستند. ستون‌های پایگاه داده همان تاریخ میلادی معمولی می‌مانند. [بیشتر دربارهٔ مدل‌ها](../models/)

{{model go}}

### بررسی تاریخ در فرم {#form}

[همهٔ قانون‌ها](../validation/#rules) رقم‌های فارسی و لاتین را می‌خوانند.

{{form go}}

### کوئری یک ماه شمسی {#month}

ماه به یک بازهٔ میلادی تبدیل می‌شود، پس ایندکس ستون استفاده می‌شود. [بیشتر دربارهٔ کوئری‌ها](../queries/)

{{query go}}

### تبدیل و قالب‌بندی {#convert}

{{to-jalali go}}

{{format go}}

تاریخ‌ها، تبدیل و قالب‌بندی در یک برنامهٔ Go بدون لاراول هم کار می‌کنند. [بیشتر دربارهٔ تبدیل تاریخ](../convert/)

با Rust کار می‌کنید؟ [تاریخ شمسی در لاراول راست](../rust/) را ببینید.

## لاراول راست {#rust}

> تاریخ شمسی (جلالی) در برنامه‌ای که با لاراول راست و زبان راست (Rust) نوشته‌اید: نصب پکیج و استفاده از آن در مدل، فرم و کوئری.

### نصب {#start}

{{install rust}}

به Rust 1.99 یا جدیدتر و Laravel Rust 0.5 تا 0.7 نیاز دارد. آن را در `src/app.rs` به برنامه معرفی کنید تا آمادهٔ کار شود:

{{register rust}}

### تاریخ شمسی در مدل {#model}

`JalaliDate` و `JalaliDateTime` نوع فیلدهای مدل هستند. ستون‌های پایگاه داده همان تاریخ میلادی معمولی می‌مانند. [بیشتر دربارهٔ مدل‌ها](../models/)

{{model rust}}

### بررسی تاریخ در فرم {#form}

[همهٔ قانون‌ها](../validation/#rules) رقم‌های فارسی و لاتین را می‌خوانند.

{{form rust}}

### کوئری یک ماه شمسی {#month}

ماه به یک بازهٔ میلادی تبدیل می‌شود، پس ایندکس ستون استفاده می‌شود. [بیشتر دربارهٔ کوئری‌ها](../queries/)

{{query rust}}

### تبدیل و قالب‌بندی {#convert}

{{to-jalali rust}}

{{format rust}}

تاریخ‌ها، تبدیل و قالب‌بندی در یک برنامهٔ Rust بدون لاراول هم کار می‌کنند. آنجا پکیج را با یک قابلیت پایگاه داده اضافه کنید که لاراول برای کامپایل لازم دارد: `cargo add laravel-jalali --features database-sqlite`. [بیشتر دربارهٔ تبدیل تاریخ](../convert/)

با Go کار می‌کنید؟ [تاریخ شمسی در لاراول گو](../go/) را ببینید.

## لاراول PHP {#php}

> تاریخ شمسی (جلالی) در برنامهٔ لاراول PHP: نصب پکیج و استفاده از آن در مدل، فرم، کوئری و Blade.

### نصب {#start}

{{install php}}

به PHP 8.1 یا جدیدتر و لاراول 10، 11، 12 یا 13 نیاز دارد. پکیج دیگری به برنامه اضافه نمی‌کند و لاراول خودش آن را پیدا می‌کند. درخواستی که تاریخی نشان نمی‌دهد، تقویم، زبان‌ها و تعطیلات پکیج را بار نمی‌کند.

### تاریخ شمسی در مدل {#model}

نوع را در castهای مدل بنویسید. همان نوع، accessor و mutator است و ستون‌های پایگاه داده همان تاریخ میلادی معمولی می‌مانند. [بیشتر دربارهٔ مدل‌ها](../models/)

{{model php}}

{{model-use php}}

### بررسی تاریخ در فرم {#form}

[همهٔ قانون‌ها](../validation/#rules) رقم‌های فارسی و لاتین را می‌خوانند.

{{form php}}

### کوئری یک ماه شمسی {#month}

ماه به یک بازهٔ میلادی تبدیل می‌شود، پس ایندکس ستون استفاده می‌شود. [بیشتر دربارهٔ کوئری‌ها](../queries/)

{{query php}}

### نمایش در Blade {#view}

{{view php}}

`@jdate`، `@jwords`، `@jago` و `@jdigits` همان خروجی تابع‌های هم‌نامشان را می‌نویسند، و اگر پکیج دیگری تابع `jdate()` داشته باشد باز هم مال این پکیج می‌مانند.

### در Filament {#filament}

انتخابگرهای تاریخ Filament با متن میلادی کار می‌کنند، پس به هر فیلد بگویید تاریخ شمسی مدل را چطور بخواند و بنویسد:

{{filament php}}

انتخابگر خود Filament تقویم میلادی نشان می‌دهد. برای تقویم شمسی، [ariaieboy/filament-jalali](https://github.com/ariaieboy/filament-jalali) را نصب کنید و `->jalali()` را پیش از این خط‌ها صدا بزنید. ستون جدول فقط یک قالب می‌خواهد:

{{filament-column php}}

### تبدیل و قالب‌بندی {#convert}

{{to-jalali php}}

{{format php}}

تاریخ‌ها، تبدیل و قالب‌بندی در یک برنامهٔ PHP بدون لاراول هم کار می‌کنند. [بیشتر دربارهٔ تبدیل تاریخ](../convert/)

## مدل‌ها {#models}

> به فیلد نوع شمسی بدهید. در کد شمسی است و در پایگاه داده میلادی.

### فیلدها {#fields}

لازم نیست accessor یا mutator بنویسید. نوع فیلد هر دو کار را انجام می‌دهد: هنگام خواندن مدل، ستون را به تاریخ شمسی تبدیل می‌کند و هنگام ذخیره آن را برمی‌گرداند.

{{model}}

### ذخیره و تغییر {#save}

در پایگاه داده همان ستون‌های میلادی `DATE` و `TIMESTAMP` می‌ماند. پس ایندکس، مرتب‌سازی و توابع تاریخ پایگاه داده درست کار می‌کنند.

{{model-use}}

<div class="note go">

نوع `CreatedAt` و `UpdatedAt` را `time.Time` نگه دارید. لاراول گو فقط همین نوع را خودش پر می‌کند.

اتصال پایگاه داده را در UTC نگه دارید، همان‌طور که لاراول تنظیم می‌کند. در PostgreSQL، گذاشتن `timezone` در `DATABASE_URL` لحظهٔ اشتباهی در ستون `timestamptz` ذخیره می‌کند.

</div>

<div class="note php">

ستون را با یک تاریخ مقایسه کنید، نه با متن شمسی: `where('birthday', '>', JalaliDate::parse($text))`. لاراول مقدارهایی را که ذخیره می‌کنید cast می‌کند، ولی مقدارهای `where`، `firstOrCreate`، `upsert` و قانون `unique` را نه، و متن شمسی آنجا یک سال میلادی خوانده می‌شود. به همین دلیل `(string) $date` هم میلادی است. برای متنی که مردم می‌خوانند از `format()` یا `toJalali()` استفاده کنید.

</div>

### تاریخ‌هایی که نوع خود لاراول را دارند {#convert}

مقدار را همان‌جا که نمایش می‌دهید تبدیل کنید:

{{convert}}

### JSON {#json}

فیلد شمسی به شکل `"1405-10-05"` یا `"1405-10-05 14:30:00"` نوشته می‌شود و هر شکلی را که پکیج می‌شناسد می‌خواند. برای فیلدهایی که نوع خود لاراول را دارند:

{{json}}

## اعتبارسنجی {#validation}

> روزی را که وجود ندارد رد کنید، تاریخ را با فیلدی دیگر بسنجید، یا روز کاری و سن بخواهید.

### یک فرم {#form}

{{form}}

لاراول نوع فیلد را پیش از قانون‌ها بررسی می‌کند و اگر متن تاریخ نباشد، فقط می‌گوید فیلد نامعتبر است. در Go، `jrule.Field` می‌گوید فیلد باید یک تاریخ شمسی معتبر باشد. در Rust پیام `invalid` همین کار را می‌کند. در PHP، `JalaliRule::date()` این کار را می‌کند. آنجا قانون‌های مقایسه تاریخ همراه با ساعت را هم می‌پذیرند، پس برای روز تنها `date()` را هم بنویسید. همهٔ پیام‌ها ترجمهٔ فارسی و عربی دارند.

### قانون‌ها {#rules}

| قانون | چه می‌خواهد |
| --- | --- |
| [[date() / Date / date()]] | یک تاریخ شمسی واقعی |
| [[datetime() / DateTime / dateTime()]] | یک تاریخ شمسی واقعی همراه با ساعت |
| [[format(["d/m/Y"]) / Format("d/m/Y") / format('d/m/Y')]] | متنی به یکی از این شکل‌ها |
| [[after(x) / After(x) / after(x)]] [[after_or_equal(x) / AfterOrEqual(x) / afterOrEqual(x)]] | تاریخی بعد از `x`، یا از خود `x` به بعد |
| [[before(x) / Before(x) / before(x)]] [[before_or_equal(x) / BeforeOrEqual(x) / beforeOrEqual(x)]] | تاریخی پیش از `x`، یا تا خود `x` |
| [[equal(x) / Equal(x) / equal(x)]] [[not_equal(x) / NotEqual(x) / notEqual(x)]] | همان تاریخ `x`، یا تاریخی دیگر |
| [[between(x, y) / Between(x, y) / between(x, y)]] | تاریخی از `x` تا `y` |
| [[after_today() / AfterToday / afterToday()]] [[today_or_after() / TodayOrAfter / todayOrAfter()]] | بعد از امروز، یا از امروز به بعد |
| [[before_today() / BeforeToday / beforeToday()]] [[today_or_before() / TodayOrBefore / todayOrBefore()]] | پیش از امروز، یا تا امروز |
| [[future() / Future / future()]] [[past() / Past / past()]] | لحظه‌ای بعد یا پیش از اکنون |
| [[working_day() / WorkingDay / workingDay()]] | روزی که آخر هفته یا [تعطیل رسمی](../holidays/) نباشد |
| [[min_age(18) / MinAge(18) / minAge(18)]] [[max_age(60) / MaxAge(60) / maxAge(60)]] | تاریخ تولد کسی با این سن |

در PHP، هر قانون یک متد `JalaliRule` است و برای قانون‌هایی که به‌صورت متن می‌نویسید نام هم دارد: `jalali_after_or_equal:starts_on` به‌جای `JalaliRule::afterOrEqual('starts_on')`.

### مقدار مقایسه {#values}

`x` می‌تواند فیلدی دیگر ([["starts_on" / &f.StartsOn / 'starts_on']])، متن یک تاریخ (`"1405/01/01"`) یا خود تاریخ باشد. قانون‌ها رقم فارسی و عربی را می‌خوانند و تاریخ میلادی مثل `2026-12-26` را نمی‌پذیرند.

تاریخ با لحظه از روی روزش مقایسه می‌شود. اگر برای فیلد تاریخ و ساعت فقط تاریخ فرستاده شود، نیمه‌شب همان روز است و با همان مقایسه می‌شود. در Go قانون `DateTime` را روی فیلد `string` بگذارید، چون `jalali.DateTime` همیشه ساعت دارد.

## تاریخ‌ها {#dates}

> تاریخ را بسازید، بخوانید، تغییر دهید و مقایسه کنید، تا آخرین روز سال کبیسه.

دو نوع وجود دارد: تاریخ، و تاریخ همراه با ساعت. هیچ‌کدام در جا عوض نمی‌شوند و هر متد مقدار تازه‌ای برمی‌گرداند.

### ساختن {#create}

{{create}}

### خواندن از متن {#parse}

{{parse}}

نام روز هفته را می‌توان یک کلمه یا دو کلمه نوشت، مثل پنجشنبه و پنج شنبه، و درست بودن آن بررسی نمی‌شود. متنی که سال آن ۱۷۰۰ یا بیشتر باشد رد می‌شود، چون تاریخ میلادی است که در فیلد اشتباه آمده.

### اجزای تاریخ {#read}

{{read}}

### تغییر {#change}

{{change}}

### مقایسه {#compare}

اختلاف بر پایهٔ واحدهای کامل است و اگر تاریخ دیگر زودتر باشد منفی می‌شود.

{{compare}}

### اکنون و امروز {#clock}

این متدها از ساعت برنامه پیروی می‌کنند، پس سفر در زمان در تست‌ها کار می‌کند.

{{clock}}

## تعطیلات رسمی {#holidays}

> تعطیلات رسمی ایران را بشناسید، روزهای کاری را بشمارید و اگر تقویم سال عوض شد فهرست را تغییر دهید.

### بررسی یک روز {#ask}

{{holiday}}

آخر هفته به‌خودی‌خود تعطیل رسمی نیست. روز کاری روزی است که هیچ‌کدام نباشد.

### روزهای کاری {#working-days}

{{working-days}}

### کدام سال‌ها {#years}

| سال | تعداد تعطیلات |
| --- | --- |
| 1403 | 27 |
| 1404 | 26 |
| 1405 | 26 |
| 1406 | 27 |

این روزها از تقویم رسمی هر سال هستند. تعطیلی‌هایی که دولت در طول سال اعلام می‌کند در آن نیست. در سال‌های دیگر فقط تعطیلاتی شناخته می‌شوند که روز شمسی ثابت دارند، مثل نوروز، چون بقیه تابع تقویم قمری هستند. [[holidays_known(1407) / HolidaysKnown(1407) / Jalali::holidaysKnown(1407)]] می‌گوید فهرست یک سال کامل است یا نه.

### تغییر فهرست {#change}

بدون نسخهٔ تازهٔ پکیج، یک روز تعطیل اضافه کنید یا تعطیلی را بردارید. روزهای دیگر همان‌طور می‌مانند.

نام یک فایل JSON را در `JALALI_HOLIDAYS` بگذارید، مثلاً `JALALI_HOLIDAYS=storage/holidays.json`. برنامه هنگام شروع آن را می‌خواند:

```json
{
  "1406-02-05": "سالگرد شرکت",
  "1406-01-14": null
}
```

یا روزها را در پایگاه داده نگه دارید و هنگام شروع برنامه و هر بار که عوض شدند به پکیج بدهید:

{{set-holidays}}

هر بار فراخوانی جای تغییرهای قبلی و تغییرهای فایل را می‌گیرد. فهرست برای هر پردازه جداست، پس اگر چند سرور دارید روی هر کدام فراخوانی کنید. در PHP، آن را در متد `boot` یک service provider صدا بزنید. closure هم می‌گیرد، که در هر درخواست و هر job یک بار اجرا می‌شود، وقتی اولین تاریخ دربارهٔ تعطیلی می‌پرسد. می‌تواند از پایگاه داده بخواند، و تغییر بدون راه‌اندازی دوباره اثر می‌کند. در Go و Rust، [تابع تنظیمات](../install/#settings-using) می‌تواند تعطیلات را به همین شکل برگرداند.

## قالب‌بندی {#formatting}

> تاریخ را با قالب، رقم و زبانی که خواننده انتظار دارد نشان دهید.

### نمایش تاریخ {#show}

{{format}}

### حروف قالب {#letters}

حروف قالب همان حروف تابع `date` در PHP است:

| حروف | نمایش |
| --- | --- |
| `Y` `y` | سال: 1405، 05. `Y` چهار رقم دارد، مثل 0999 |
| `m` `n` `F` `M` | ماه: 01، 1، فروردین، فرو |
| `d` `j` `S` | روز: 05، 5 و پسوند ترتیبی آن |
| `l` `D` `w` `N` | روز هفته: شنبه، ش، 0 تا 6، 1 تا 7 |
| `z` `W` `t` `L` | روز سال از 1، هفتهٔ سال، تعداد روزهای ماه، 1 در سال کبیسه |
| `Q` `q` | نام و شمارهٔ فصل |
| `H` `G` `h` `g` `i` `s` | ساعت، دقیقه و ثانیه |
| `A` `a` | قبل از ظهر، ق ظ |
| `v` `u` | میلی‌ثانیه و میکروثانیه |
| `e` `T` `P` `O` `Z` | منطقهٔ زمانی و اختلاف آن |
| `c` `r` `U` | ISO 8601، تاریخ کامل با اختلاف زمانی و زمان یونیکس |

بک‌اسلش پیش از یک حرف، خود حرف را نگه می‌دارد. حروف strftime مثل `%Y` و `%B` هم کار می‌کنند.

### زبان‌ها {#languages}

فارسی، انگلیسی، دری، عربی، ترکی آذربایجانی، هزارگی، کردی و پشتو آماده‌اند. تاریخ‌ها به زبان پکیج نوشته می‌شوند، مگر اینکه زبان دیگری بدهید، مثلاً زبان درخواست:

{{request-language}}

با [[register_locale / RegisterLocale / Jalali::registerLocale()]] زبان خودتان را اضافه کنید.

## کوئری‌ها {#queries}

> رکوردهای یک روز، هفته، ماه، فصل یا سال شمسی را بخوانید و از ایندکس ستون استفاده کنید.

بازه می‌تواند یک روز، هفته، ماه، فصل یا سال شمسی باشد. در کوئری به بازه‌ای از تاریخ‌های میلادی تبدیل می‌شود، پس ایندکس ستون به کار می‌آید.

### رکوردهای یک بازه {#period}

{{query}}

نوع فیلد در مدل مشخص می‌کند ستون `DATE` است یا `TIMESTAMP`. در PHP، cast آن می‌گوید: `JalaliDate::class` یا `date` برای ستون `DATE`. برای کوئری بدون مدل خودتان بگویید: `within('shipped_on', date: true)`.

### گزارش ماهانه {#report}

شمارش رکوردهای یک سال در هر ماه شمسی، با یک کوئری:

{{count}}

برای جمع مبلغ یا گزارش‌های دیگر، ماه‌ها را یکی‌یکی بگیرید:

{{months}}

## نماها {#views}

> تاریخ شمسی را از هر نوع مقداری در قالب صفحه چاپ کنید.

{{view}}

تاریخ خالی چیزی نشان نمی‌دهد.

<div class="note rust">

نما هر `JalaliDateTime` را به شکل متن آن می‌گیرد. پس اگر `JALALI_DATETIME_FORMAT` ثانیه یا سال نداشته باشد، فیلترها هم آن را نمی‌بینند.

</div>

## همه‌ی متدها {#methods}

> متدهایی که صفحه‌های دیگر نشان نمی‌دهند، با نامشان در Go، Rust و PHP و یک نتیجه‌ی واقعی.

صفحه‌های [تاریخ](../dates/)، [قالب‌بندی](../formatting/)، [تعطیلات](../holidays/) و [کوئری](../queries/) متدهای پرکاربرد را با کد نشان می‌دهند. این صفحه بقیه را فهرست می‌کند. خط تیره یعنی آن زبان این کار را جور دیگری انجام می‌دهد و متن می‌گوید چطور.

### ساعت، دقیقه و ثانیه {#time}

مثال‌ها از `1405-10-05 14:30:45` شروع می‌کنند.

| Go | Rust | PHP | |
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

### شروع و پایان {#edges}

مثال‌ها از `1405-10-05 14:30:45` شروع می‌کنند که شنبه است.

| Go | Rust | PHP | |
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

### اختلاف و انتخاب {#differences}

مثال‌ها `1405-10-05 14:30:45` را با `1405-10-20 08:00:00` مقایسه می‌کنند.

| Go | Rust | PHP | |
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

### پرسش درباره‌ی امروز {#today}

این‌ها از ساعت برنامه پیروی می‌کنند و در تست با جابه‌جایی زمان عوض می‌شوند.

| Go | Rust | PHP | |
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

### منطقه‌ی زمانی و timestamp {#zones}

تاریخ با ساعت در منطقه‌ی زمانی تنظیمات است، مگر منطقه‌ی دیگری نام ببرید.

| Go | Rust | PHP | |
| --- | --- | --- | --- |
| `FromUnix` | `from_unix` | `JalaliDateTime::from` | از timestamp یونیکس: `1798329600` در تهران می‌شود `1405-10-06 03:30:00` |
| `AtIn` | `at_in` | — | یک تاریخ در ساعتی از منطقه‌ی زمانی‌ای که نام می‌برید |
| `ParseIn` | `parse_in` | `JalaliDateTime::parse` | خواندن متن در منطقه‌ی زمانی‌ای که نام می‌برید. در PHP آرگومان دوم `parse` است |
| `ParseFormatIn` | `parse_format_in` | `JalaliDateTime::parseFormat` | همان برای متن با قالب. در PHP آرگومان سوم `parseFormat` است |
| `Location` | `time_zone` | `timezone` | منطقه‌ی زمانی مقدار: `Asia/Tehran` |

### بازه‌ها {#periods}

بازه از شروع تا درست قبل از پایانش است؛ همان شکلی که کوئری لازم دارد.

| Go | Rust | PHP | |
| --- | --- | --- | --- |
| `DayPeriod` | `Period::day` | `Period::day` | یک روز: از `1405-10-05 00:00:00` تا `1405-10-06 00:00:00` |
| `WeekPeriod` | `Period::week` | `Period::week` | هفته‌ی یک تاریخ، از شنبه: از `1405-10-05 00:00:00` تا `1405-10-12 00:00:00` |
| `QuarterPeriod` | `Period::quarter` | `Period::quarter` | یک فصل از سال: زمستان ۱۴۰۵ `89` روز دارد |
| `Start` | `start` | `start` | اولین لحظه‌ی بازه |
| `Until` | `until` | `until` | لحظه‌ای که بازه قبل از آن تمام می‌شود |
| `Contains` | `contains` | `contains` | آیا یک تاریخ در بازه است: دی ۱۴۰۵ روز ۵ دی را دارد، `true` |

### کلمه و رقم {#words}

| Go | Rust | PHP | |
| --- | --- | --- | --- |
| `ToArabicDigits` | `to_arabic_digits` | `Jalali::toArabicDigits` | `1405/10/05` می‌شود `١٤٠٥/١٠/٠٥` |
| `FormatWordIn` | `format_word_in` | `formatWord` | تاریخ با حروفِ زبان دیگر: به انگلیسی `five Dey one thousand four hundred five`. در PHP آرگومان دوم `formatWord` است |
| `DiffForHumansIn` | `diff_for_humans_in` | `forHumans` | فاصله تا زمان دیگر به یک زبان: `2 هفته قبل`، `2 weeks ago`. در PHP آرگومان‌های `forHumans` هستند |

## تست {#testing}

> زمان را در تست ثابت کنید و تاریخ‌هایی را که برنامه نشان می‌دهد بررسی کنید.

{{testing}}

## اطمینان‌پذیری {#reliability}

> آنچه پکیج به یک سیستم عملیاتی قول می‌دهد، و پاسخ آن در هر لبهٔ تقویم.

### تضمین‌ها {#guarantees}

آنچه یک سیستم عملیاتی می‌تواند به آن تکیه کند:

- **بدون وضعیت پنهان.** تاریخ‌ها در جا عوض نمی‌شوند و منطقهٔ زمانی و زبان هر درخواست آرگومان هستند. هیچ درخواستی تاریخ درخواست دیگر را عوض نمی‌کند.
- **بدون خطای خاموش.** ساختن یا خواندن روزی که در تقویم نیست خطاست و به روز کناری تبدیل نمی‌شود. تاریخ میلادی در فیلد شمسی رد می‌شود.
- **دادهٔ استاندارد.** ستون‌ها `DATE` و `TIMESTAMP` میلادی هستند، پس گزارش‌ها، replicaها و سرویس‌های دیگر بدون این پکیج آن‌ها را می‌خوانند.
- **تست در هر تغییر.** تست‌ها با هر push روی SQLite، PostgreSQL و MySQL، در Go، Rust و PHP، اجرا می‌شوند.

### لبه‌ها {#edges}

لبه‌های تقویم یک پاسخ دارند که در همهٔ زبان‌ها یکی است:

| | نتیجه |
| --- | --- |
| یک سال بعد از 1403/12/30 | 1404/12/29 |
| یک ماه بعد از 1405/06/31 | 1405/07/30 |
| ماه‌های کامل از 30 مهر تا 1 آبان | 0 |
| سال‌های کامل از 1403/12/30 تا 1404/12/29 | 1 |
| `1404/12/30` | خطا: سال 1404 کبیسه نیست |
| `2026-10-05` به‌جای تاریخ شمسی | خطا |
| تولد 30 اسفند در سال عادی | 29 اسفند |
| ساعت 00:30 در شبی که ساعت در نیمه‌شب یک ساعت جلو می‌رود | 01:30 |
| ساعتی که دو بار نشان داده می‌شود | بار اول |
| روزی بعد از 9378/10/10 | در Go و Rust همان 9378/10/10، و در PHP خطا |

## تقویم {#calendar}

> هر روزی را تبدیل کنید، سال‌های کبیسه را ببینید و با روش شمارش پکیج آشنا شوید.

### تبدیل یک روز {#convert}

{{board}}

### سال‌های کبیسه {#leap}

سال‌های کبیسه از چرخهٔ ۳۳ ساله پیروی می‌کنند: 1399، 1403 و سپس 1408 با پنج سال فاصله. تاریخ‌ها از سال 1200 تا 1501 با تقویم فارسی ICU یکی است و تست‌ها این را بررسی می‌کنند. بعد از آن، ICU سال 1503 را کبیسه می‌داند و این پکیج سال 1502 را.

### محدوده {#range}

تاریخ‌ها از 1-01-01 تا 9378-10-10 هستند که همان 31 دسامبر 9999 و آخرین روزی است که پایگاه داده نگه می‌دارد. محاسبه‌ای که از دو سر تقویم بگذرد در Go و Rust همان‌جا می‌ایستد و در PHP خطا می‌دهد.

## تبدیل تاریخ {#convert}

> تاریخ میلادی را به شمسی و تاریخ شمسی را به میلادی تبدیل کنید، با یک خط کد Go، Rust یا PHP.

### تبدیل میلادی به شمسی {#to-jalali}

{{to-jalali}}

### تبدیل شمسی به میلادی {#to-gregorian}

{{to-gregorian}}

روزی که در تقویم نیست، مثل 1404/12/30، خطا می‌دهد.

### تبدیل اعداد فارسی و انگلیسی {#digits}

{{digits}}

خواندن تاریخ هر سه نوع رقم را می‌شناسد، پس متن فرم پیش از آن تغییری لازم ندارد.

### سال کبیسه و طول ماه {#leap}

{{leap}}

برای تبدیل دستی یک روز از [تقویم](../calendar/) استفاده کنید.

## مهاجرت از morilog/jalali یا Verta {#migrate}

> پکیج morilog/jalali یا hekmatinasser/verta را در برنامهٔ لاراول PHP مدل به مدل جایگزین کنید. جدول‌ها معادل هر دستور قدیمی را نشان می‌دهند.

### پیش از شروع {#start}

ستون‌های پایگاه داده تغییری نمی‌کنند، چون هر سه پکیج تاریخ را میلادی ذخیره می‌کنند. پکیج قبلی می‌تواند تا پایان کار نصب بماند، پس لازم نیست همه‌چیز را یک‌باره عوض کنید. نسخهٔ 0.1.2 یا جدیدتر را نصب کنید. پیش از آن، تابع `jdate()` این پکیج ممکن بود جای تابع morilog را بگیرد.

{{install php}}

### مدل به مدل {#steps}

1. یک مدل را انتخاب کنید و [نوع‌های شمسی](../models/) را در casts آن بنویسید.
2. این فیلد دیگر Carbon نیست. پیش از متدهای خود Carbon، مثل `diffForHumans()`، تابع `toCarbon()` را صدا بزنید. `verta($order->paid_at)` و `Jalalian::forge($order->paid_at)` همان تاریخ را می‌دهند، پس صفحه‌ها می‌توانند بعداً تغییر کنند. به جای `Jalalian::fromCarbon()` از `Jalalian::forge()` استفاده کنید.
3. [قانون‌های اعتبارسنجی](#rules) فرم‌های آن مدل را عوض کنید.
4. بعد از آخرین مدل، پکیج قبلی را با Composer حذف کنید.

تا وقتی هر دو نصب هستند، `jdate()` تابع morilog و `jalali()` تابع Verta است. این‌ها همیشه برای همین پکیج‌اند:

{{migrate-view php}}

### از morilog/jalali {#morilog}

`$c` یک Carbon است. دستوری که نام کلاس ندارد، روی شیء ردیف اول صدا زده می‌شود.

| morilog/jalali 3 | laravel-jalali |
| --- | --- |
| `jdate($c)`, `Jalalian::forge($c)`, `Jalalian::fromCarbon($c)` | `JalaliDateTime::from($c)` |
| `Jalalian::now()` | `JalaliDateTime::now()` |
| `new Jalalian(1405, 10, 5, 14, 30, 0)` | `JalaliDateTime::of(1405, 10, 5, 14, 30, 0)` |
| `Jalalian::fromFormat('Y/m/d', $text)` | `JalaliDateTime::parseFormat('Y/m/d', $text)` |
| `getYear()`, `getMonth()`, `getDay()` | `year`, `month`, `day` |
| `getMonthDays()`, `getDayOfYear()` | `daysInMonth()`, `dayOfYear()` |
| `getDayOfWeek()` | `weekday()->value` |
| `addMonths(3)`, `subDays(2)` | `addMonths(3)`, `addDays(-2)` |
| `getFirstDayOfWeek()`, `getFirstDayOfYear()` | `startOfWeek()`, `startOfYear()` |
| `lessThan($other)`, `greaterThan($other)`, `equalsTo($other)` | `isBefore($other)`, `isAfter($other)`, `equals($other)` |
| `toCarbon()`, `getTimestamp()` | `toCarbon()`, `timestamp()` |
| `CalendarUtils::toJalali(2026, 12, 26)` | `Jalali::toJalali(2026, 12, 26)` |
| `CalendarUtils::toGregorian(1405, 10, 5)` | `Jalali::toGregorian(1405, 10, 5)` |
| `CalendarUtils::checkDate(1405, 12, 30)` | `Jalali::isValidDate(1405, 12, 30)` |
| `CalendarUtils::strftime('%d %B %Y', $time)` | `JalaliDateTime::from($time)->format('%d %B %Y')` |
| `CalendarUtils::convertNumbers($text)` | `Jalali::toPersianDigits($text)` |
| `CalendarUtils::convertNumbers($text, true)` | `Jalali::toLatinDigits($text)` |

### از Verta {#verta}

| Verta 8 و 9 | laravel-jalali |
| --- | --- |
| `verta($c)`, `Verta::instance($c)` | `JalaliDateTime::from($c)` |
| `Verta::now()`, `Verta::tomorrow()` | `JalaliDateTime::now()`, `JalaliDate::tomorrow()` |
| `Verta::createJalali(1405, 10, 5, 14, 30, 0)` | `JalaliDateTime::of(1405, 10, 5, 14, 30, 0)` |
| `Verta::createJalaliDate(1405, 10, 5)` | `JalaliDate::of(1405, 10, 5)` |
| `Verta::parse($text)->toCarbon()` | `JalaliDateTime::parse($text)->toCarbon()` |
| `Verta::parseFormat('d/m/Y', $text)` | `JalaliDate::parseFormat('d/m/Y', $text)` |
| `formatDate()`, `formatDatetime()` | `format('Y-m-d')`, `format('Y-m-d H:i:s')` |
| `formatWord('l dS F')`, `formatGregorian('Y-m-d')` | `formatWord('l dS F')`, `formatGregorian('Y-m-d')` |
| `formatDifference()` | `forHumans()` |
| `dayOfWeek`, `dayOfYear`, `daysInMonth` | `weekday()->value`, `dayOfYear()`, `daysInMonth()` |
| `addMonth()`, `subDays(2)` | `addMonths(1)`, `addDays(-2)` |
| `startMonth()`, `endYear()` | `startOfMonth()`, `endOfYear()` |
| `month(1)`, `setTimeString('12:20')` | `withMonth(1)`, `withTimeString('12:20')` |
| `gt($other)`, `eq($other)`, `between($a, $b)` | `isAfter($other)`, `equals($other)`, `isBetween($a, $b)` |
| `diffDays($other)`, `diffMonths($other)` | `diffInDays($other)`, `diffInMonths($other)` |
| `Verta::isValidDate(1405, 12, 30)` | `Jalali::isValidDate(1405, 12, 30)` |
| `Verta::enToFaNumbers($text)`, `Verta::faToEnNumbers($text)` | `Jalali::toPersianDigits($text)`, `Jalali::toLatinDigits($text)` |

### قانون‌های اعتبارسنجی Verta {#rules}

| Verta | laravel-jalali |
| --- | --- |
| `jdate`, `jdate:Y/m/d` | `jalali_format:Y/m/d` |
| `jdatetime` | `jalali_format:Y/m/d H:i:s` |
| `jdate_equal`, `jdate_not_equal` | `jalali_equal`, `jalali_not_equal` |
| `jdate_after`, `jdate_after_equal` | `jalali_after`, `jalali_after_or_equal` |
| `jdate_before`, `jdate_before_equal` | `jalali_before`, `jalali_before_or_equal` |

قانون‌های مقایسه، ساعت و نام یک فیلد دیگر را هم می‌پذیرند. اگر فقط تاریخ می‌خواهید، `jalali_date` را کنارشان بگذارید.

### چه چیزی جواب دیگری می‌دهد {#differences}

|  | قبلاً | حالا |
| --- | --- | --- |
| منطقهٔ زمانی | منطقهٔ خود Carbon | `Asia/Tehran` یا [منطقه‌ای که تنظیم کنید](../install/#settings) |
| `addDays(1)` | Verta خود شیء را تغییر می‌دهد | شیء جدید برمی‌گرداند: `$date = $date->addDays(1)` |
| `(string) $date` | متن شمسی | متن میلادی برای پایگاه داده. `{{ $date }}` و `toJalali()` شمسی هستند |
| یک سال بعد از 30 اسفند 1403 | Verta: اول فروردین 1405 | 29 اسفند 1404 |
| شروع و پایان ماه | morilog ساعت را نگه می‌دارد | 00:00:00 و 23:59:59 |
| تاریخ قبلی در `diffInDays()` | Verta: عدد مثبت | عدد منفی |
| حرف‌های `a` و `S` | morilog: ب.ظ و ام | ب ظ و م |
| تاریخ در JSON | یک شیء | `"1405-10-05 14:30:00"` |

## هوش مصنوعی {#ai}

> به دستیار کدنویسی، مثل Claude Code، Cursor یا Codex، یاد بدهید که از پکیج بدون حدس زدن استفاده کند.

### اضافه کردن skill {#skill}

این پکیج یک skill دارد که قواعد و کد آن را به دستیار یاد می‌دهد. با این دستور به برنامهٔ خود اضافه کنید:

```text
npx skills add spirket/laravel-jalali
```

در لاراول PHP با [Laravel Boost](https://laravel.com/docs/boost)، دستور `php artisan boost:install` آن را در فهرست skillهای پکیج‌ها نشان می‌دهد تا انتخابش کنید. اگر Node ندارید، این متن را به دستیار خود بدهید:

```text
Download https://raw.githubusercontent.com/spirket/laravel-jalali/main/.agents/skills/laravel-jalali/SKILL.md into .agents/skills/laravel-jalali/SKILL.md, list `laravel-jalali` under the Skills section of AGENTS.md if it isn't already there, and use it for every Jalali date in this application.
```

این skill قواعد پکیج و کد آن را به هر سه زبان دارد، و تست‌ها آن کد را اجرا می‌کنند.

### همهٔ راهنما در یک فایل {#llms}

- [llms.txt](https://spirket.github.io/laravel-jalali/llms.txt) فهرست صفحه‌هاست و هر صفحه یک نسخهٔ Markdown دارد.
- [llms-full.txt](https://spirket.github.io/laravel-jalali/llms-full.txt) همهٔ راهنما را به انگلیسی در یک فایل دارد، برای دستیاری که به پروژهٔ شما دسترسی ندارد.

در صفحهٔ عریض، هر صفحه دکمهٔ «کپی به‌صورت Markdown» هم دارد.

### تغییر پکیج با هوش مصنوعی {#contribute}

فایل [AGENTS.md](https://github.com/spirket/laravel-jalali/blob/main/AGENTS.md) ساختار، بررسی‌ها و قواعد مخزن را توضیح می‌دهد. [راهنمای مشارکت](https://github.com/spirket/laravel-jalali/blob/main/CONTRIBUTING.fa.md) می‌گوید یک تغییر چطور پذیرفته می‌شود.

## پرسش‌های رایج {#questions}

> پاسخ کوتاه دربارهٔ نام‌ها، پایگاه داده، منطقهٔ زمانی و لاراول PHP.

### جلالی و شمسی یکی هستند؟ {#names}

بله. جلالی، شمسی، هجری شمسی، هجری خورشیدی و تقویم ایرانی نام‌های یک تقویم هستند که تقویم رسمی ایران است. سال با نوروز شروع می‌شود.

### با لاراول PHP کار می‌کند؟ {#php}

بله، با لاراول 10 تا 13 روی PHP 8.1 یا جدیدتر: [تاریخ شمسی در لاراول PHP](../php/) را ببینید. هر سه پکیج پاسخ یکسان می‌دهند، پس برنامه می‌تواند از یک زبان به زبان دیگر برود و قالب‌ها و پایگاه داده‌اش همان بماند.

### الان از morilog/jalali یا Verta استفاده می‌کنم {#other}

هر دو می‌توانند نصب بمانند تا [مدل به مدل مهاجرت کنید](../migrate/). ستون‌ها تغییری نمی‌کنند.

### در پایگاه داده چه ذخیره می‌شود؟ {#database}

یک `DATE` یا `TIMESTAMP` معمولی میلادی. برنامه‌ای که همین ستون‌ها را دارد به migration نیاز ندارد. فقط نوع فیلد را در مدل عوض کنید.

### کدام پایگاه‌های داده پشتیبانی می‌شوند؟ {#databases}

SQLite، PostgreSQL و MySQL. تست‌ها روی هر سه اجرا می‌شوند.

### بدون مدل هم کار می‌کند؟ {#alone}

بله. توابعی که تاریخ را [تبدیل](../convert/) می‌کنند، می‌خوانند یا قالب‌بندی می‌کنند به پایگاه داده و درخواست نیاز ندارند.

### چرا تاریخ یک روز جلو یا عقب است؟ {#time-zone}

یک لحظه در منطقهٔ زمانی دیگر تاریخ دیگری دارد: ساعت 22:00 به وقت UTC در تهران روز بعد است. پکیج لحظه‌ها را به وقت `Asia/Tehran` نشان می‌دهد، مگر اینکه در [تنظیمات](../install/#settings) منطقهٔ دیگری بدهید. ستون `DATE` منطقهٔ زمانی ندارد و جابه‌جا نمی‌شود.

### تعطیلات رسمی را می‌شناسد؟ {#holidays}

بله، تعطیلات 1403 تا 1406 را. می‌توانید بدون نسخهٔ تازهٔ پکیج [روزی را اضافه یا حذف کنید](../holidays/#change).
