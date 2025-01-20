<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;
use Tillo\ReportingApiClient\Enums\DeliveryMethod;

class DeliveryMethodCast implements Cast
{
    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): DeliveryMethod
    {
        return DeliveryMethod::from(strtolower($value));
    }
}