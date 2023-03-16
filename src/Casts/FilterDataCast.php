<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\DataProperty;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Data\Reports\FinanceSalesReconciliation\FilterData;

class FilterDataCast implements Cast
{
    public function cast(DataProperty $property, mixed $value): FilterDataInterface
    {
        return FilterData::from($value);
    }
}