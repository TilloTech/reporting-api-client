<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Reports\FinanceSalesReconciliation;

use DateTime;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Casts\SaleStatusCast;
use Tillo\ReportingApiClient\Transformers\EnumArrayTransformer;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class FilterData extends Data implements FilterDataInterface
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
        #[WithTransformer(EnumArrayTransformer::class)]
        /* @var  FinancialRelationship[]|null $financial_relationships type-safety NOT automatically enforced */
        public array|null                 $financial_relationships,
        public string|null                $search_field,
        #[WithCast(SaleStatusCast::class)]
        public SaleStatus|null            $status,
        #[WithTransformer(EnumArrayTransformer::class)]
        /* @var  TransactionType[]|null $transaction_types type-safety NOT automatically enforced */
        public array|null                 $transaction_types,
    )
    {
    }
}