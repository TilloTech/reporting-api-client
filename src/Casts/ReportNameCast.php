<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;
use Tillo\ReportingApiClient\Enums\ReportName;

class ReportNameCast implements Cast
{
    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): ReportName
    {
        return ReportName::tryFrom($value) ?? ReportName::unknown();
    }
}