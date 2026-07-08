<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\LightCustomers;

use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class FilterData extends Data implements FilterDataInterface
{
    public function __construct(
        public string|null $customer_slug = null,
    ) {
    }
}
