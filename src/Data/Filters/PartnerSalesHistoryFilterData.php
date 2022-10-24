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
use Tillo\ReportingApiClient\Enums\DeliveryMethod;
use Tillo\ReportingApiClient\Enums\DiscountType;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\FilterData;

class PartnerSalesHistoryFilterData extends Data implements FilterData
{
    public function __construct(
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d H:i:s')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public DateTime                   $start_datetime,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d H:i:s')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public DateTime                   $end_datetime,
        public int                        $partner_id,
        public string                     $currency,
        // optional
        public string|null                $brand,
        public DeliveryMethod|null        $delivery_method,
        public DiscountType|null          $discount_type,
        #[WithTransformer(EnumArrayTransformer::class)]
        /* @var  FinancialRelationship[]|null $financial_relationships type-safety NOT automatically enforced */
        public array|null                 $financial_relationships,
        public string|null                $sector,
        public string|null                $tag,
        #[WithTransformer(EnumArrayTransformer::class)]
        /* @var  TransactionType[]|null $transaction_types type-safety NOT automatically enforced */
        public array|null                 $transaction_types,
        // the sort order and direction of the report query may also be passed in
        public string|null                $order_by,
        #[In(['ASC', 'DESC'])]
        public string|null                $order_direction
    )
    {
    }
}