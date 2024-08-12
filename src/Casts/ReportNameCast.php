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
        return ReportName::tryFrom($value) ?? ReportName::unknown();
    }
}