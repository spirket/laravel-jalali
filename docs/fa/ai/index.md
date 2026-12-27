# استفاده از Laravel Jalali با هوش مصنوعی

قواعد و مثال‌های پکیج را در اختیار دستیار کدنویسی، مانند Claude Code، Cursor یا Codex، بگذارید.

## افزودن skill

این پکیج یک skill دارد که قواعد و کد آن را به دستیار یاد می‌دهد. آن را به برنامه‌ی خود اضافه کنید:

```text
npx skills add spirket/laravel-jalali
```

در لاراول PHP با [Laravel Boost](https://laravel.com/docs/boost)، دستور `php artisan boost:install` آن را در فهرست skillهای پکیج‌ها نشان می‌دهد تا انتخابش کنید. اگر Node ندارید، این متن را به دستیار خود بدهید:

```text
Download https://raw.githubusercontent.com/spirket/laravel-jalali/main/.agents/skills/laravel-jalali/SKILL.md into .agents/skills/laravel-jalali/SKILL.md, list `laravel-jalali` under the Skills section of AGENTS.md if it isn't already there, and use it for every Jalali date in this application.
```

این skill قواعد پکیج و کد آن را به هر سه زبان دارد، و تست‌ها آن کد را اجرا می‌کنند.

## همه‌ی راهنما در یک فایل

- [llms.txt](https://spirket.github.io/laravel-jalali/llms.txt) فهرست صفحه‌هاست و هر صفحه یک نسخه‌ی Markdown دارد.
- [llms-full.txt](https://spirket.github.io/laravel-jalali/llms-full.txt) همه‌ی راهنما را به انگلیسی در یک فایل دارد، برای دستیاری که به پروژه‌ی شما دسترسی ندارد.

در صفحه‌ی عریض، هر صفحه دکمه‌ی «کپی به صورت Markdown» هم دارد.

## تغییر پکیج با هوش مصنوعی

فایل [AGENTS.md](https://github.com/spirket/laravel-jalali/blob/main/AGENTS.md) ساختار، بررسی‌ها و قواعد مخزن را توضیح می‌دهد. [راهنمای مشارکت](https://github.com/spirket/laravel-jalali/blob/main/CONTRIBUTING.fa.md) روش ارسال یک تغییر را توضیح می‌دهد.

