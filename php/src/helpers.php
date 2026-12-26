<?php

use Negahi\Jalali\Jalali;
use Negahi\Jalali\JalaliDate;
use Negahi\Jalali\JalaliDateTime;

// Verta and morilog/jalali have functions with some of these names. Theirs stay when they are
// installed, whichever Composer loads first, so adding this package breaks no code of theirs.
if (! function_exists('jalali') && ! class_exists('Hekmatinasser\Jalali\Jalali') && ! class_exists('Ariaieboy\Jalali\Jalali')) {
    /**
     * Converts a Carbon, a Unix time, or Jalali text, as in jalali($order->created_at)->format('Y/m/d').
     * It is the current time without an argument, and null for null.
     */
    function jalali(DateTimeInterface|JalaliDateTime|JalaliDate|int|string|null $value = null): ?JalaliDateTime
    {
        return match (true) {
            $value !== null => JalaliDateTime::from($value),
            func_num_args() === 0 => JalaliDateTime::now(),
            default => null,
        };
    }
}

if (! function_exists('jdate') && ! class_exists('Morilog\Jalali\Jalalian')) {
    /** Writes a date in a view, such as "5 دی 1405", or nothing for null. */
    function jdate(DateTimeInterface|JalaliDateTime|JalaliDate|int|string|null $value, string $layout = 'j F Y', ?string $locale = null): string
    {
        return Jalali::format($value, $layout, $locale);
    }
}

if (! function_exists('jwords')) {
    /** Writes a date with its numbers in words, such as "شنبه پنجم دی یک هزار و چهارصد و پنج", or nothing for null. */
    function jwords(DateTimeInterface|JalaliDateTime|JalaliDate|int|string|null $value, string $layout = 'l jS F Y', ?string $locale = null): string
    {
        return Jalali::formatWord($value, $layout, $locale);
    }
}

if (! function_exists('jago')) {
    /** Describes a date relative to now, such as "3 دقیقه قبل", or nothing for null. */
    function jago(DateTimeInterface|JalaliDateTime|JalaliDate|int|string|null $value, ?string $locale = null): string
    {
        return Jalali::forHumans($value, $locale);
    }
}

if (! function_exists('jdigits')) {
    /** Writes the digits of a text in Persian. */
    function jdigits(Stringable|string|int|float|null $text): string
    {
        return Jalali::toPersianDigits($text);
    }
}
