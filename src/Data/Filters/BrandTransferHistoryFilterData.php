<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Filters;

use DateTime;
use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Tillo\ReportingApiClient\Data\Transformers\EnumArrayTransformer;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Interfaces\FilterData;

class BrandTransferHistoryFilterData extends Data implements FilterData
{
    public function __construct(
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d H:i:s')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public DateTime                   $start_datetime,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d H:i:s')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public DateTime                   $end_datetime,
        public int                        $brand_or_brand_company_id,
        public bool                       $is_brand_company,
        // optional
        public string|null                $partner,
        #[WithTransformer(EnumArrayTransformer::class)]
        /* @var  FinancialRelationship[]|null $financial_relationships type-safety NOT automatically enforced */
        public array|null                 $financial_relationships,
        public SaleStatus|null            $status,
        public string|null                $reference_number,
        // the sort order and direction of the report query may also be passed in
        public string|null                $order_by,
        #[In(['ASC', 'DESC'])]
        public string|null                $order_direction
    )
    {
    }
}