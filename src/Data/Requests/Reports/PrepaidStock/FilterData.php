<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\PrepaidStock;

use DateTime;
use Tillo\ReportingApiClient\Data\Requests\Reports\RangedFilterData;

class FilterData extends RangedFilterData
{
    public function __construct(
        public DateTime   $start_datetime,
        public DateTime   $end_datetime,
        // optional
        /* @var string[]|null $brand type-safety NOT automatically enforced */
        public array|null $brand = null,
        /* @var string[]|null $supplier type-safety NOT automatically enforced */
        public array|null $supplier = null,
        /* @var string[]|null $currency type-safety NOT automatically enforced */
        public array|null $currency = null,
        /* @var string[]|null $transaction_status type-safety NOT automatically enforced */
        public array|null $transaction_status = null,
        /* @var string[]|null $financial_relationship type-safety NOT automatically enforced */
        public array|null $financial_relationship = null,
    ) {
    }
}
