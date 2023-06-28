<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests\Reports\BrandSalesHistory;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\BrandSalesHistory\ReportHelper as BrandReportHelper;

class ReportingJobRequestDataTest extends TestCase
{
    use ConfiguresData;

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
     * @dataProvider brandSalesHistoryProvider
     */
    public function spoof_job_request_minimal_casts_and_transforms(
        string $ownerKey,
        string $userId,
        string $startDateTime,
        string $endDateTime
    ) {
        // given
        $reportName = $this->dataName();
        $helper = new BrandReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->getUuid(),
            'report_name' => $helper->getReportName()->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => $startDateTime,
                'end_datetime' => $endDateTime,
                'currency' => "GBP",
                $ownerKey => "1",
                'partner' => null,
                'is_flash_sale' => null,
                'financial_relationships' => null,
                'transaction_types' => null,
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
            'requester_id' => $userId
        ];
        if ($ownerKey == 'brand_company_id') {
            $expectedPrimitiveValues['filters']['brand'] = null;
        }
        $request = $helper->spoofJobRequestMinimal();

        //when
        $actual = $request->toArray();

        // then
           $this->assertEquals($expectedPrimitiveValues, $actual);
    }

    /**
     * @test
     * @dataProvider brandSalesHistoryProvider
     */
    public function spoof_job_request_maximal_casts_and_transforms(
        string $ownerKey,
        string $userId,
        string $startDateTime,
        string $endDateTime
    ) {
        // given
        $reportName = $this->dataName();
        $helper = new BrandReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->getUuid(),
            'report_name' => $helper->getReportName()->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => $startDateTime,
                'end_datetime' => $endDateTime,
                'currency' => "GBP",
                $ownerKey => "1",
                'partner' => 'partner',
                'is_flash_sale' => true,
                'financial_relationships' => [
                    'reward-cloud-monies-on-account',
                    'reward-cloud-credit'
                ],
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
            'requester_id' => $userId
        ];
        if ($ownerKey == 'brand_company_id') {
            $expectedPrimitiveValues['filters']['brand'] = 'brand';
        }
        $request = $helper->spoofJobRequestMaximal();

        //when
        $actual = $request->toArray();

        // then
        $this->assertEquals($expectedPrimitiveValues, $actual);
    }

    /**
     *  returns filter owner attribute, requester user id
     */
    public function brandSalesHistoryProvider(): array
    {
        return [
            ReportName::agency_sales_history()->value => [
                'brand_company_id',
                ReportHelper::TEST_DOUBLE_BH_AGENCY_REQUESTER_ID,
                ReportHelper::TEST_DOUBLE_BH_AGENCY_START_DATE_TIME,
                ReportHelper::TEST_DOUBLE_BH_AGENCY_END_DATE_TIME,
            ],
            ReportName::brand_company_sales_history()->value => [
                'brand_company_id',
                ReportHelper::TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID,
                ReportHelper::TEST_DOUBLE_BH_BRAND_COMPANY_START_DATE_TIME,
                ReportHelper::TEST_DOUBLE_BH_BRAND_COMPANY_END_DATE_TIME,
            ],
            ReportName::brand_sales_history()->value => [
                'brand_id',
                ReportHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
                ReportHelper::TEST_DOUBLE_BH_BRAND_START_DATE_TIME,
                ReportHelper::TEST_DOUBLE_BH_BRAND_END_DATE_TIME,
            ],
        ];
    }
}