<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\FvcCosBillPayableConsolidated;

use DateTime;
use Tillo\ReportingApiClient\Data\Requests\Reports\RangedFilterData;

class FilterData extends RangedFilterData
{
    public function __construct(
        public DateTime    $start_datetime,
        public DateTime    $end_datetime,
        // optional
        public bool|null   $is_prepaid_stock = null,
    ) {
    }
}
