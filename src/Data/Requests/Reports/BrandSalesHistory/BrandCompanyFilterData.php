<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory;

use DateTime;

class BrandCompanyFilterData extends BaseFilterData
{
    public function __construct(
        // required
        DateTime            $start_datetime,
        DateTime            $end_datetime,
        // subclass has 1 promoted required property
        public int          $brand_company_id,
        string              $currency,
        // optional
        // subclass has 1 promoted optional property
        public string|null  $brand,
        string|null         $partner,
        bool|null           $is_flash_sale,
        array|null          $financial_relationships,
        array|null          $transaction_types
    )
    {
        parent::__construct(
            $start_datetime,
            $end_datetime,
            $currency,
            $partner,
            $is_flash_sale,
            $financial_relationships,
            $transaction_types
        );
    }
}