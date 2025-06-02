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
use Tillo\ReportingApiClient\Tests\Helpers\Reports\PartnerSalesHistory\ReportHelper as PartnerReportHelper;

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
    public function unexpected_report_names_without_start_and_end_datetime_filters_will_be_ignored()
    {
        $jobData =  [
            'report_name' => 'unexpected_report_name',
            'status' => 'processing',
            'file_extension' => 'csv',
            'created' => '2023-03-01 01:02:03',
            'scheduled_job_id' => null
        ];

        $data = ListRequestedReportsResponseData::from([
            'error' => null,
            'jobs' => [
                [
                    'external_job_id' => 998,
                    ...$jobData,
                    'filters' => [
                        'start_datetime' => '2023-03-01 01:02:03',
                        'end_datetime' => '2023-03-01 01:02:03',
                        'random_field' => []
                    ]
                ],
                [
                    'external_job_id' => 999,
                    ...$jobData,
                    'filters' => [
                        'start_datetime' => '2023-03-01 01:02:03',
                        'random_field' => 'abcd',
                    ]
                ],
                [
                    'external_job_id' => 1000,
                    ...$jobData,
                    'filters' => [
                        'end_datetime' => '2023-03-01 01:02:03',
                        'random_field' => 1234,
                    ],
                ],
            ]
        ]);

        $this->assertCount(1, $data->jobs);
        $this->assertEquals(998, $data->jobs[0]->external_job_id);
    }

    protected function spoofJobsForEachReport(): array
    {
        $financeSalesReconciliationHelper =  new FinanceReportHelper(ReportName::finance_sales_reconciliation()->value);
        $financeInFlightSalesTransactionsHelper =  new FinanceReportHelper(ReportName::finance_in_flight_sales_transactions()->value);
        $agencySalesHistoryHelper = new BrandReportHelper(ReportName::agency_sales_history()->value);
        $brandCompanySalesHistoryHelper = new BrandReportHelper(ReportName::brand_company_sales_history()->value);
        $brandSalesHistoryHelper = new BrandReportHelper(ReportName::brand_sales_history()->value);
        $partnerSalesHistoryHelper = new PartnerReportHelper(ReportName::partner_sales_history_detail()->value);

        $externalJobId = '1';
        return [
            // maximal
            $financeSalesReconciliationHelper->spoofListRequestedJobArrayElement($externalJobId),
            $financeInFlightSalesTransactionsHelper->spoofListRequestedJobArrayElement($externalJobId),
            $agencySalesHistoryHelper->spoofListRequestedJobArrayElement($externalJobId),
            $brandCompanySalesHistoryHelper->spoofListRequestedJobArrayElement($externalJobId),
            $brandSalesHistoryHelper->spoofListRequestedJobArrayElement($externalJobId),
            $partnerSalesHistoryHelper->spoofListRequestedJobArrayElement($externalJobId),
            // minimal
            $financeSalesReconciliationHelper->spoofListRequestedJobArrayElement($externalJobId, false),
            $financeInFlightSalesTransactionsHelper->spoofListRequestedJobArrayElement($externalJobId, false),
            $agencySalesHistoryHelper->spoofListRequestedJobArrayElement($externalJobId, false),
            $brandCompanySalesHistoryHelper->spoofListRequestedJobArrayElement($externalJobId, false),
            $brandSalesHistoryHelper->spoofListRequestedJobArrayElement($externalJobId, false),
            $partnerSalesHistoryHelper->spoofListRequestedJobArrayElement($externalJobId, false),
        ];
    }
}