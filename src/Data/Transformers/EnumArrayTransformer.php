<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Data\Transformers;

use Spatie\LaravelData\Support\DataProperty;
use Spatie\LaravelData\Transformers\Transformer;

class EnumArrayTransformer implements Transformer
{
    /**
     * @param DataProperty $property
     * @param mixed $value DataTransformer never passes in null
     * @return array
     */
    public function transform(DataProperty $property, mixed $value): array
    {
        $values = [];
        foreach ($value as $enum) {
            $values[] = $enum->value;
        }
        return $values;
    }
}