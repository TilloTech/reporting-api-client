<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\Unknown;

use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class UnknownFilterData extends Data implements FilterDataInterface
{
    public function __construct(
        public array                $filters,
    ) {}

    public static function from($payload): static
    {
        return parent::from(['filters' => $payload]);
    }
}