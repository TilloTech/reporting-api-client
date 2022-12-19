<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Traits;

use Closure;
use Illuminate\Support\Str;

/**
 * Enum method name definition annotations can't use kebab case names.
 *
 * So values() method is over-ridden to return kebab-case
 *
 * As in base Enum class, labels() defaults to be the same as values(), override if a different label format is required
 */
trait HasKebabCaseEnums
{

    protected static function values(): Closure
    {
        return fn (string $methodName) => self::snakeToKebab($methodName);
    }

    protected static function labels(): Closure
    {
        return fn (string $methodName) => self::snakeToKebab($methodName);
    }

    public static function snakeToKebab(string $snake): string
    {
        $camel = Str::camel($snake);
        return Str::kebab($camel);
    }
}