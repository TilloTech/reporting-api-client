<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Reports\BrandSalesHistory;

use DateTime;
use Tillo\ReportingApiClient\Data\Reports\RangedFilterData;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\TransactionType;

abstract class BaseFilterData extends RangedFilterData
{
    public function __construct(
        // required
        public DateTime                   $start_datetime,
        public DateTime                   $end_datetime,
        public string                     $currency,
        // optional
        public string|null                $brand,
        public string|null                $partner,
        public bool|null                  $is_flash_sale,

        /* @var  FinancialRelationship[]|null $financial_relationships type-safety NOT automatically enforced */
        public array|null                 $financial_relationships,

        /* @var  TransactionType[]|null $transaction_types type-safety NOT automatically enforced */
        public array|null                 $transaction_types,
    ) {
    }

}