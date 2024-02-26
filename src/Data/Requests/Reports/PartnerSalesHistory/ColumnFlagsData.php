<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\PartnerSalesHistory;

use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Interfaces\ColumnFlagsDataInterface;

class ColumnFlagsData extends Data implements ColumnFlagsDataInterface
{
    public function __construct(
        public bool $has_sector,
        public bool $has_tags,
        public bool $has_international_payments = false,
    ) {
    }

}