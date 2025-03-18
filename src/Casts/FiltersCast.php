<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandCompanyFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\FinanceSalesReconciliation\FilterData as FinanceFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\InternationalPayments\FilterData as InternationalPaymentsFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\PartnerSalesHistory\FilterData as PartnerFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\Unknown\UnknownFilterData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class FiltersCast implements Cast
{
    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): FilterDataInterface
    {
        return match ($properties['report_name']) {
            ReportName::agency_sales_history()->value,
            ReportName::brand_company_sales_history()->value => BrandCompanyFilterData::from($value),
            ReportName::brand_sales_history()->value => BrandFilterData::from($value),
            ReportName::finance_sales_reconciliation()->value,
            ReportName::finance_in_flight_sales_transactions()->value,
            ReportName::cross_month_sales_and_fulfilment()->value,
            ReportName::sales_summary_by_month_for_sales_and_cos()->value,
            ReportName::sales_summary_by_month_fee_invoicing()->value,
            ReportName::finance_storefront_sales_reconciliation()->value,
            ReportName::unredeemed_secure_links()->value,
            ReportName::intercompany_sales()->value => FinanceFilterData::from($value),
            ReportName::partner_sales_history_detail()->value,
            ReportName::partner_sales_history_summary()->value => PartnerFilterData::from($value),
            ReportName::finance_international_payments_fx_trade()->value,
            ReportName::finance_international_payments_fx_trade_settlement()->value => InternationalPaymentsFilterData::from($value),
            default => UnknownFilterData::from($value)
        };
    }
}