<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests\Reports\BrandSalesHistory;

use Illuminate\Validation\ValidationException;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;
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
        string $userId
    ) {
        // given
        $reportName = $this->dataName();
        $helper = new BrandReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->getUuid(),
            'report_name' => $helper->getReportName()->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
                'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
                'currency' => "GBP",
                $ownerKey => "1",
                'partner' => null,
                'is_flash_sale' => null,
                'financial_relationships' => null,
                'transaction_types' => [
                    'digital_issuance',
                    'cancelled_digital_issuance',
                    'digital_cash_out',
                    'digital_top_up',
                    'physical_activation',
                    'physical_top_up',
                    'cancelled_physical_activation',
                    'cancelled_physical_top_up',
                    'physical_cash_out',
                ],
            ],
            'formatting' => [
                'localisation' => [
                    'timezone' => 'Europe/London',
                    'date_format' => 'Y/m/d',
                    'number_format' => ',.'
                ],
                'column_flags' => [
                    'has_commercial_role' => false,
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
        string $userId
    ) {
        // given
        $reportName = $this->dataName();
        $helper = new BrandReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->getUuid(),
            'report_name' => $helper->getReportName()->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
                'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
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
                    'digital_cash_out',
                    'digital_top_up'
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
            ],
            ReportName::brand_company_sales_history()->value => [
                'brand_company_id',
                ReportHelper::TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID,
            ],
            ReportName::brand_sales_history()->value => [
                'brand_id',
                ReportHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
            ],
        ];
    }

    /**
     * @test
     */
    public function it_throws_validation_error_when_request_id_is_not_a_uuid()
    {
        // arrange
        $request_id = 'invalid';
        $reportName = ReportName::brand_sales_history();
        $helper = new BrandReportHelper($reportName->value);

        //act
        try {
            ReportingJobRequestData::validate([
                'report_name' => $reportName,
                'filters' => $helper->spoofJobFiltersMinimal(),
                'formatting' => FormattingData::from([
                    'localisation' => $helper->spoofLocalisation(),
                    'column_flags' => null
                ]),
                'file_extension' => 'csv',
                'request_id' => $request_id,
                'requester_id' => ReportHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID
            ]);
        } catch (ValidationException $e) {
            // assert
            $this->assertSame([
                'The request id field must be a valid UUID.'
            ], $e->validator->errors()->messages()['request_id']);
            return;
        }
    }
}