<?php

namespace Negahi\Jalali;

use Closure;
use DateTimeZone;
use Exception;
use Illuminate\Container\Container;
use Illuminate\Contracts\Debug\ExceptionHandler;
use InvalidArgumentException;

/**
 * The package's settings, which every date in the process shares.
 *
 * @internal Change them in config/jalali.php, with Jalali::configure(), or with Jalali::settingsUsing().
 */
final class Settings
{
    private static ?self $current = null;

    /** @var (Closure(): array<string, mixed>)|null */
    private static ?Closure $source = null;

    /** @var array<string, mixed> The configuration that the current settings are made of. */
    private static array $config = [];

    /** @var (Closure(): (array<string, mixed>|null))|null */
    private static ?Closure $resolver = null;

    private static bool $resolving = false;

    /** @var array<string, mixed>|null The resolver's last answer, and the settings that it became. They are used again only for an equal answer. */
    private static ?array $asked = null;

    private static ?self $resolved = null;

    /** @var array<int, string>|null */
    private ?array $changes = null;

    /** @var array<string, DateTimeZone> */
    private static array $timezones = [];

    /** @param array<int, true> $weekend */
    private function __construct(
        public readonly DateTimeZone $timezone,
        public readonly string $locale,
        public readonly string $dateFormat,
        public readonly string $dateTimeFormat,
        public readonly array $weekend,
        /** @var array<string, string|null> */
        public readonly array $holidays,
        public readonly ?string $holidaysFile,
    ) {}

    public static function get(): self
    {
        if (self::$current === null) {
            $config = self::$source === null ? [] : (self::$source)();
            self::$current = self::make($config);
            self::$config = $config;
        }

        // A resolver that reads a model with a Jalali date gets the configuration, and doesn't ask itself again.
        if (self::$resolver === null || self::$resolving) {
            return self::$current;
        }

        $answers = Answers::current();
        if ($answers?->settings !== null) {
            return $answers->settings;
        }
        $settings = self::resolve(self::$resolver, self::$current);
        if ($answers !== null) {
            $answers->settings = $settings;
        }

        return $settings;
    }

    /**
     * Asks the application for the settings in each request and job, so that a change applies without a restart.
     *
     * @param  (Closure(): (array<string, mixed>|null))|null  $resolver
     */
    public static function resolveUsing(?Closure $resolver): void
    {
        [self::$resolver, self::$asked, self::$resolved] = [$resolver, null, null];
        Answers::forget();
    }

    /** @param Closure(): (array<string, mixed>|null) $resolver */
    private static function resolve(Closure $resolver, self $configured): self
    {
        self::$resolving = true;
        try {
            $asked = array_filter($resolver() ?? [], static fn (mixed $value): bool => $value !== null && $value !== '');
            if ($asked === []) {
                return $configured;
            }
            $same = $asked === self::$asked;
            if ($same && self::$resolved !== null) {
                return self::$resolved;
            }

            [self::$asked, self::$resolved] = [$asked, null];
            try {
                $settings = self::make([...self::$config, ...$asked]);
                if (isset($asked['holidays']) || isset($asked['holidays_file'])) {
                    $settings->changes();
                }

                return self::$resolved = $settings;
            } catch (InvalidArgumentException $e) {
                if (! $same) {
                    self::report($e);
                }

                return $configured;
            }
        } finally {
            self::$resolving = false;
        }
    }

    private static function report(InvalidArgumentException $e): void
    {
        $e = new InvalidArgumentException('The settings of Jalali::settingsUsing() can\'t be used, so the ones of the configuration are: '.$e->getMessage(), previous: $e);
        $app = class_exists(Container::class, false) ? Container::getInstance() : null;
        if ($app?->bound(ExceptionHandler::class)) {
            $app->make(ExceptionHandler::class)->report($e);
        } else {
            error_log($e->getMessage());
        }
    }

    /** @return array<int, string> The changes to the official holidays, by date. */
    public function changes(): array
    {
        return $this->changes ??= Holidays::fromSettings($this);
    }

    /**
     * Reads the settings when a date first needs them, so a request without one
     * pays nothing.
     *
     * @param  (Closure(): array<string, mixed>)|null  $source
     */
    public static function use(?Closure $source): void
    {
        self::$source = $source;
        self::$current = self::$asked = self::$resolved = null;
        Answers::forget();
        if (class_exists(Holidays::class, false)) {
            Holidays::change(null);
        }
    }

    public static function timezone(DateTimeZone|string $timezone): DateTimeZone
    {
        if ($timezone instanceof DateTimeZone) {
            return $timezone;
        }

        try {
            if (isset(self::$timezones[$timezone])) {
                return self::$timezones[$timezone];
            }
            // PHP takes a name in any letter case, and keeps the zone's rules again for each spelling of it.
            $names = timezone_identifiers_list(DateTimeZone::ALL_WITH_BC);
            $known = array_search(strtolower($timezone), array_map(strtolower(...), $names), true);
            $zone = new DateTimeZone($known === false ? $timezone : $names[$known]);
            if (count(self::$timezones) >= 1000) {
                self::$timezones = [];
            }

            return self::$timezones[$timezone] = $zone;
        } catch (Exception) {
            throw new InvalidArgumentException("\"$timezone\" isn't a time zone such as Asia/Tehran.");
        }
    }

    /** @param array<string, mixed> $config */
    private static function make(array $config): self
    {
        $text = static fn (string $key, string $default): string => is_string($config[$key] ?? null) && $config[$key] !== ''
            ? $config[$key]
            : $default;

        // A server's clock is often in UTC, which isn't where its people are.
        $own = date_default_timezone_get();
        $name = $text('timezone', $own === 'UTC' ? 'Asia/Tehran' : $own);
        try {
            $timezone = self::timezone($name);
        } catch (InvalidArgumentException) {
            throw new InvalidArgumentException("JALALI_TIMEZONE is \"$name\", which isn't a time zone such as Asia/Tehran.");
        }

        $locale = strtr($text('locale', 'fa'), '-', '_');
        if (! Locales::has($locale)) {
            throw new InvalidArgumentException("JALALI_LOCALE is \"$locale\", which isn't a language that the package has: add it with Jalali::registerLocale(), or use one of fa, en, fa_AF, ar, az, haz, ku, and ps.");
        }

        $weekend = [];
        foreach ((array) ($config['weekend'] ?? ['thursday', 'friday']) as $day) {
            $weekend[self::weekday($day)->value] = true;
        }

        return new self(
            $timezone,
            $locale,
            $text('date_format', 'Y-m-d'),
            $text('datetime_format', 'Y-m-d H:i:s'),
            $weekend,
            (array) ($config['holidays'] ?? []),
            $text('holidays_file', '') ?: null,
        );
    }

    private static function weekday(mixed $day): Weekday
    {
        foreach (Weekday::cases() as $case) {
            if ($day === $case || $day === $case->value || is_string($day) && strcasecmp($day, $case->name) === 0) {
                return $case;
            }
        }

        throw new InvalidArgumentException('A day of the weekend must be a name such as "friday", not '.var_export($day, true).'.');
    }
}
