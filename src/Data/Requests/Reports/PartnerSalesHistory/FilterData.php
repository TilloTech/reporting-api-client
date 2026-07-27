<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\PartnerSalesHistory;

use DateTime;
use Spatie\LaravelData\Attributes\WithCast;
use Tillo\ReportingApiClient\Casts\DeliveryMethodCast;
use Tillo\ReportingApiClient\Casts\DiscountTypeCast;
use Tillo\ReportingApiClient\Data\Requests\Reports\RangedFilterData;
use Tillo\ReportingApiClient\Enums\DeliveryMethod;
use Tillo\ReportingApiClient\Enums\DiscountType;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\TransactionType;

class FilterData extends RangedFilterData
{
    public function __construct(
        public DateTime                   $start_datetime,
        public DateTime                   $end_datetime,
        public int                        $partner_id,
        public string                     $currency,

        // optional
        public string|null                $brand,
        #[WithCast(DeliveryMethodCast::class)]
        public DeliveryMethod|null        $delivery_method,
        #[WithCast(DiscountTypeCast::class)]
        public DiscountType|null          $discount_type,

        /* @var  FinancialRelationship[]|null $financial_relationships type-safety NOT automatically enforced */
        public array|null                 $financial_relationships,
        public string|null                $sector,
        public string|null                $tag,

        /* @var  TransactionType[]|null $transaction_types type-safety NOT automatically enforced */
        public array|null                 $transaction_types,

        public array|null                 $source_pot_currency = null,
    ) {
    }
}