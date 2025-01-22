<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;
use Tillo\ReportingApiClient\Enums\ReportStatus;

class ReportStatusCast implements Cast
{
    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): ReportStatus
    {
        return ReportStatus::from(strtolower($value));
    }
}