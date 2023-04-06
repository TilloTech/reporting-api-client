<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests\Reports\FinanceSalesReconciliation;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesReportRequestHelpers;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\FinanceSalesReconciliation\ReportHelper;

class ReportingJobRequestDataTest extends TestCase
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
     * @test
     * @dataProvider financeSalesProvider
     */
    public function spoof_job_request_minimal_casts_and_transforms()
    {
        // given
        $reportName = $this->dataName();
        $helper = new ReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->uuid,
            'report_name' => $helper->reportName->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => AbstractReportHelper::TEST_DOUBLE_MH_FINANCE_START_DATE_TIME,
                'end_datetime' => AbstractReportHelper::TEST_DOUBLE_MH_FINANCE_END_DATE_TIME,
                'agency' => null,
                'brand' => null,
                'brand_company' => null,
                'currency' => null,
                'maximum_face_value' => null,
                'minimum_face_value' => null,
                'partner' => null,
                'processor' => null,
                'financial_relationships' => null,
                'search_field' => null,
                'status' => null,
                'transaction_types' => null
            ],
            'formatting' => [
                'localisation' => [
                    'timezone' => 'Europe/London',
                    'date_format' => 'Y/m/d',
                    'number_format' => ',.'
                ],
                'column_flags' => [
                    'has_commercial_role' => false,
                    'has_sectors' => false,
                    'has_tags' => false
                ],
            ],
            'requester_id' => AbstractReportHelper::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID
        ];
        $request = $helper->spoofJobRequestMinimal();

        //when
        $actual = $request->toArray();

        // then
        $this->assertEquals($expectedPrimitiveValues, $actual);
    }

    /**
     * @test
     * @dataProvider financeSalesProvider
     */
    public function spoof_job_request_maximal_casts_and_transforms()
    {
        // given
        $reportName = $this->dataName();
        $helper = new ReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->uuid,
            'report_name' => $helper->reportName->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => AbstractReportHelper::TEST_DOUBLE_MH_FINANCE_START_DATE_TIME,
                'end_datetime' => AbstractReportHelper::TEST_DOUBLE_MH_FINANCE_END_DATE_TIME,
                'agency' => 'agency',
                'brand' => 'brand',
                'brand_company' => 'brand_company',
                'currency' => 'GBP',
                'maximum_face_value' => 1000.0,
                'minimum_face_value' => 1.0,
                'partner' => 'partner',
                'processor' => 'processor',
                'financial_relationships' => [
                    'reward-cloud-monies-on-account',
                    'reward-cloud-credit'
                ],
                'search_field' => 'search_field',
                'status' => 'success',
                'transaction_types' => [
                    'digital_issuance',
                    'cancelled_digital_issuance',
                    'digital_cash_out'
                ]
            ],
            'formatting' => [
                'localisation' => [
                    'timezone' => 'Europe/London',
                    'date_format' => 'Y/m/d',
                    'number_format' => ',.'
                ],
                'column_flags' => [
                    'has_commercial_role' => true,
                    'has_sectors' => true,
                    'has_tags' => true
                ],
            ],
            'requester_id' => AbstractReportHelper::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID
        ];
        $request = $helper->spoofJobRequestMaximal();

        //when
        $actual = $request->toArray();

        // then
        $this->assertEquals($expectedPrimitiveValues, $actual);
    }

    public function financeSalesProvider(): array
    {
        return [
            ReportName::finance_sales_reconciliation()->value => [],
            ReportName::finance_in_flight_sales_transactions()->value => [],
        ];
    }
}