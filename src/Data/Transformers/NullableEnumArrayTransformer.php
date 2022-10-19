<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Data\Transformers;

use Spatie\LaravelData\Support\DataProperty;
use Spatie\LaravelData\Transformers\Transformer;

class NullableEnumArrayTransformer implements Transformer
{
    public function transform(DataProperty $property, mixed $value): mixed
    {
        if (empty($value)) {
            return [];
        }
        $values = [];
        foreach ($value as $enum) {
            $values[] = $enum->value;
        }
        return $values;
    }
}