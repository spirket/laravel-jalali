# استفاده از پکیج با هوش مصنوعی

به دستیار کدنویسی، مثل Claude Code، Cursor یا Codex، یاد بدهید که از پکیج بدون حدس زدن استفاده کند.

## اضافه کردن skill

این پکیج یک skill دارد که قواعد و کد آن را به دستیار یاد می‌دهد. با این دستور به برنامهٔ خود اضافه کنید:

```text
npx skills add m-negahi/laravel-jalali
```

در لاراول PHP با [Laravel Boost](https://laravel.com/docs/boost)، دستور `php artisan boost:install` آن را در فهرست skillهای پکیج‌ها نشان می‌دهد تا انتخابش کنید. اگر Node ندارید، این متن را به دستیار خود بدهید:

```text
Download https://raw.githubusercontent.com/m-negahi/laravel-jalali/main/.agents/skills/laravel-jalali/SKILL.md into .agents/skills/laravel-jalali/SKILL.md, list `laravel-jalali` under the Skills section of AGENTS.md if it isn't already there, and use it for every Jalali date in this application.
```

این skill قواعد پکیج و کد آن را به هر سه زبان دارد، و تست‌ها آن کد را اجرا می‌کنند.

## همهٔ راهنما در یک فایل

- [llms.txt](https://m-negahi.github.io/laravel-jalali/llms.txt) فهرست صفحه‌هاست و هر صفحه یک نسخهٔ Markdown دارد.
- [llms-full.txt](https://m-negahi.github.io/laravel-jalali/llms-full.txt) همهٔ راهنما را به انگلیسی در یک فایل دارد، برای دستیاری که به پروژهٔ شما دسترسی ندارد.

در صفحهٔ عریض، هر صفحه دکمهٔ «کپی به‌صورت Markdown» هم دارد.

## تغییر پکیج با هوش مصنوعی

فایل [AGENTS.md](https://github.com/m-negahi/laravel-jalali/blob/main/AGENTS.md) ساختار، بررسی‌ها و قواعد مخزن را توضیح می‌دهد. [راهنمای مشارکت](https://github.com/m-negahi/laravel-jalali/blob/main/CONTRIBUTING.fa.md) می‌گوید یک تغییر چطور پذیرفته می‌شود.

