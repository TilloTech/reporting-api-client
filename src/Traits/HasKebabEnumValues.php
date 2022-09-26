<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Traits;

use Closure;
use Illuminate\Support\Str;
use Spatie\Enum\Enum;

trait HasKebabEnumValues
{
    protected static function values(): Closure
    {
        return function(string $name): string|int {
            return Str::kebab($name);
        };
    }

    public static function fromKebab(string $kebab): Enum
    {
        $camel = Str::camel($kebab);
        $snake = Str::snake($camel);
        return self::from($snake);
    }
}