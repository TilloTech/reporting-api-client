<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\DataProperty;
use Tillo\ReportingApiClient\Enums\DiscountType;

class DiscountTypeCast implements Cast
{
    public function cast(DataProperty $property, mixed $value): DiscountType
    {
        $lowerCase = strtolower($value);
        $type = match ($lowerCase) {
            'standard', 'standard-discount' => 'standard-discount',
            default => $lowerCase
        };
        return DiscountType::from($type);
    }
}