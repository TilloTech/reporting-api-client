<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Reports\BrandSalesHistory;

use DateTime;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Transformers\EnumArrayTransformer;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

abstract class BaseFilterData extends Data implements FilterDataInterface
{
    public function __construct(
        // required
        public DateTime                   $start_datetime,
        public DateTime                   $end_datetime,
        public string                     $currency,
        // optional
        public string|null                $partner,
        public bool|null                  $is_flash_sale,
        #[WithTransformer(EnumArrayTransformer::class)]
        /* @var  FinancialRelationship[]|null $financial_relationships type-safety NOT automatically enforced */
        public array|null                 $financial_relationships,
        #[WithTransformer(EnumArrayTransformer::class)]
        /* @var  TransactionType[]|null $transaction_types type-safety NOT automatically enforced */
        public array|null                 $transaction_types,
    )
    {
    }
}