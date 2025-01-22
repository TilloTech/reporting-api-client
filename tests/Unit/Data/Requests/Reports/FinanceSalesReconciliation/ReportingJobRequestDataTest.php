<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests\Reports\FinanceSalesReconciliation;

use Illuminate\Validation\ValidationException;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesReportRequestHelpers;
use Tillo\ReportingApiClient\Tests\Helpers\ReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\FinanceSalesReconciliation\ReportHelper as FinanceReportHelper;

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
    public function spoof_job_request_minimal_casts_and_transforms(string $reportName)
    {
        // given
        $helper = new FinanceReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->getUuid(),
            'report_name' => $helper->getReportName()->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
                'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
                'agency' => null,
                'brand' => null,
                'brand_company' => null,
                'currency' => null,
                'source_pot_currency' => null,
                'maximum_face_value' => null,
                'minimum_face_value' => null,
                'partner' => null,
                'processor' => null,
                'financial_relationships' => null,
                'status' => null,
                'transaction_types' => null
            ],
            'formatting' => [
                'localisation' => [
                    'timezone' => 'Europe/London',
                    'date_format' => 'Y/m/d',
                    'number_format' => ',.'
                ],
                'column_flags' => $helper->getReportName() === ReportName::finance_sales_reconciliation()
                    ? [
                        'has_international_payments' => true,
                    ]
                    : null,
            ],
            'requester_id' => ReportHelper::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID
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
    public function spoof_job_request_maximal_casts_and_transforms(string $reportName)
    {
        // given
        $helper = new FinanceReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->getUuid(),
            'report_name' => $helper->getReportName()->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
                'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
                'agency' => 'agency',
                'brand' => 'brand',
                'brand_company' => 'brand_company',
                'currency' => 'GBP',
                'source_pot_currency' => ['GBP'],
                'maximum_face_value' => 1000.0,
                'minimum_face_value' => 1.0,
                'partner' => 'partner',
                'processor' => 'processor',
                'financial_relationships' => [
                    'reward-cloud-monies-on-account',
                    'reward-cloud-credit'
                ],
                'status' => 'success',
                'transaction_types' => [
                    'digital_issuance',
                    'cancelled_digital_issuance',
                    'digital_cash_out',
                    'digital_top_up',
                ]
            ],
            'formatting' => [
                'localisation' => [
                    'timezone' => 'Europe/London',
                    'date_format' => 'Y/m/d',
                    'number_format' => ',.'
                ],
                'column_flags' => $helper->getReportName() === ReportName::finance_sales_reconciliation()
                    ? [
                        'has_international_payments' => true,
                    ]
                    : null,
            ],
            'requester_id' => ReportHelper::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID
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
            [ReportName::finance_sales_reconciliation()->value],
            [ReportName::finance_in_flight_sales_transactions()->value],
        ];
    }

    /**
     * @test
     */
    public function it_throws_validation_error_when_request_id_is_not_a_uuid()
    {
        // arrange
        $request_id = 'invalid';
        $reportName = ReportName::finance_sales_reconciliation();
        $helper = new FinanceReportHelper($reportName->value);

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
                'requester_id' => ReportHelper::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID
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