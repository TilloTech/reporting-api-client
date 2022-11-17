<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Traits;

use Closure;
use Illuminate\Support\Str;

/**
 * Enum method name definition annotations can't use kebab case names.
 *
 * So values() and labels() methods are over-ridden to return kebab-case, Spaced case respectively
 */
trait HasKebabCaseEnums
{

    protected static function values(): Closure
    {
        return fn (string $methodName) => self::snakeToKebab($methodName);
    }

    protected static function labels(): Closure
    {
        return fn (string $methodName) => self::snakeToLabel($methodName);
    }

    public static function snakeToLabel(string $snake): string
    {
        $spaces = Str::replace('_',' ', $snake);
        return Str::ucfirst($spaces);
    }

    public static function snakeToKebab(string $snake): string
    {
        $camel = Str::camel($snake);
        return Str::kebab($camel);
    }
}