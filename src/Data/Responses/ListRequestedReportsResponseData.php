<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Responses;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Tillo\ReportingApiClient\Data\Reports\BrandSalesHistory\BaseFilterData;
use Tillo\ReportingApiClient\Data\Reports\BrandSalesHistory\BrandCompanyFilterData;
use Tillo\ReportingApiClient\Data\Reports\BrandSalesHistory\BrandFilterData;
use Tillo\ReportingApiClient\Data\Reports\FinanceSalesReconciliation\FilterData;
use Tillo\ReportingApiClient\Data\RequestedReportData;
use Tillo\ReportingApiClient\Enums\ReportName;

class ListRequestedReportsResponseData extends Data
{
    public function __construct(
        public ?string $error,
        /** @var RequestedReportData[]] */
        public DataCollection $jobs
    )
    {
    }

    public static function from($payload): static
    {
        if (!is_array($payload)){
            return parent::from($payload);
        }
        $jobsData = $payload['jobs'];
        $requestedReportData = [];
        foreach ($jobsData as $index => $job){
             $job['filters'] = match ($job['report_name']){
                 ReportName::agency_sales_history()->value,
                 ReportName::brand_company_sales_history()->value => BrandCompanyFilterData::from($job['filters']),
                 ReportName::brand_sales_history()->value => BrandFilterData::from($job['filters']),
                 ReportName::finance_sales_reconciliation()->value,
                 ReportName::finance_in_flight_sales_transactions()->value => FilterData::from($job['filters']),
            };
            $requestedReportData[] = RequestedReportData::from($job);
        }
        return new self($payload['error'], new DataCollection(RequestedReportData::class, $requestedReportData));

    }
}