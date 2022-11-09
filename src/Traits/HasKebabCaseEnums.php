<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Traits;

use Closure;
use Illuminate\Support\Str;
use Spatie\Enum\Enum;

/**
 * Enum method name definition annotations can't use kebab case names.
 *
 * So a fromKebab builder method is provided to convert to snake case before instantiation.
 *
 * values() and labels() methods are then over-ridden to return kebab-case
 */
trait HasKebabCaseEnums
{

    protected static function values(): Closure
    {
        return fn (string $name) => self::snakeToKebab($name);
    }

    protected static function labels(): Closure
    {
        return fn (string $name) => self::snakeToKebab($name);
    }

    public static function fromKebab(string $kebab): Enum
    {
        return self::from(self::kebabToSnake($kebab));
    }

    public static function kebabToSnake(string $kebab): string
    {
        $camel = Str::camel($kebab);
        return Str::snake($camel);
    }

    public static function snakeToKebab(string $snake): string
    {
        $camel = Str::camel($snake);
        return Str::kebab($camel);
    }

}