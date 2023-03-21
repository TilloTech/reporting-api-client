<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Reports\BrandSalesHistory;

use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Config;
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

    public static function from($payload): static
    {
        if (is_array($payload)){
            foreach (['start_datetime', 'end_datetime'] as $key){
                $payload[$key] = self::normalizedDateTime($payload[$key]);
            }
        }
        return parent::from($payload);
    }

    /**
     * Dates can be returned from api with or without microtime ie either
     *      Y-m-d H:i:s
     *  or
     *      Y-m-d H:i:s.u
     * This method normalizes either to the package date format
     *
     * @param string $rawDateTime
     * @return string
     */
    public static function normalizedDateTime(string $rawDateTime): string
    {
        $format = Config::get('data.date_format');
        $date = Carbon::parse($rawDateTime);
        return $date->format($format);
    }
}