<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\SelfBilling;

use DateTime;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class FilterData extends Data implements FilterDataInterface
{
    public function __construct(
        // issued pair (must be provided together; at least one pair required)
        public DateTime|null $issued_start_datetime = null,
        public DateTime|null $issued_end_datetime = null,
        // period end pair (must be provided together; at least one pair required)
        public string|null   $min_period_end_date = null,
        public string|null   $max_period_end_date = null,
        // optional, no pairing constraint
        public string|null   $min_period_start_date = null,
        public string|null   $max_period_start_date = null,
    ) {
    }
}
