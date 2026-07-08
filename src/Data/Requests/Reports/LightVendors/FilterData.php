<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\LightVendors;

use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class FilterData extends Data implements FilterDataInterface
{
    public function __construct(
        /* @var int[]|null $vendor_id type-safety NOT automatically enforced */
        public array|null $vendor_id = null,
    ) {
    }
}
