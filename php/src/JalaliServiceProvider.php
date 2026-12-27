<?php

namespace Negahi\Jalali;

use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Factory;
use Illuminate\Validation\Validator;
use Illuminate\View\Compilers\BladeCompiler;

/** Reads the settings, translates the validation messages, and adds the rules written as text and the directives of Blade. Laravel finds it by itself. */
final class JalaliServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(dirname(__DIR__).'/config/jalali.php', 'jalali');

        $app = $this->app;
        Settings::use(static fn (): array => (array) $app->make('config')->get('jalali'));
        Settings::resolveUsing(null);
        $app->scoped(Answers::class);
    }

    public function boot(): void
    {
        // Laravel forgets the answers between the requests of Octane and the jobs of a worker, but not between those of a test.
        $this->app->make('events')->listen(RequestHandled::class, Answers::forget(...));
        $this->loadJsonTranslationsFrom(dirname(__DIR__, 2).'/lang');
        $this->callAfterResolving('validator', self::addRules(...));
        $this->callAfterResolving('blade.compiler', self::addDirectives(...));

        if ($this->app->runningInConsole()) {
            $this->publishes([dirname(__DIR__).'/config/jalali.php' => $this->app->configPath('jalali.php')], 'jalali-config');
        }
    }

    /** They call the package by the names of its classes, so another package's jdate() doesn't change what they write. */
    private static function addDirectives(BladeCompiler $blade): void
    {
        foreach (['jdate' => 'format', 'jwords' => 'formatWord', 'jago' => 'forHumans', 'jdigits' => 'toPersianDigits'] as $name => $method) {
            $blade->directive($name, static fn (string $value): string => '<?php echo e(\\'.Jalali::class."::$method($value)); ?>");
        }
    }

    private static function addRules(Factory $validation): void
    {
        foreach (JalaliRule::NAMES as $name => $method) {
            $validation->extend(
                $name,
                static fn (string $attribute, mixed $value, array $parameters, Validator $validator): bool => JalaliRule::named($name, array_values($parameters), $validator)->passes($attribute, $value),
                $name,
            );
            $validation->replacer($name, static function (string $message, string $attribute, string $rule, array $parameters, Validator $validator) use ($name): string {
                $rule = JalaliRule::named($name, array_values($parameters), $validator);
                // The name stands for the package's message. Any other is the application's own.
                if ($message === $name || $message === "validation.$name") {
                    return $rule->translated($attribute);
                }

                $replace = $rule->replacements($attribute);

                return str_replace(array_map(static fn (string $key): string => ":$key", array_keys($replace)), $replace, $message);
            });
        }
    }
}
