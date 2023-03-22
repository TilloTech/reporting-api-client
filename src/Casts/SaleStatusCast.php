<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\DataProperty;
use Tillo\ReportingApiClient\Enums\SaleStatus;

class SaleStatusCast implements Cast
{
    public function cast(DataProperty $property, mixed $value): SaleStatus
    {
        return SaleStatus::from(strtolower($value));
    }
}