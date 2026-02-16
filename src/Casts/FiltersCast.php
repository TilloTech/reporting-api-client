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
        return match (ReportName::tryFrom($properties['report_name'])) {
            ReportName::agency_sales_history(),
            ReportName::brand_company_sales_history() => BrandCompanyFilterData::from($value),
            ReportName::brand_sales_history() => BrandFilterData::from($value),
            ReportName::finance_sales_reconciliation(),
            ReportName::finance_in_flight_sales_transactions(),
            ReportName::cross_month_sales_and_fulfilment(),
            ReportName::sales_summary_by_month_for_sales_and_cos(),
            ReportName::sales_summary_by_month_fee_invoicing(),
            ReportName::finance_storefront_sales_reconciliation(),
            ReportName::unredeemed_secure_links(),
            ReportName::self_billing(),
            ReportName::managed_brand_sales_history_summary(),
            ReportName::intercompany_sales() => FinanceFilterData::from($value),
            ReportName::partner_sales_history_detail(),
            ReportName::partner_sales_history_summary() => PartnerFilterData::from($value),
            ReportName::finance_international_payments_fx_trade(),
            ReportName::finance_international_payments_fx_trade_settlement() => InternationalPaymentsFilterData::from($value),
            default => UnknownFilterData::from($value)
        };
    }
}