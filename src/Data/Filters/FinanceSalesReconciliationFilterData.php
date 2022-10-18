<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Filters;

use DateTime;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Tillo\ReportingApiClient\Data\Transformers\NullableEnumArrayTransformer;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\FilterData;

class FinanceSalesReconciliationFilterData extends Data implements FilterData
{
    public function __construct(
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d H:i:s')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public DateTime                   $start_datetime,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d H:i:s')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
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
        #[WithTransformer(NullableEnumArrayTransformer::class)]
        /* @var  FinancialRelationship[]|null $financial_relationships type-safety NOT automatically enforced */
        public array|null                 $financial_relationships,
        public string|null                $search_field,
        public SaleStatus|null            $status,
        #[WithTransformer(NullableEnumArrayTransformer::class)]
        /* @var  TransactionType[]|null $transaction_types type-safety NOT automatically enforced */
        public array|null                 $transaction_types,
    )
    {
    }
}