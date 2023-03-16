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
use Tillo\ReportingApiClient\Tests\Helpers\Reports\FinanceSalesReconciliation\ReportHelper;

class ListRequestedReportsResponseDataTest extends TestCase
{
    use ProvidesReportRequestHelpers, ConfiguresData;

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
        $financeSalesReconciliationHelper = $financeInFlightSalesTransactionsHelper =  new ReportHelper();
        ListRequestedReportsResponseData::from([
            'error' => null,
            'jobs' => [
                [
                    'job_id' => 1,
                    'report_name' => ReportName::finance_sales_reconciliation()->value,
                    'status' => ReportStatus::completed()->value,
                    'file_extension' => 'csv',
                    'created' => '2023-03-01 01:02:03',
                    'filters' => $financeSalesReconciliationHelper->spoofJobFiltersMinimal(),
                    'scheduled_job_id' => null,
                ],
                [
                    'job_id' => 2,
                    'report_name' => ReportName::finance_in_flight_sales_transactions()->value,
                    'status' => ReportStatus::processing()->value,
                    'file_extension' => 'CSV',
                    'created' => '2023-03-01 01:02:03',
                    'filters' => $financeInFlightSalesTransactionsHelper->spoofJobFiltersMaximal(),
                    'scheduled_job_id' => null,
                ]
            ],
        ]);
    }
}