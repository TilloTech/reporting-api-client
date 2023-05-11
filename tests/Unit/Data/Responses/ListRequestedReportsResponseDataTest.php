<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Responses;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Responses\ListRequestedReportsResponseData;
use Tillo\ReportingApiClient\Enums\ReportName;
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

    /**
     * @test
     */
    public function unknown_report_names_are_ignored()
    {
        $this->expectNotToPerformAssertions();
        $data = ListRequestedReportsResponseData::from([
            'error' => null,
            'jobs' => [
                [
                    'job_id' => 999,
                    'report_name' => 'unknown',
                    'status' => 'processing',
                    'file_extension' => 'csv',
                    'created' => '2023-03-01 01:02:03',
                    'filters' => [
                        'start_datetime' => '2023-03-01 01:02:03',
                        'end_datetime' => '2023-03-01 01:02:03'
                    ],
                    'scheduled_job_id' => null
                ]
            ]
        ]);
        $data->toArray();
    }

    protected function spoofJobsForEachReport(): array
    {
        $financeSalesReconciliationHelper =  new FinanceReportHelper(ReportName::finance_sales_reconciliation()->value);
        $financeInFlightSalesTransactionsHelper =  new FinanceReportHelper(ReportName::finance_in_flight_sales_transactions()->value);
        $agencySalesHistoryHelper = new BrandReportHelper(ReportName::agency_sales_history()->value);
        $brandCompanySalesHistoryHelper = new BrandReportHelper(ReportName::brand_company_sales_history()->value);
        $brandSalesHistoryHelper = new BrandReportHelper(ReportName::brand_sales_history()->value);

        return [
            // maximal
            $financeSalesReconciliationHelper->spoofListRequestedJobArrayElement(1),
            $financeInFlightSalesTransactionsHelper->spoofListRequestedJobArrayElement(2),
            $agencySalesHistoryHelper->spoofListRequestedJobArrayElement(3),
            $brandCompanySalesHistoryHelper->spoofListRequestedJobArrayElement(4),
            $brandSalesHistoryHelper->spoofListRequestedJobArrayElement(5),
            // minimal
            $financeSalesReconciliationHelper->spoofListRequestedJobArrayElement(6, false),
            $financeInFlightSalesTransactionsHelper->spoofListRequestedJobArrayElement(7, false),
            $agencySalesHistoryHelper->spoofListRequestedJobArrayElement(8, false),
            $brandCompanySalesHistoryHelper->spoofListRequestedJobArrayElement(9, false),
            $brandSalesHistoryHelper->spoofListRequestedJobArrayElement(10, false)
        ];
    }
}