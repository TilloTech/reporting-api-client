<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\FinanceSalesReconciliation;

use DateTime;
use Spatie\LaravelData\Attributes\WithCast;
use Tillo\ReportingApiClient\Casts\SaleStatusCast;
use Tillo\ReportingApiClient\Data\Requests\Reports\RangedFilterData;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Enums\TransactionType;

class FilterData extends RangedFilterData
{
    public function __construct(
        public DateTime                   $start_datetime,
        public DateTime                   $end_datetime,
        // optional
        public string|null                $agency,
        public string|null                $brand,
        public string|null                $brand_company,
        public string|null                $currency,
        public float|null                 $maximum_face_value,
        public float|null                 $minimum_face_value,
        public string|null                $partner,
        public string|null                $processor,

        /* @var  FinancialRelationship[]|null $financial_relationships type-safety NOT automatically enforced */
        public array|null                 $financial_relationships,

        #[WithCast(SaleStatusCast::class)]
        public SaleStatus|null            $status,

        /* @var  TransactionType[]|null $transaction_types type-safety NOT automatically enforced */
        public array|null                 $transaction_types,

        public array|null                 $source_pot_currency = null,
    ) {
    }
}