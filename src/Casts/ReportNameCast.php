<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\DataProperty;
use Tillo\ReportingApiClient\Enums\ReportName;

class ReportNameCast implements Cast
{
    public function cast(DataProperty $property, mixed $value): ReportName
    {
        if (is_null(ReportName::tryFrom($value))) {
            return ReportName::unknown();
        }

        return ReportName::from($value);
    }
}