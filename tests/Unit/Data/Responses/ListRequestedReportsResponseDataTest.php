<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Responses;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Responses\ListRequestedReportsResponseData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesReportRequestHelpers;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\BrandSalesHistory\ReportHelper as BrandReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\FinanceSalesReconciliation\ReportHelper as FinanceReportHelper;

class ListRequestedReportsResponseDataTest extends TestCase
{
    use ConfiguresData;
    use ProvidesReportRequestHelpers;

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }


    protected function defineEnvironment($app): void
    {
        $this->configureData($app);
    }

    /**
     * For each integrated report type, include
     *  - one job with minimal filters
     *  - one jon with maximal filters
     *
     * @test
     */
    public function all_response_fields_are_type_checked()
    {
        $this->expectNotToPerformAssertions();

        ListRequestedReportsResponseData::from([
            'error' => null,
            'jobs' => $this->spoofJobsForEachReport(),
        ]);
    }

    /**
     * @test
     */
    public function all_response_fields_are_arrayable()
    {
        $this->expectNotToPerformAssertions();
        $data = ListRequestedReportsResponseData::from([
            'error' => null,
            'jobs' => $this->spoofJobsForEachReport()
        ]);
        $data->toArray();
    }

    protected function spoofJobsForEachReport(): array
    {
        $financeSalesReconciliationHelper =  new FinanceReportHelper();
        $agencySalesHistoryHelper = new BrandReportHelper(ReportName::agency_sales_history()->value);
        $brandCompanySalesHistoryHelper = new BrandReportHelper(ReportName::brand_company_sales_history()->value);
        $brandSalesHistoryHelper = new BrandReportHelper(ReportName::brand_sales_history()->value);
        return [
            [
                'job_id' => 1,
                'report_name' => ReportName::finance_sales_reconciliation()->value,
                'status' => ReportStatus::processing()->value,
                'file_extension' => 'csv',
                'created' => '2023-03-01 01:02:03',
                'filters' => $financeSalesReconciliationHelper->spoofJobFiltersMaximal(),
                'scheduled_job_id' => null,
            ],
            [
                'job_id' => 2,
                'report_name' => ReportName::finance_in_flight_sales_transactions()->value,
                'status' => ReportStatus::processing()->value,
                'file_extension' => 'CSV',
                'created' => '2023-03-01 01:02:03',
                'filters' => $financeSalesReconciliationHelper->spoofJobFiltersMaximal(),
                'scheduled_job_id' => null,
            ],
            [
                'job_id' => 3,
                'report_name' => ReportName::agency_sales_history()->value,
                'status' => ReportStatus::processing()->value,
                'file_extension' => 'CSV',
                'created' => '2023-03-01 01:02:03',
                'filters' => $agencySalesHistoryHelper->spoofJobFiltersMaximal(),
                'scheduled_job_id' => null,
            ],
            [
                'job_id' => 4,
                'report_name' => ReportName::brand_company_sales_history()->value,
                'status' => ReportStatus::processing()->value,
                'file_extension' => 'CSV',
                'created' => '2023-03-01 01:02:03',
                'filters' => $brandCompanySalesHistoryHelper->spoofJobFiltersMaximal(),
                'scheduled_job_id' => null,
            ],
            [
                'job_id' => 5,
                'report_name' => ReportName::brand_sales_history()->value,
                'status' => ReportStatus::processing()->value,
                'file_extension' => 'CSV',
                'created' => '2023-03-01 01:02:03',
                'filters' => $brandSalesHistoryHelper->spoofJobFiltersMaximal(),
                'scheduled_job_id' => null,
            ],
        ];
    }
}