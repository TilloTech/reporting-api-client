<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data;

use DateTime;
use Spatie\LaravelData\Attributes\Validation\Filled;
use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Casts\ReportNameCast;
use Tillo\ReportingApiClient\Casts\ReportStatusCast;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandCompanyFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\FinanceSalesReconciliation\FilterData as FinanceFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\InternationalPayments\FilterData as InternationalPaymentsFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\PartnerSalesHistory\FilterData as PartnerFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\Unknown\UnknownFilterData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class RequestedReportData extends Data
{
    public function __construct(
        #[Filled]
        public int                 $job_id,

        #[WithCast(ReportNameCast::class)]
        public ReportName          $report_name,

        #[WithCast(ReportStatusCast::class)]
        public ReportStatus        $status,

        #[In(['csv', 'xls', 'xlsx'])]
        public string              $file_extension,

        public DateTime            $created,
        public FilterDataInterface $filters,
        public ?string             $scheduled_job_id
    )
    {
    }

    public static function from($payload): static
    {
        $job = $payload;
        $job['filters'] = match ($job['report_name']) {
            ReportName::agency_sales_history()->value,
            ReportName::brand_company_sales_history()->value => BrandCompanyFilterData::from($job['filters']),
            ReportName::brand_sales_history()->value => BrandFilterData::from($job['filters']),
            ReportName::finance_sales_reconciliation()->value,
            ReportName::finance_in_flight_sales_transactions()->value,
            ReportName::cross_month_sales_and_fulfilment()->value,
            ReportName::sales_summary_by_month_for_sales_and_cos()->value,
            ReportName::sales_summary_by_month_for_fee_invoicing()->value,
            ReportName::finance_storefront_sales_reconciliation()->value,
            ReportName::unredeemed_secure_links()->value,
            ReportName::intercompany_sales()->value => FinanceFilterData::from($job['filters']),
            ReportName::partner_sales_history_detail()->value,
            ReportName::partner_sales_history_summary()->value => PartnerFilterData::from($job['filters']),
            ReportName::finance_international_payments_fx_trade()->value,
            ReportName::finance_international_payments_fx_trade_settlement()->value => InternationalPaymentsFilterData::from($job['filters']),
            default => UnknownFilterData::from($job['filters'])
        };

        return parent::from($job);
    }
}