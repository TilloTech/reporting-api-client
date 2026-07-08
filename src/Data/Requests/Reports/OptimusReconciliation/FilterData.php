<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\OptimusReconciliation;

use DateTime;
use Tillo\ReportingApiClient\Data\Requests\Reports\RangedFilterData;

class FilterData extends RangedFilterData
{
    public function __construct(
        public DateTime    $start_datetime,
        public DateTime    $end_datetime,
        // optional
        /* @var string[]|null $supplier_display_names type-safety NOT automatically enforced */
        public array|null  $supplier_display_names = null,
    ) {
    }
}
