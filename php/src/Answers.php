<?php

namespace Negahi\Jalali;

use Illuminate\Container\Container;

/**
 * What the application answered in this request or job. Laravel forgets it at the end, in Octane and
 * queue workers too, so the next one asks again.
 *
 * @internal
 */
final class Answers
{
    public ?Settings $settings = null;

    /** @var array<int, string>|null The changes to the holidays, from the closure of Jalali::setHolidays(). */
    public ?array $changes = null;

    /** Outside Laravel there is no request, so nothing is kept. */
    public static function current(): ?self
    {
        $app = class_exists(Container::class, false) ? Container::getInstance() : null;

        return $app?->bound(self::class) ? $app->make(self::class) : null;
    }

    public static function forget(): void
    {
        if (($answers = self::current()) !== null) {
            $answers->settings = $answers->changes = null;
        }
    }
}
